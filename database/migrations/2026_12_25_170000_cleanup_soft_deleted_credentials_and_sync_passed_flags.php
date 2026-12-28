<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Clean up leftover credentials on soft-deleted participants and synchronize
     * the raw `passed` column with canonical passing grade rules.
     */
    public function up(): void
    {
        if (!Schema::hasTable('participants')) {
            return;
        }

        // 1. Clear username, password, and verification_token on all soft-deleted rows
        //    so deleted usernames can be reused and stale credentials are not retained.
        DB::table('participants')
            ->whereNotNull('deleted_at')
            ->where(function ($query) {
                $query->whereNotNull('username')
                    ->orWhereNotNull('password')
                    ->orWhereNotNull('verification_token');
            })
            ->update([
                'username' => null,
                'password' => null,
                'verification_token' => null,
            ]);

        // 2. Synchronize raw `participants.passed` column with study_programs.passing_grade
        //    (matching App\Models\Participant::getPassedAttribute()).
        $studyPrograms = Schema::hasTable('study_programs')
            ? DB::table('study_programs')->get(['id', 'level', 'passing_grade'])->keyBy('id')
            : collect();

        DB::table('participants')
            ->select(['id', 'study_program_id', 'academic_level', 'test_score', 'passed'])
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->chunkById(500, function ($rows) use ($studyPrograms) {
                $toPass = [];
                $toFail = [];

                foreach ($rows as $row) {
                    $score = $row->test_score !== null ? (int) $row->test_score : 0;
                    $rawPassed = (int) $row->passed;

                    if ($score <= 0) {
                        $calcPassed = 0;
                    } else {
                        $sp = $row->study_program_id ? $studyPrograms->get($row->study_program_id) : null;

                        if ($sp && $sp->passing_grade !== null) {
                            $threshold = (int) $sp->passing_grade;
                        } else {
                            $threshold = match ($this->normalizeAcademicLevel($sp->level ?? null, $row->academic_level ?? null)) {
                                'master' => 450,
                                'doctorate' => 500,
                                default => 410,
                            };
                        }

                        $calcPassed = $score >= $threshold ? 1 : 0;
                    }

                    if ($rawPassed !== $calcPassed) {
                        if ($calcPassed === 1) {
                            $toPass[] = $row->id;
                        } else {
                            $toFail[] = $row->id;
                        }
                    }
                }

                if (!empty($toPass)) {
                    DB::table('participants')->whereIn('id', $toPass)->update(['passed' => 1]);
                }

                if (!empty($toFail)) {
                    DB::table('participants')->whereIn('id', $toFail)->update(['passed' => 0]);
                }
            });
    }

    /**
     * Data cleanup is intentionally non-destructive on rollback.
     */
    public function down(): void
    {
        // No-op: credentials on soft-deleted records and stale `passed` flags
        // should not be restored on migration rollback.
    }

    private function normalizeAcademicLevel(?string $studyProgramLevel, ?string $participantLevel): string
    {
        $levelMap = [
            'bachelor' => 'undergraduate',
            'sarjana' => 'undergraduate',
            's1' => 'undergraduate',
            'undergraduate' => 'undergraduate',
            'master' => 'master',
            'magister' => 'master',
            's2' => 'master',
            'graduate' => 'master',
            'doctor' => 'doctorate',
            'doktor' => 'doctorate',
            's3' => 'doctorate',
            'doctoral' => 'doctorate',
            'doctorate' => 'doctorate',
        ];

        if ($studyProgramLevel !== null && trim($studyProgramLevel) !== '') {
            $raw = strtolower(trim($studyProgramLevel));
            if (isset($levelMap[$raw])) {
                return $levelMap[$raw];
            }
            if (str_contains($raw, 's1') || str_contains($raw, 'sarjana') || str_contains($raw, 'bachelor')) {
                return 'undergraduate';
            }
            if (str_contains($raw, 's2') || str_contains($raw, 'magister') || str_contains($raw, 'master')) {
                return 'master';
            }
            if (str_contains($raw, 's3') || str_contains($raw, 'doktor') || str_contains($raw, 'doctor')) {
                return 'doctorate';
            }
        }

        if ($participantLevel !== null && trim($participantLevel) !== '') {
            $raw = strtolower(trim($participantLevel));
            if (str_contains($raw, 's1') || str_contains($raw, 'sarjana') || str_contains($raw, 'bachelor') || str_contains($raw, 'undergraduate')) {
                return 'undergraduate';
            }
            if (str_contains($raw, 's2') || str_contains($raw, 'magister') || str_contains($raw, 'master')) {
                return 'master';
            }
            if (str_contains($raw, 's3') || str_contains($raw, 'doktor') || str_contains($raw, 'doctor')) {
                return 'doctorate';
            }
        }

        return 'undergraduate';
    }
};
