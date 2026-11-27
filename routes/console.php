<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule penarikan data absen dari talenta
Schedule::command('app:fetch-talenta-activities')   // Schedule absen talenta
    ->timezone('Asia/Jakarta')
    ->everyThirtyMinutes()
    ->withoutOverlapping(60);

// Schedule penarikan data shift in out dari talenta
Schedule::command('app:fetch-talenta-schedule')   // Schedule shift talenta
    ->timezone('Asia/Jakarta')
    ->everyThirtyMinutes()
    ->withoutOverlapping(60);

// Group Schedule
Schedule::hourly()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(60) // Mencegah group ini berjalan dobel jika proses sebelumnya belum selesai (Batas 60 menit)
    ->group(function () {
        Schedule::command('app:fetch-talenta-timeoff'); // Schedule penarikan data timeoff dari talenta
        Schedule::command('app:fetch-talenta-employee'); // Schedule penarikan data karyawan dari talenta
        Schedule::command('app:fetch-cuti-log'); // Schedule penarikan data cuti dari Talenta
        Schedule::command('app:fetch-eska-absen'); // Schedule penarikan data absen dari eskalink
        Schedule::command('app:fetch-talenta-live-attend'); // Schedule penarikan data update absen dari talenta
    });

Schedule::command('app:fetch-talenta-prev-timeoff') // Schedule timeoff bulan lalu
    ->timezone('Asia/Jakarta')
    ->everyOddHour() // Jalan tiap jam ganjil (1,3,5,7,..)
    ->withoutOverlapping(60);

// Schedule pengiriman log error harian ke email setiap jam 23:55
// Schedule::command('app:send-daily-error-log')
//     ->timezone('Asia/Jakarta')
//     ->dailyAt('23:00')
//     ->withoutOverlapping(15);

// Schedule penarikan live attend HISTORIS (60 hari kebelakang) setiap jam 01:00 pagi
Schedule::command('app:fetch-talenta-live-attend --full')
    ->timezone('Asia/Jakarta')
    ->dailyAt('01:00')
    ->withoutOverlapping(60);
