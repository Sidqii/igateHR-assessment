<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchTalentaEmployee extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-employee';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik dan simpan data Pegawai dari Talenta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller->getAllEmployee();
        $this->info('Data Karyawan sudah berhasil ditarik dan disimpan ');
    }
}
