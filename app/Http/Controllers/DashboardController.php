<?php

namespace App\Http\Controllers;

use App\Models\Cutilog;
use App\Models\Employee;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\TalentaAbsen;
use App\Models\Timeoff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function getScheduleKerja()
    {
        $user = Auth::user()->user_talenta_id;
        $hariIni = Carbon::today()->format('Y-m-d');
        $startDate = Carbon::parse($hariIni)->startOfYear()->format('Y-m-d');

        return Schedule::where('user_id', $user)
            ->where('shift_sc_in', '!=', '00:00:00')
            ->whereBetween('shift_date', [$startDate, $hariIni])
            ->pluck('shift_date')
            ->unique()
            ->values();
    }

    public function getKehadiran()
    {
        $user = Auth::user()->user_talenta_id;
        // $hariIni = '2025-03-31';
        // $startDate = '2025-03-01';
        $hariIni = Carbon::now()->format('Y-m-d');
        $startDate = Carbon::parse($hariIni)->startOfYear()->format('Y-m-d');

        return TalentaAbsen::where('employee_id_fk', $user)
            ->whereBetween('tanggal', [$startDate, $hariIni])
            ->whereNotNull('time')
            ->where('type', 'Clock In')
            ->distinct()
            ->pluck('tanggal');
    }

    public function getSaldoCuti()
    {
        $user = Auth::user()->user_talenta_id;

        return Cutilog::where('user_id', $user);
    }

    public function getTelatSummary()
    {
        $userId = Auth::user()->user_talenta_id;

        // $today = '2025-03-31';
        // $startDate = '2025-03-01';
        $today = Carbon::today()->format('Y-m-d');
        $startDate = Carbon::parse($today)->startOfYear()->format('Y-m-d');

        // Ambil semua jadwal masuk user
        $schedules = Schedule::where('user_id', $userId)
            ->whereNot('shift_sc_in', '00:00:00')
            ->whereBetween('shift_date', [$startDate, $today])
            ->get()
            ->keyBy('shift_date'); // supaya bisa akses cepat pakai tanggal

        // Ambil semua clock-in user
        $attendances = TalentaAbsen::where('employee_id_fk', $userId)
            ->whereBetween('tanggal', [$startDate, $today])
            ->where('type', 'Clock In')
            ->whereNotNull('time')
            ->select('tanggal', DB::raw('MIN(time) as time')) // ambil jam masuk pertama per hari
            ->groupBy('tanggal')
            ->get();

        $onTime = 0;
        $telatRingan = 0; // ≤ 15 menit
        $telatBerat = 0;  // > 15 menit

        foreach ($attendances as $absen) {
            $tanggal = $absen->tanggal;

            if (isset($schedules[$tanggal])) {
                $shiftMasuk = Carbon::parse($schedules[$tanggal]->shift_sc_in);
                $clockIn = Carbon::parse($absen->time);

                $diffInSeconds = $shiftMasuk->diffInSeconds($clockIn, false); // false = arah negatif
                if ($diffInSeconds <= 59) {
                    $onTime++;
                } elseif ($diffInSeconds > 59 && $diffInSeconds <= 959) {
                    $telatRingan++;
                } elseif ($diffInSeconds > 959) {
                    $telatBerat++;
                }
            }
        }

        return [
            'onTime' => $onTime,
            'telat_≤15_menit' => $telatRingan,
            'telat_>15_menit' => $telatBerat
        ];
    }

    public function getkehadiranPerBulan()
    {
        $userId = Auth::user()->user_talenta_id;
        $tahun = Carbon::now()->year;
        $bulanIni = Carbon::now()->month;

        $totalHariKerjaPerBulan = [];
        $totalKehadiranPerBulan = [];
        $totalOntimePerBulan = [];
        $totalTelat15PerBulan = [];
        $totalTelatLebih15PerBulan = [];
        $labelsBulan = [];

        $startOfYear = Carbon::createFromDate($tahun, 1, 1)->startOfYear()->toDateString();
        $endOfCurrentMonth = Carbon::createFromDate($tahun, $bulanIni, 1)->endOfMonth()->toDateString();

        $allSchedules = Schedule::where('user_id', $userId)
            ->whereBetween('shift_date', [$startOfYear, $endOfCurrentMonth])
            ->get();

        $schedulesByDate = $allSchedules->keyBy(function ($item) {
            return Carbon::parse($item->shift_date)->toDateString();
        });

        $allAbsen = TalentaAbsen::where('employee_id_fk', $userId)
            ->where('type', 'Clock In')
            ->whereNotNull('time')
            ->whereBetween('tanggal', [$startOfYear, $endOfCurrentMonth])
            ->select('tanggal', DB::raw('MIN(time) as time'))
            ->groupBy('tanggal')
            ->get();

        for ($bulan = 1; $bulan <= $bulanIni; $bulan++) {
            // Format tanggal awal dan akhir bulan
            $startOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->toDateString();
            $endOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

            // Label bulan (Jan, Feb, dst.)
            $labelsBulan[] = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('M Y');

            // Total Hari Kerja dari Schedule (dalam memory)
            $hariKerja = $allSchedules->filter(function ($item) use ($startOfMonth, $endOfMonth) {
                $shiftDate = Carbon::parse($item->shift_date)->toDateString();
                return $item->shift_sc_in !== '00:00:00'
                    && $shiftDate >= $startOfMonth
                    && $shiftDate <= $endOfMonth;
            })->pluck('shift_date')->unique()->count();

            $totalHariKerjaPerBulan[] = $hariKerja;

            // Absen bulan ini dari collection
            $absenBulanIni = $allAbsen->filter(function ($item) use ($startOfMonth, $endOfMonth) {
                $tgl = Carbon::parse($item->tanggal)->toDateString();
                return $tgl >= $startOfMonth && $tgl <= $endOfMonth;
            });

            $totalKehadiran = 0;
            $ontime = 0;
            $telat15 = 0;
            $telatLebih15 = 0;

            foreach ($absenBulanIni as $a) {
                $tgl = Carbon::parse($a->tanggal)->toDateString();
                $shift = $schedulesByDate->get($tgl);

                if ($shift) {
                    $totalKehadiran++;

                    $jamShift = Carbon::parse($shift->shift_sc_in);
                    $jamMasuk = Carbon::parse($a->time);
                    $selisihDetik = $jamShift->diffInSeconds($jamMasuk, false);

                    if ($selisihDetik <= 59) {
                        $ontime++;
                    } elseif ($selisihDetik > 59 && $selisihDetik <= 959) {
                        $telat15++;
                    } else {
                        $telatLebih15++;
                    }
                }
            }
            $totalKehadiranPerBulan[] = $totalKehadiran;
            $totalOntimePerBulan[] = $ontime;
            $totalTelat15PerBulan[] = $telat15;
            $totalTelatLebih15PerBulan[] = $telatLebih15;
        }

        return [
            'bulan' => $labelsBulan,
            'hari_kerja' => $totalHariKerjaPerBulan,
            'kehadiran' => $totalKehadiranPerBulan,
            'ontime' => $totalOntimePerBulan,
            'telatB15' => $totalTelat15PerBulan,
            'telatA15' => $totalTelatLebih15PerBulan
        ];
    }

    public function getTimeoffPerBulan()
    {
        $userId = Auth::user()->user_talenta_id; // kalau mau per user
        $tahun = Carbon::now()->year;
        $bulanIni = Carbon::now()->month;

        $labelsBulan = [];
        $cutiPerBulan = [];
        $sakitPerBulan = [];
        $unpaidPerBulan = [];

        $startOfYear = Carbon::createFromDate($tahun, 1, 1)->startOfYear()->toDateString();
        $endOfCurrentMonth = Carbon::createFromDate($tahun, $bulanIni, 1)->endOfMonth()->toDateString();

        $allTimeoffs = Timeoff::where('user_id', $userId)
            ->whereIn('policy_name', ['Cuti Tahunan', 'Sakit', 'Unpaid Leave'])
            ->whereBetween('start_date', [$startOfYear, $endOfCurrentMonth])
            ->where('status', 'Approved')
            ->get(['start_date', 'request_type', 'days', 'policy_name']);

        for ($bulan = 1; $bulan <= $bulanIni; $bulan++) {
            // Format tanggal awal dan akhir bulan
            $startOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->toDateString();
            $endOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

            // Label bulan (Jan, Feb, dst.)
            $labelsBulan[] = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('M Y');

            $monthTimeoffs = $allTimeoffs->filter(function ($item) use ($startOfMonth, $endOfMonth) {
                $startDate = Carbon::parse($item->start_date)->toDateString();
                return $startDate >= $startOfMonth && $startDate <= $endOfMonth;
            });

            // === Hitung Cuti (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $cutiList = $monthTimeoffs->where('policy_name', 'Cuti Tahunan')
                ->unique(function ($item) {
                    return $item->start_date . '-' . $item->request_type . '-' . $item->days;
                });

            $cuti = $cutiList->sum(function ($item) {
                if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                    return 0.5;
                }
                return $item->days;
            });

            // === Hitung Sakit (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $sakitList = $monthTimeoffs->where('policy_name', 'Sakit')
                ->unique(function ($item) {
                    return $item->start_date . '-' . $item->request_type . '-' . $item->days;
                });

            $sakit = $sakitList->sum(function ($item) {
                if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                    return 0.5;
                }
                return $item->days;
            });

            // === Hitung Ijin / Unpaid Leave (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $unpaidList = $monthTimeoffs->where('policy_name', 'Unpaid Leave')
                ->unique(function ($item) {
                    return $item->start_date . '-' . $item->request_type . '-' . $item->days;
                });

            $unpaid = $unpaidList->sum(function ($item) {
                if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                    return 0.5;
                }
                return $item->days;
            });

            $cutiPerBulan[] = $cuti ?? 0;
            $sakitPerBulan[] = $sakit ?? 0;
            $unpaidPerBulan[] = $unpaid ?? 0;
        }

        return [
            'bulan' => $labelsBulan,
            'cuti' => $cutiPerBulan,
            'sakit' => $sakitPerBulan,
            'unpaid' => $unpaidPerBulan
        ];
    }

    public function index()
    {
        Carbon::setlocale('id');
        $now = Carbon::now();
        $todayDate = Carbon::now()->format('Y-m-d');
        $hari = Carbon::today()->translatedFormat('l');
        $today = Carbon::today()->translatedFormat('d F Y');
        $awalTahun = Carbon::parse($now)->startOfYear()->translatedFormat('F');
        $bulanIni = Carbon::parse($now)->translatedFormat('F');
        $firstDayYear  = Carbon::parse($now)->startOfYear()->format('Y-m-d');

        $fHariKerja = $this->getScheduleKerja();
        $fKehadiran = $this->getKehadiran();
        $fSaldoCuti = $this->getSaldoCuti();    // query builder dasar

        $totalHariKerja = $fHariKerja->count();
        // $totalKehadiran = $fKehadiran->intersect($fHariKerja)->count();
        $totalKehadiran = $fKehadiran->count();
        $tidakHadir = $totalHariKerja - $totalKehadiran;
        $persenKehadiran = round(($totalKehadiran / $totalHariKerja) * 100, 1);

        $logCutiAwal = (clone $fSaldoCuti)->where('tanggal', $firstDayYear)->first();   // ambil saldo cuti awal tahun
        $saldoAwalCuti = $logCutiAwal->ending_balance ?? 0;  // munculkan saldo cuti awal
        $logCutiTerbaru = (clone $fSaldoCuti)->where('tanggal', '<=', $todayDate)
            ->orderBy('tanggal', 'desc')
            ->first();

        $logCutiTerpakai = (clone $fSaldoCuti)->whereBetween('tanggal', [$firstDayYear, $todayDate])
            ->sum('timeoff_taken');
        $cutiTerpakai = abs($logCutiTerpakai);  // abs menghilangkan tanda minus

        $logCutiHangus = (clone $fSaldoCuti)->whereBetween('tanggal', [$firstDayYear, $todayDate])
            ->sum('expired');
        $cutiHangus = abs($logCutiHangus);

        $cutiSisa = $logCutiTerbaru->ending_balance;


        $telat = $this->getTelatSummary();

        $chartKehadiran = $this->getkehadiranPerBulan();

        $chartTimeoff = $this->getTimeoffPerBulan();

        $userId = Auth::user()->user_talenta_id;

        $employee = Employee::where('user_id', $userId)
            ->first();

        return view('home', compact(
            'hari',
            'today',
            'awalTahun',
            'bulanIni',
            'totalHariKerja',
            'totalKehadiran',
            'tidakHadir',
            'persenKehadiran',
            'telat',
            'chartKehadiran',
            'chartTimeoff',
            'employee',
            'saldoAwalCuti',
            'cutiTerpakai',
            'cutiHangus',
            'cutiSisa'
        ));
    }
}
