<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchTalentaTimeoff extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-timeoff';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ambil dan simpan data timeoff Mekari Talenta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller = $controller->getTimeOff();

        $this->info('Data Timeoff sudah berhasil disimpan');
    }
}
