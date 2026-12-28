<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Arsipkan (.csv.gz) dan bersihkan activity_logs lama setiap tanggal 1 pukul 02:00.
// Masa retensi default mengikuti env ACTIVITY_LOG_RETENTION_MONTHS (default: 6 bulan).
Schedule::command('logs:prune --optimize')
    ->monthlyOn(1, '02:00')
    ->withoutOverlapping();
