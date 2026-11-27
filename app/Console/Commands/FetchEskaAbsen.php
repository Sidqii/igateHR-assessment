<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchEskaAbsen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-eska-absen';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik dan simpan absensi eskalink';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller->getAbsenEska();

        $this->info('Data absensi Eskalink sudah ditarik dan berhasil disimpan');
    }
}
