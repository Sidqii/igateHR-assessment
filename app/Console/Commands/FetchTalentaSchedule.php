<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchTalentaSchedule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-schedule {--date= : Tanggal spesifik (YYYY-MM-DD)}';  // php artisan app:fetch-talenta-schedule --date=2026-07-30

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik dan simpan data schedule';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $customDate = $this->option('date');
        $controller->getScheduleEmployee($customDate);

        if ($customDate) {
            $this->info("Data shift schedule untuk tanggal {$customDate} sudah ditarik dan berhasil disimpan");
        } else {
            $this->info('Data Schedule sudah berhasil ditarik dan disimpan');
        }
    }
}
