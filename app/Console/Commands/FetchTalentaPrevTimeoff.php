<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ApiRequestController;

class FetchTalentaPrevTimeoff extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-prev-timeoff';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ambil dan simpan data timeoff bulan lalu Mekari Talenta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller = $controller->getTimeOffPrevMonth();

        $this->info('Data Timeoff sudah berhasil disimpan');
    }
}
