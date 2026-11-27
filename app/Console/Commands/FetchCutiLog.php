<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchCutiLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-cuti-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik data cuti';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller->getCutiLog();

        $result = $controller->getCutiLog();

        $this->info('Data Cuti sudah ditarik dan berhasil disimpan');
    }
}
