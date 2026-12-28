<?php

namespace App\Console\Commands;

use App\Services\ActivityLogArchiver;
use Illuminate\Console\Command;

class PruneActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'logs:prune
                            {--months= : Jumlah bulan log terbaru yang dipertahankan (default: config/env ACTIVITY_LOG_RETENTION_MONTHS = 6)}
                            {--days= : Alternatif retensi dalam jumlah hari (menggantikan --months)}
                            {--chunk=2000 : Jumlah baris per batch arsip & hapus}
                            {--no-archive : Hapus langsung tanpa membuat file arsip .csv.gz}
                            {--optimize : Jalankan OPTIMIZE TABLE activity_logs setelah pembersihan (MySQL/MariaDB)}
                            {--dry-run : Simulasi saja tanpa mengarsipkan atau menghapus data}';

    /**
     * The console command description.
     */
    protected $description = 'Arsipkan (.csv.gz) dan bersihkan activity_logs yang lebih lama dari masa retensi agar database tetap ringan.';

    public function handle(ActivityLogArchiver $archiver): int
    {
        $daysOpt = $this->option('days');
        $monthsOpt = $this->option('months');
        $chunkSize = (int) $this->option('chunk');
        $shouldArchive = !$this->option('no-archive');
        $shouldOptimize = (bool) $this->option('optimize');
        $isDryRun = (bool) $this->option('dry-run');

        if ($daysOpt !== null && $daysOpt !== '') {
            $days = (int) $daysOpt;
            if ($days < 1) {
                $this->error('Opsi --days harus bernilai minimal 1.');
                return self::FAILURE;
            }
            $cutoff = now()->subDays($days);
            $retentionLabel = "{$days} hari terakhir";
        } else {
            $months = ($monthsOpt !== null && $monthsOpt !== '')
                ? (int) $monthsOpt
                : $archiver->defaultRetentionMonths();

            if ($months < 1) {
                $this->error('Opsi --months harus bernilai minimal 1.');
                return self::FAILURE;
            }
            $cutoff = now()->subMonths($months);
            $retentionLabel = "{$months} bulan terakhir";
        }

        $preview = $archiver->preview($cutoff);

        $this->info("Retensi aktif : {$retentionLabel} (batas: < {$preview['cutoff']})");
        $this->line('Total log saat ini       : ' . number_format($preview['total_logs']));
        $this->line('Log memenuhi syarat arsip: ' . number_format($preview['eligible_count']));
        $this->line('Estimasi tersisa di DB   : ' . number_format($preview['remaining_count']));

        if ($preview['eligible_count'] === 0) {
            $this->info('Tidak ada log lama yang perlu dibersihkan.');
            return self::SUCCESS;
        }

        $this->line("Rentang log lama         : {$preview['oldest_eligible_at']} s.d. {$preview['newest_eligible_at']}");

        if ($isDryRun) {
            $this->warn('[DRY-RUN] Tidak ada file arsip yang dibuat dan tidak ada baris yang dihapus.');
            return self::SUCCESS;
        }

        $this->info($shouldArchive
            ? 'Mengarsipkan log lama ke .csv.gz lalu menghapus per batch...'
            : 'Menghapus log lama tanpa arsip per batch...'
        );

        $result = $archiver->prune($cutoff, $shouldArchive, $chunkSize, $shouldOptimize);

        if ($result['archive_filename']) {
            $sizeHuman = $archiver->formatBytes((int) $result['archive_size_bytes']);
            $this->info("Arsip tersimpan : {$result['archive_path']} ({$sizeHuman})");
        }

        $this->info('Total baris dihapus : ' . number_format($result['deleted_count']));

        if ($shouldOptimize) {
            $this->line($result['optimized']
                ? 'OPTIMIZE TABLE activity_logs : BERHASIL'
                : 'OPTIMIZE TABLE activity_logs : dilewati/tidak didukung driver');
        }

        return self::SUCCESS;
    }
}
