<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ApiRequestController;

class FetchTalentaLiveAttend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-live-attend {--full : Tarik data historis (45 hari kebelakang) untuk menangkap perubahan lama} {--date= : Tanggal spesifik (YYYY-MM-DD)} {--user_id= : Spesifik User ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik dan simpan data update absen Mekari Talenta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $customDate = $this->option('date');
        $customUserId = $this->option('user_id');

        if ($customDate || $customUserId) {
            $this->info("Memulai tarikan data live attendance...");
            if ($customDate) $this->info("- Tanggal: {$customDate}");
            if ($customUserId) $this->info("- User ID: {$customUserId}");

            $controller->getLiveAttend($customDate, $customDate, $customUserId);
            $this->info('Data live attendance spesifik sudah ditarik dan disimpan.');
            return;
        }

        if ($this->option('full')) {
            $this->info('Memulai tarikan full (45 hari kebelakang)...');
            $startDate = \Carbon\Carbon::now()->subDays(45)->format('Y-m-d');
            $controller->getLiveAttend($startDate);
            $this->info('Data live attendance (45 hari historis) sudah ditarik dan berhasil disimpan');
        } else {
            $controller->getLiveAttend();
            $this->info('Data live attendance (3 hari terakhir) sudah ditarik dan berhasil disimpan');
        }
    }
}
