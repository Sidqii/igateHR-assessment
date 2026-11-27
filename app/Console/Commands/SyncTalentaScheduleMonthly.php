<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class SyncTalentaScheduleMonthly extends Command
{
    /**
     * The name and signature of the console command.
     * Untuk jalankan bulan tertentu ==> php artisan app:sync-talenta-schedule-monthly --month=1 --year=2026
     * @var string
     */
    protected $signature = 'app:sync-talenta-schedule-monthly {--month= : Bulan (1-12) (Default: bulan berjalan)} {--year= : Tahun (YYYY) (Default: tahun berjalan)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi paksa data jadwal (schedule) karyawan untuk 1 bulan penuh secara aman.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi jadwal bulanan... Proses ini mungkin membutuhkan waktu beberapa menit.');
        $month = $this->option('month');
        $year = $this->option('year');

        $controller = app()->make(ApiRequestController::class);
        $result = $controller->syncScheduleEmployeeMonthly($month, $year);

        $this->info('Proses Selesai: ' . $result);
    }
}
