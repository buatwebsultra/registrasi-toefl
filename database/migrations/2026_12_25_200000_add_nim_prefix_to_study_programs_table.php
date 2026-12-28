<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('study_programs')) {
            return;
        }

        if (!Schema::hasColumn('study_programs', 'nim_prefix')) {
            Schema::table('study_programs', function (Blueprint $table) {
                $table->string('nim_prefix', 50)->nullable()->after('level');
            });
        }

        // Auto-populate nim_prefix from historical confirmed UHO student records
        // so both local and production databases immediately get accurate UHO prefixes.
        if (!Schema::hasTable('participants')) {
            return;
        }

        $rows = DB::table('participants')
            ->join('study_programs', 'participants.study_program_id', '=', 'study_programs.id')
            ->whereNull('participants.deleted_at')
            ->where('participants.status', 'confirmed')
            ->where('study_programs.name', '!=', 'UMUM')
            ->select('study_programs.id as sp_id', 'participants.nim')
            ->orderBy('participants.id')
            ->get();

        $countsBySp = [];
        foreach ($rows as $row) {
            $nim = strtoupper(trim((string) $row->nim));
            $len = strlen($nim);
            if ($len < 9 || $len > 10) {
                continue;
            }

            if ($len === 10 && (str_starts_with($nim, 'G3') || str_starts_with($nim, 'HA1A1'))) {
                $prefix = substr($nim, 0, 5);
            } elseif ($len === 9) {
                $prefix = substr($nim, 0, 4);
            } else {
                continue;
            }

            // Valid UHO prefix: starts with letter, second char digit, third char letter
            if (!preg_match('/^[A-Z][0-9][A-Z][0-9A-Z]{1,2}$/', $prefix)) {
                continue;
            }

            $countsBySp[$row->sp_id][$prefix] = ($countsBySp[$row->sp_id][$prefix] ?? 0) + 1;
        }

        foreach ($countsBySp as $spId => $prefixCounts) {
            arsort($prefixCounts);
            $total = array_sum($prefixCounts);
            $selected = [];

            foreach ($prefixCounts as $prefix => $cnt) {
                if (count($selected) === 0) {
                    $selected[] = $prefix;
                } elseif ($cnt >= 3 && ($cnt / $total) >= 0.05) {
                    $selected[] = $prefix;
                }
                if (count($selected) >= 3) {
                    break;
                }
            }

            if (!empty($selected)) {
                DB::table('study_programs')
                    ->where('id', $spId)
                    ->whereNull('nim_prefix')
                    ->update(['nim_prefix' => implode(',', $selected)]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('study_programs') && Schema::hasColumn('study_programs', 'nim_prefix')) {
            Schema::table('study_programs', function (Blueprint $table) {
                $table->dropColumn('nim_prefix');
            });
        }
    }
};
