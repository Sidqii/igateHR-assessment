<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendDailyErrorLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-daily-error-log {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim rangkuman log error harian ke email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Ambil argumen 'date' jika ada, jika kosong gunakan tanggal hari ini
        $today = $this->argument('date') ?: \Carbon\Carbon::now()->format('Y-m-d');
        $logPath = storage_path('logs/laravel.log');

        $errors = [];
        if (file_exists($logPath)) {
            $handle = fopen($logPath, 'r');
            if ($handle) {
                while (($line = fgets($handle)) !== false) {
                    // Cari baris yang diawali dengan tanggal hari ini dan mengandung '.ERROR:'
                    if (strpos($line, "[$today") === 0 && strpos($line, '.ERROR:') !== false) {
                        $errors[] = trim($line);
                    }
                }
                fclose($handle);
            }
        }

        // Cek schedule yang terhenti paksa (killed by cPanel)
        $killedSchedules = [];
        $runningSchedules = \Illuminate\Support\Facades\Cache::get('running_schedules_list', []);
        foreach ($runningSchedules as $hash => $data) {
            $startedAt = \Carbon\Carbon::parse($data['started_at']);
            // Jika sudah berjalan lebih dari 60 menit, asumsikan di-kill paksa oleh server (timeout/OOM)
            if (now()->diffInMinutes($startedAt) >= 60) {
                $killedSchedules[] = "Schedule `{$data['command']}` kemungkinan TERHENTI PAKSA (KILLED). (Mulai: {$data['started_at']})";

                // Bersihkan cache agar tidak terus menerus dilaporkan hari berikutnya
                unset($runningSchedules[$hash]);
            }
        }

        // Simpan sisa jadwal yang masih valid
        \Illuminate\Support\Facades\Cache::put('running_schedules_list', $runningSchedules, now()->addHours(24));

        if (empty($errors) && empty($killedSchedules)) {
            $this->info('Tidak ada error atau schedule yang terhenti hari ini.');
            return;
        }

        $emailTujuan = env('ERROR_REPORT_EMAIL', env('MAIL_FROM_ADDRESS', 'support@danpacpharma.com'));

        $html = "<h3>Laporan Error Sistem Harian (igatehr) - $today</h3>";

        if (!empty($killedSchedules)) {
            $html .= "<p><strong>PERINGATAN: Ditemukan " . count($killedSchedules) . " Schedule yang Terhenti Paksa (Killed) oleh Server:</strong></p>";
            $html .= "<ul style='background-color:#fff3cd; color:#856404; padding:15px; border-radius:5px;'>";
            foreach ($killedSchedules as $killed) {
                $html .= "<li style='margin-bottom:10px; font-weight:bold;'>" . htmlspecialchars($killed) . "</li>";
            }
            $html .= "</ul>";
        }

        if (!empty($errors)) {
            $html .= "<p>Ditemukan <strong>" . count($errors) . "</strong> error code pada log hari ini:</p>";
            $html .= "<ul style='background-color:#f8d7da; color:#721c24; padding:15px; border-radius:5px;'>";
            foreach ($errors as $error) {
                $html .= "<li style='margin-bottom:10px; font-family:monospace;'>" . htmlspecialchars($error) . "</li>";
            }
            $html .= "</ul>";
        }

        $html .= "<p><em>Pesan ini dikirim secara otomatis oleh sistem penjadwalan.</em></p>";

        \Illuminate\Support\Facades\Mail::html($html, function ($msg) use ($today, $emailTujuan) {
            $msg->to($emailTujuan)
                ->subject("Laporan Error Sistem & Schedule - $today");
        });

        $totalLaporan = count($errors) + count($killedSchedules);
        $this->info("Berhasil mengirim $totalLaporan temuan ke $emailTujuan.");
    }
}
