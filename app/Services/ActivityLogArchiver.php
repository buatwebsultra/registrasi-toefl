<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ActivityLogArchiver
{
    private const ARCHIVE_SUBDIR = 'activity_logs/archives';

    public function defaultRetentionMonths(): int
    {
        $months = (int) config('logging.activity_log_retention_months', 6);
        return max(1, $months);
    }

    public function archiveDirectory(): string
    {
        return storage_path('app/private/' . self::ARCHIVE_SUBDIR);
    }

    /**
     * Gather summary statistics for logs older than the cutoff.
     */
    public function preview(CarbonInterface $cutoff): array
    {
        $totalLogs = DB::table('activity_logs')->count();
        $cutoffStr = $cutoff->toDateTimeString();

        $stats = DB::table('activity_logs')
            ->where('created_at', '<', $cutoffStr)
            ->selectRaw('COUNT(*) as eligible_count, MIN(created_at) as oldest_at, MAX(created_at) as newest_at')
            ->first();

        $eligibleCount = (int) ($stats->eligible_count ?? 0);

        return [
            'cutoff' => $cutoffStr,
            'total_logs' => $totalLogs,
            'eligible_count' => $eligibleCount,
            'remaining_count' => max(0, $totalLogs - $eligibleCount),
            'oldest_eligible_at' => $stats->oldest_at ?? null,
            'newest_eligible_at' => $stats->newest_at ?? null,
        ];
    }

    /**
     * Archive (optional) and delete activity logs older than the given cutoff in safe chunks.
     */
    public function prune(
        CarbonInterface $cutoff,
        bool $archive = true,
        int $chunkSize = 2000,
        bool $optimize = false
    ): array {
        $chunkSize = max(100, min($chunkSize, 10000));
        $cutoffStr = $cutoff->toDateTimeString();

        $maxId = DB::table('activity_logs')
            ->where('created_at', '<', $cutoffStr)
            ->max('id');

        if (!$maxId) {
            return [
                'cutoff' => $cutoffStr,
                'archived_count' => 0,
                'deleted_count' => 0,
                'archive_filename' => null,
                'archive_path' => null,
                'archive_size_bytes' => 0,
                'optimized' => false,
            ];
        }

        $archiveFilename = null;
        $archivePath = null;
        $archiveSizeBytes = 0;
        $archivedCount = 0;

        // Step 1: Write complete archive to a temporary file BEFORE deleting anything
        if ($archive) {
            $dir = $this->archiveDirectory();
            File::ensureDirectoryExists($dir, 0775, true);
            @chmod($dir, 0775);

            $useGzip = function_exists('gzopen');
            $ext = $useGzip ? 'csv.gz' : 'csv';
            $archiveFilename = sprintf(
                'activity_logs_before_%s_%s.%s',
                $cutoff->format('Y-m-d'),
                now()->format('Ymd_His'),
                $ext
            );
            $archivePath = $dir . DIRECTORY_SEPARATOR . $archiveFilename;
            $tempPath = $archivePath . '.tmp';

            $handle = $useGzip ? @gzopen($tempPath, 'wb9') : @fopen($tempPath, 'wb');
            if ($handle === false) {
                throw new RuntimeException("Gagal membuat file arsip log di {$tempPath}");
            }

            try {
                // UTF-8 BOM + CSV header so Excel/LibreOffice opens cleanly
                $headerLine = "\xEF\xBB\xBF" . $this->formatCsvRow([
                    'id',
                    'user_id',
                    'user_type',
                    'user_name',
                    'action',
                    'description',
                    'ip_address',
                    'user_agent',
                    'created_at',
                    'updated_at',
                ]);
                $this->writeStream($handle, $headerLine, $useGzip);

                DB::table('activity_logs')
                    ->where('id', '<=', $maxId)
                    ->where('created_at', '<', $cutoffStr)
                    ->orderBy('id')
                    ->chunkById($chunkSize, function ($rows) use ($handle, $useGzip, &$archivedCount) {
                        $buffer = '';
                        foreach ($rows as $row) {
                            $buffer .= $this->formatCsvRow([
                                $row->id,
                                $row->user_id,
                                $row->user_type,
                                $row->user_name,
                                $row->action,
                                $row->description,
                                $row->ip_address,
                                $row->user_agent,
                                $row->created_at,
                                $row->updated_at,
                            ]);
                            $archivedCount++;
                        }
                        if ($buffer !== '') {
                            $this->writeStream($handle, $buffer, $useGzip);
                        }
                    });

                $closed = $useGzip ? gzclose($handle) : fclose($handle);
                $handle = null;

                if (!$closed) {
                    throw new RuntimeException('Gagal menutup stream file arsip log.');
                }

                if (!@rename($tempPath, $archivePath)) {
                    throw new RuntimeException("Gagal memindahkan arsip sementara ke {$archivePath}");
                }

                @chmod($archivePath, 0664);
                $archiveSizeBytes = (int) @filesize($archivePath);
            } catch (\Throwable $e) {
                if ($handle !== null) {
                    $useGzip ? @gzclose($handle) : @fclose($handle);
                }
                if (File::exists($tempPath)) {
                    @unlink($tempPath);
                }
                throw $e;
            }
        }

        // Step 2: Delete archived rows in safe batches to avoid locking production tables
        $deletedCount = 0;
        do {
            $ids = DB::table('activity_logs')
                ->where('id', '<=', $maxId)
                ->where('created_at', '<', $cutoffStr)
                ->orderBy('id')
                ->limit($chunkSize)
                ->pluck('id');

            if ($ids->isEmpty()) {
                break;
            }

            $deletedCount += DB::table('activity_logs')
                ->whereIn('id', $ids->all())
                ->delete();
        } while ($ids->count() === $chunkSize);

        // Step 3: Optionally optimize table on MySQL/MariaDB to reclaim freed space
        $optimized = false;
        if ($optimize && $deletedCount > 0 && in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            try {
                DB::statement('OPTIMIZE TABLE activity_logs');
                $optimized = true;
            } catch (\Throwable $e) {
                Log::warning('OPTIMIZE TABLE activity_logs gagal (non-fatal): ' . $e->getMessage());
            }
        }

        return [
            'cutoff' => $cutoffStr,
            'archived_count' => $archivedCount,
            'deleted_count' => $deletedCount,
            'archive_filename' => $archiveFilename,
            'archive_path' => $archivePath,
            'archive_size_bytes' => $archiveSizeBytes,
            'optimized' => $optimized,
        ];
    }

    /**
     * List existing archive files sorted newest-first.
     */
    public function listArchives(): array
    {
        $dir = $this->archiveDirectory();
        if (!File::isDirectory($dir) || !is_readable($dir)) {
            return [];
        }

        $archives = [];
        try {
            foreach (File::files($dir) as $file) {
                $name = $file->getFilename();
                if (!preg_match('/^activity_logs_[A-Za-z0-9_.-]+\.csv(\.gz)?$/', $name)) {
                    continue;
                }
                $archives[] = [
                    'filename' => $name,
                    'size_bytes' => $file->getSize(),
                    'size_human' => $this->formatBytes($file->getSize()),
                    'modified_at' => date('d/m/Y H:i:s', $file->getMTime()),
                    'mtime' => $file->getMTime(),
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Tidak dapat membaca direktori arsip activity_logs: ' . $e->getMessage());
            return [];
        }

        usort($archives, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        return $archives;
    }

    /**
     * Safely resolve an archive filename to an absolute path, blocking path traversal.
     */
    public function resolveArchivePath(string $filename): ?string
    {
        $safeName = basename($filename);
        if ($safeName !== $filename || !preg_match('/^activity_logs_[A-Za-z0-9_.-]+\.csv(\.gz)?$/', $safeName)) {
            return null;
        }

        $path = $this->archiveDirectory() . DIRECTORY_SEPARATOR . $safeName;
        return File::exists($path) ? $path : null;
    }

    public function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        $units = ['KB', 'MB', 'GB'];
        $value = $bytes / 1024;
        foreach ($units as $unit) {
            if ($value < 1024 || $unit === 'GB') {
                return number_format($value, 2) . ' ' . $unit;
            }
            $value /= 1024;
        }
        return number_format($value, 2) . ' GB';
    }

    private function formatCsvRow(array $fields): string
    {
        $mem = fopen('php://temp', 'r+');
        fputcsv($mem, $fields);
        rewind($mem);
        $line = stream_get_contents($mem);
        fclose($mem);
        return (string) $line;
    }

    private function writeStream($handle, string $data, bool $useGzip): void
    {
        $written = $useGzip ? gzwrite($handle, $data) : fwrite($handle, $data);
        if ($written === false) {
            throw new RuntimeException('Gagal menulis data ke file arsip log.');
        }
    }
}
