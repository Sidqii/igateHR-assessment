<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Console\Events\ScheduledTaskFinished;
use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Console\Events\ScheduledTaskSkipped;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mencatat waktu mulai eksekusi setiap schedule ke cache
        Event::listen(ScheduledTaskStarting::class, function (ScheduledTaskStarting $event) {
            $cmd = $event->task->command;
            if ($cmd) {
                $running = Cache::get('running_schedules_list', []);
                $running[md5($cmd)] = [
                    'command' => $cmd,
                    'started_at' => Carbon::now()->toDateTimeString()
                ];
                Cache::put('running_schedules_list', $running, now()->addHours(24));
            }
        });

        // Menghapus cache saat schedule selesai, gagal secara normal, atau dilewati
        $clearCache = function ($event) {
            $cmd = $event->task->command;
            if ($cmd) {
                $running = Cache::get('running_schedules_list', []);
                if (isset($running[md5($cmd)])) {
                    unset($running[md5($cmd)]);
                    Cache::put('running_schedules_list', $running, now()->addHours(24));
                }
            }
        };

        Event::listen(ScheduledTaskFinished::class, $clearCache);
        Event::listen(ScheduledTaskFailed::class, $clearCache);
        Event::listen(ScheduledTaskSkipped::class, $clearCache);
    }
}
