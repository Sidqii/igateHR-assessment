<?php

namespace App\Console\Commands;

use App\Http\Controllers\ApiRequestController;
use Illuminate\Console\Command;

class FetchTalentaActivities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-talenta-activities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tarik dan simpan data absen Mekari Talenta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $controller = app()->make(ApiRequestController::class);
        $controller->tarikSimpanAbsen();

        $this->info('Data absensi sudah ditarik dan berhasil disimpan');
    }
}
