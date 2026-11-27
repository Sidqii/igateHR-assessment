<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Umut;
use App\Models\Timeoff;
use App\Models\Cutilog;
use App\Models\Employee;
use App\Models\Schedule;
use Carbon\CarbonPeriod;
use Illuminate\View\View;
use App\Models\TalentaAbsen;
use Illuminate\Http\Request;
use function Pest\Laravel\get;
use function Pest\Laravel\session;
use function Symfony\Component\Clock\now;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\RekapUmutExport;
use App\Exports\AbsenExcelExport;
use App\Models\EskaAbsen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class DataController extends Controller
{
    public function showAllEmployee()
    {
        $allEmployees = DB::table('employees')
            ->get();

        return view('karyawan.index', compact('allEmployees'));
    }

    public function getSelectAbsen()
    {
        $user_id = Auth::user()->user_talenta_id;
        $role = Auth::user()->role;
        $job_position = Auth::user()->job_position;

        $employee = Employee::where('user_id', $user_id)->first();

        $cacheKey = "emp_approval_{$user_id}_{$role}_" . md5((string)$job_position);
        $emp_approval = Cache::remember($cacheKey, 1800, function () use ($role, $user_id, $job_position) {
            if (($role == 'superadmin' || $role == 'admin') && $user_id != 3297742) {
                return DB::table('users')
                    ->where('users.employee_status', 'Active')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == "CHIEF HUMAN RESOURCES OFFICER") {
                return DB::table('users')
                    ->leftJoin('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where('users.employee_status', 'Active')
                    ->where(function ($query) {
                        $query->where('employees.employment_organization_name', '=', 'HRD')
                            ->orWhere('employees.employment_organization_name', '=', 'IT');
                    })
                    ->get();
            } elseif ($user_id == 1355749) { // user id Mila SMI bisa untuk lihat ME
                return DB::table('users')
                    ->leftJoin('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where('users.employee_status', 'Active')
                    ->where(function ($query) {
                        $query->where('employees.employment_branch', 'like', '%SMI%')
                            ->where('employees.employment_job_position', 'like', '%MARKETING EXECUTIVE%')
                            ->orwhere('employees.employment_job_position', 'like', '%SPV. MARKETING%')
                            ->orwhere('employees.employment_job_position_id', '=', '465718')
                            ->orwhere('users.approval_line', 1355749);
                    })
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->get();
            } elseif ($job_position == "LOGISTIC MANAGER") {    // user id Novan bisa juga liat packer
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_job_position_id', '=', '465661')
                            ->orwhere('employees.employment_job_position_id', '=', '1105466')
                            ->orwhere('users.approval_line', 2533840);
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == "SALES MARKETING DIRECTOR") {
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_branch', 'LIKE', 'Danpac%')
                            ->where('employees.employment_job_position', 'LIKE', 'SPO%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'REGIONAL SALES MANAGER%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'AREA SALES MANAGER%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'SALES SPV MANAGER%')
                            ->orwhere('users.approval_line', 1355592); // user talenta Pak Eka
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == "NATIONAL SALES MANAGER") {
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_branch', 'LIKE', 'Danpac%')
                            ->where('employees.employment_job_position', 'LIKE', 'SPO%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'AREA SALES MANAGER%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'SALES SPV MANAGER%')
                            ->orwhere('users.approval_line', 4313669); // user talenta Diponegoro
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == str_starts_with($job_position, 'REGIONAL SALES MANAGER')) {
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_branch', 'LIKE', 'Danpac%')
                            ->where('employees.employment_job_position', 'LIKE', 'SPO%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'AREA SALES MANAGER%')
                            ->orwhere('employees.employment_job_position', 'LIKE', 'SALES SPV MANAGER%');
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == "TAX & ACCOUNTING MANAGER") {
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_job_position_id', '=', '465635') // FINANCE
                            ->orwhere('users.approval_line', 1355600); // user id talenta pak cholid
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } elseif ($job_position == "GENERAL MANAGER OPERATION") {
                return DB::table('users')
                    ->join('employees', 'employees.user_id', '=', 'users.user_talenta_id')
                    ->where(function ($query) {
                        $query->where('employees.employment_branch', '=', 'PT Ritel Teknologi Pintar')
                            ->orwhere('employees.employment_branch', 'LIKE', 'PT RTP%')
                            ->orwhere('users.approval_line', 1957211); // user talenta Dimas
                    })
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            } else {
                return DB::table('users')
                    ->where('users.approval_line', $user_id)
                    ->where('users.employee_status', 'Active')
                    ->select('users.user_talenta_id', 'users.email', 'users.employee_id', 'users.first_name', 'users.last_name', 'users.approval_line')
                    ->orderBy('first_name', 'asc')
                    ->get();
            }
        });

        return view('absensi.index', compact('emp_approval', 'employee'));
    }

    public function getSelectEmployee()
    {
        $user_id = Auth::user()->user_talenta_id;
        $role = Auth::user()->role;
        $job_position = Auth::user()->job_position;

        if (($role == 'superadmin' || $role == 'admin')) {
            $users = DB::table('users')
                ->where('users.employee_status', 'Active')
                ->orderBy('first_name', 'asc')
                ->get();
        }

        return view('absensi.evaluasi', compact('users'));
    }

    public function getAbsenPegawai(Request $request)
    {
        Carbon::setlocale('id');
        $userIdTalenta = Auth::user()->user_talenta_id;
        $employee = Employee::where('user_id', $userIdTalenta)->first();

        $karyawan = $request->input('karyawan');
        $idKaryawan = Employee::query()
            ->where('user_id', $karyawan)
            ->select('employees.user_id', 'employees.employment_employee_id', 'employees.personal_first_name', 'employees.personal_last_name', 'employees.employment_branch')
            ->first();

        $periode = $request->input('periode');
        $range = $request->input('range');

        $tglAwal = $request->input('tgl_awal');
        $tglAkhir = $request->input('tgl_akhir');

        $startDate = null;
        $endDate = null;

        $year = Carbon::now()->year;

        if ($periode === 'monthly') {
            $month = monthToNumber($range); // pastikan ini mengembalikan angka bulan (1-12)
            $startDate = Carbon::create($year, $month, 1);
            $endDate = $startDate->copy()->endOfMonth();
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 3, 31);
            } elseif ($range == 'q2') {
                $startDate = Carbon::create($year, 4, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'q3') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 9, 30);
            } elseif ($range == 'q4') {
                $startDate = Carbon::create($year, 10, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'semester2') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'annual') {
            $startDate = Carbon::create($range, 1, 1);
            $endDate = Carbon::create($range, 12, 31);
        } elseif ($periode === 'range_tgl') {
            $startDate = Carbon::parse($tglAwal)->startOfDay();
            $endDate = Carbon::parse($tglAkhir)->endOfDay();
        }

        $timeoffs = DB::table('timeoffs')
            ->where('user_id', $karyawan)
            ->where('status', 'Approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->get();

        $timeoffMap = collect();
        foreach ($timeoffs as $to) {
            $period = CarbonPeriod::create($to->start_date, $to->end_date);
            foreach ($period as $date) {
                $tanggal = $date->toDateString();
                $timeoffMap[$tanggal] = [
                    'policy_name' => $to->policy_name, // Cuti / Sakit
                    'policy_code' => $to->policy_code,
                    'request_type' => $to->request_type
                ];
            }
        }

        // Ambil shift dari tabel schedules
        $schedules = DB::table('schedules')
            ->where('user_id', $karyawan)
            ->whereBetween('shift_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        // Mapping shift berdasarkan tanggal
        $shiftMap = collect();
        foreach ($schedules as $shift) {
            $tanggal = Carbon::parse($shift->shift_date)->toDateString();
            $shiftMap[$tanggal] = [
                'shift_in' => $shift->shift_sc_in,
                'shift_out' => $shift->shift_sc_out,
                'shift_name' => $shift->shift_name
            ];
        }

        $query = TalentaAbsen::query();

        if ($periode === 'monthly') {
            $query
                ->whereMonth('tanggal', monthToNumber($range))
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 3])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [4, 6])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q3') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 9])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q4') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [10, 12])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 6])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'semester2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 12])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'annual') {
            $query
                ->whereYear('tanggal', $range)
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        } elseif ($periode === 'range_tgl') {
            $query
                ->whereBetween('tanggal', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        }

        $attendance = $query
            ->join('employees', 'employees.user_id', '=', 'talenta_absens.employee_id_fk')
            ->select('talenta_absens.*', 'employees.employment_employee_id')
            ->orderBy('tanggal', 'asc')
            ->get();

        $grouped = $attendance->groupBy('tanggal')->map(function ($items) {
            return [
                'clock_in' => $items->firstWhere('type', 'Clock In'),
                'clock_out' => $items->firstWhere('type', 'Clock Out'),
                'location' => $items->firstWhere('type', 'Clock In')->location_gps_name ?? null,
                'schedule_in' => $items->last()->schedule_in,
                'schedule_out' => $items->last()->schedule_out,
            ];
        });

        // Ambil Jam Pulang dari tabel eska_absens
        $absenEska = DB::table('eska_absens')
            ->where('slsno', $idKaryawan->employment_employee_id)
            ->where('ket', 'Pulang')
            ->whereBetween('tgl', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->whereNotNull('flag_back')
            ->get();

        $absenEskaLogMap = collect();
        foreach ($absenEska as $eska) {
            $tanggal = Carbon::parse($eska->tgl)->toDateString();
            $absenEskaLogMap[$tanggal] = [
                'jam_pulang_sales' => $eska->waktu ?? $eska->time_server,
                'flag_back' => $eska->flag_back,
                'lokasi_la' => $eska->la,
                'lokasi_lg' => $eska->lg,
            ];
        }


        $period = CarbonPeriod::create($startDate, $endDate);

        $absensiLengkap = collect();

        foreach ($period as $date) {
            $tgl = $date->toDateString();
            $absen = $grouped[$tgl] ?? null;
            $timeoff = $timeoffMap[$tgl] ?? null;
            $shift = $shiftMap[$tgl] ?? null;
            $absEska = $absenEskaLogMap[$tgl] ?? null;

            $clockInTalenta = $absen['clock_in']->time ?? null;
            $clockOutTalenta = $absen['clock_out']->time ?? null;
            $clockOutEska = $absEska['jam_pulang_sales'] ?? null;

            if ($clockOutTalenta && $clockOutEska) {
                $clockOutFinal = Carbon::parse($clockOutTalenta)->greaterThan(Carbon::parse($clockOutEska)) ? $clockOutTalenta : $clockOutEska;
            } else {
                $clockOutFinal = $clockOutTalenta ?? $clockOutEska;
            }

            $absensiLengkap->push([
                'tanggal' => $tgl,
                'hari' => $date->translatedFormat('l'),
                'clock_in' => $absen['clock_in']->time ?? null,
                // 'clock_out' => $absen['clock_out']->time ?? $absEska['jam_pulang_sales'] ?? null,
                'clock_out' => $clockOutFinal,
                'photo_in' => $absen['clock_in']->photo_url ?? null,
                'photo_out' => $absen['clock_out']->photo_url ?? null,
                'lokasi' => $absen['location'] ?? null,
                'shift_in' => $shift['shift_in'] ?? null,
                'shift_out' => $shift['shift_out'] ?? null,
                'timeoff' => $timeoff['policy_name'] ?? null,
                'req_type' => $timeoff['request_type'] ?? null
            ]);
        }

        // Proses data Pie Chart Kehadiran dan Keterlambatan
        $hariKerja = 0;
        $kehadiran = 0;
        $ontime = 0;
        $telat15 = 0;
        $telatLebih15 = 0;

        foreach ($absensiLengkap as $item) {
            // Hari kerja = punya shift dan bukan cuti
            if ($item['shift_in'] && $item['shift_in'] != '00:00:00') {
                $hariKerja++;

                if ($item['clock_in']) {
                    $kehadiran++;

                    $shiftInTime = Carbon::parse($item['shift_in']);
                    $clockInTime = Carbon::parse($item['clock_in']);

                    $diffSeconds = $shiftInTime->diffInSeconds($clockInTime, false);

                    if ($diffSeconds <= 59) {
                        $ontime++;
                    } elseif ($diffSeconds > 59 && $diffSeconds <= 959) {
                        $telat15++;
                    } else {
                        $telatLebih15++;
                    }
                }
            }
        }

        $chartData = [
            'hariKerja' => $hariKerja,
            'kehadiran' => $kehadiran,
            'ontime' => $ontime,
            'telat15' => $telat15,
            'telatLebih15' => $telatLebih15
        ];

        $nilaiHariKerja = $chartData['hariKerja'];
        $nilaiKehadiran = $chartData['kehadiran'];
        $nilaiOntime = $chartData['ontime'];
        $nilaiTelat15 = $chartData['telat15'];
        $nilaiTelatLebih15 = $chartData['telatLebih15'];

        // Proses Data Column Chart Kehadiran, Keterlambatan & Timeoff
        $bulanRange = match ($periode) {
            'monthly' => [monthToNumber($range)],
            'quarterly' => match (strtolower($range)) {
                'q1' => [1, 2, 3],
                'q2' => [4, 5, 6],
                'q3' => [7, 8, 9],
                'q4' => [10, 11, 12],
                default => [],
            },
            'semester' => strtolower($range) == 'semester1' ? [1, 2, 3, 4, 5, 6] : [7, 8, 9, 10, 11, 12],
            'annual' => range(1, 12),
            'range_tgl' => range(0, CarbonPeriod::create($startDate, '1 month', $endDate)->count() - 1),
        };

        if ($periode == 'annual') {
            $tahun = $range;
        } else {
            $tahun = Carbon::now()->year;
        }

        $totalHariKerjaPerBulan = [];
        $totalKehadiranPerBulan = [];
        $totalOntimePerBulan = [];
        $totalTelat15PerBulan = [];
        $totalTelatLebih15PerBulan = [];
        $labelsBulan = [];

        $cutiPerBulan = [];
        $sakitPerBulan = [];
        $unpaidPerBulan = [];

        // ekspresi timeoff: groupBy start_date agar tanggal kembar hanya dihitung 1x

        $periodBulan = collect(CarbonPeriod::create($startDate, '1 month', $endDate))
            ->map(fn(Carbon $p) => [
                'tahun' => $p->year,
                'bulan' => $p->month,
                'label' => $p->translatedFormat('M Y')
            ])
            ->values();

        foreach ($bulanRange as $bulan) {
            if ($periode === 'range_tgl') {
                $tahunLoop = $periodBulan[$bulan]['tahun'];
                $bulanLoop = $periodBulan[$bulan]['bulan'];
            } else {
                $tahunLoop = $tahun;
                $bulanLoop = $bulan;
            }

            // Carbon bulan penuh
            $monthStartFull = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->startOfMonth();
            $monthEndFull   = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->endOfMonth();

            // Jika RANGE TANGGAL → potong berdasarkan startDate & endDate
            if ($periode === 'range_tgl') {
                $startOfMonth = $monthStartFull->lessThan($startDate)
                    ? $startDate->toDateString()
                    : $monthStartFull->toDateString();

                $endOfMonth = $monthEndFull->greaterThan($endDate)
                    ? $endDate->toDateString()
                    : $monthEndFull->toDateString();
            } else {
                // Selain range → gunakan full month
                $startOfMonth = $monthStartFull->toDateString();
                $endOfMonth   = $monthEndFull->toDateString();
            }

            // $startOfMonth = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->startOfMonth()->toDateString();
            // $endOfMonth = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->endOfMonth()->toDateString();
            $labelsBulan[] = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->translatedFormat('M Y');

            // Total Hari Kerja dari Schedule
            $hariKerja = Schedule::where('user_id', $karyawan)
                ->whereNot('shift_sc_in', '00:00:00')
                ->whereBetween('shift_date', [$startOfMonth, $endOfMonth])
                ->pluck('shift_date')
                ->unique()
                ->count();

            $totalHariKerjaPerBulan[] = $hariKerja;

            // Total Kehadiran dari Absen
            $absen = TalentaAbsen::where('employee_id_fk', $karyawan)
                ->where('type', 'Clock In')
                ->whereNotNull('time')
                ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                ->select('tanggal', DB::raw('MIN(time) as time'))
                ->groupBy('tanggal')
                ->get();

            $totalKehadiran = 0;
            $ontime = 0;
            $telat15 = 0;
            $telatLebih15 = 0;

            foreach ($absen as $a) {
                $shift = Schedule::where('user_id', $karyawan)
                    ->whereDate('shift_date', $a->tanggal)
                    ->first();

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

            // === Hitung Cuti (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $cutiList = Timeoff::where('user_id', $karyawan)
                ->where('policy_name', 'Cuti Tahunan')
                ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                ->where('status', 'Approved')
                ->groupBy('start_date', 'request_type', 'days')
                ->get(['start_date', 'request_type', 'days']);

            $cuti = $cutiList->sum(function ($item) {
                if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                    return 0.5;
                }
                return $item->days;
            });

            // === Hitung Sakit (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $sakitList = Timeoff::where('user_id', $karyawan)
                ->where('policy_name', 'Sakit')
                ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                ->where('status', 'Approved')
                ->groupBy('start_date', 'request_type', 'days')
                ->get(['start_date', 'request_type', 'days']);

            $sakit = $sakitList->sum(function ($item) {
                if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                    return 0.5;
                }
                return $item->days;
            });

            // === Hitung Ijin / Unpaid Leave (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
            $unpaidList = Timeoff::where('user_id', $karyawan)
                ->where('policy_name', 'Unpaid Leave')
                ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                ->where('status', 'Approved')
                ->groupBy('start_date', 'request_type', 'days')
                ->get(['start_date', 'request_type', 'days']);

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

        $chartColumnKehadiran = [
            'bulan' => $labelsBulan,
            'hari_kerja' => $totalHariKerjaPerBulan,
            'kehadiran' => $totalKehadiranPerBulan,
            'ontime' => $totalOntimePerBulan,
            'telatB15' => $totalTelat15PerBulan,
            'telatA15' => $totalTelatLebih15PerBulan
        ];

        $chartColumnTimeoff = [
            'bulan' => $labelsBulan,
            'cuti' => $cutiPerBulan,
            'sakit' => $sakitPerBulan,
            'unpaid' => $unpaidPerBulan
        ];
        // Calculate cuti balance for pie chart & text
        $firstDayYear = Carbon::now()->startOfYear()->format('Y-m-d');
        $todayDate = Carbon::now()->format('Y-m-d');

        $fSaldoCuti = Cutilog::where('user_id', $karyawan);
        $logCutiAwal = (clone $fSaldoCuti)->where('tanggal', $firstDayYear)->first();
        $saldoAwalCuti = $logCutiAwal->ending_balance ?? 0;

        $logCutiTerbaru = (clone $fSaldoCuti)->where('tanggal', '<=', $todayDate)
            ->orderBy('tanggal', 'desc')
            ->first();
        $cutiSisa = $logCutiTerbaru->ending_balance ?? 0;

        $logCutiTerpakai = (clone $fSaldoCuti)->whereBetween('tanggal', [$firstDayYear, $todayDate])
            ->sum('timeoff_taken');
        $cutiTerpakai = abs($logCutiTerpakai);

        return view('absensi.list', compact(
            'attendance',
            'absensiLengkap',
            'karyawan',
            'idKaryawan',
            'periode',
            'range',
            'chartData',
            'chartColumnKehadiran',
            'chartColumnTimeoff',
            'nilaiHariKerja',
            'nilaiKehadiran',
            'nilaiOntime',
            'nilaiTelat15',
            'nilaiTelatLebih15',
            'tglAwal',
            'tglAkhir',
            'employee',
            'saldoAwalCuti',
            'cutiSisa',
            'cutiTerpakai'
        ));
    }

    public function exportAbsen(Request $request)
    {
        set_time_limit(300); // 5 menit
        ini_set('memory_limit', '512M'); // naikkan memori

        Carbon::setlocale('id');    // agar bahasa menjadi indonesia

        $karyawan = $request->input('user_id');
        $id_karyawan = $request->input('id_karyawan');
        $nama_depan = $request->input('first_name');
        $nama_belakang = $request->input('last_name');
        $periode = $request->input('periode');
        $range = $request->input('range');
        $branch = $request->input('branch');
        $tglAwal = $request->input('tgl_awal');
        $tglAkhir = $request->input('tgl_akhir');

        $ev_divisi = $request->input('ev_divisi');  // kondisi utk menu evaluasi per divisi

        $nilaiHariKerja = $request->input('nilai_hari_kerja');
        $nilaiKehadiran = $request->input('nilai_kehadiran');
        $nilaiOntime = $request->input('nilai_ontime');
        $nilaiTelat15 = $request->input('nilai_telat15');
        $nilaiTelatLebih15 = $request->input('nilai_telat_lebih15');

        if ($ev_divisi == null) {
            $hadirPie = $request->chart_hadir_pie;
            $telatPie = $request->chart_telat_pie;
            $cutiPie  = $request->chart_cuti_pie;

            $hadirBar = $request->chart_hadir_bar;
            $telatBar = $request->chart_telat_bar;
            $cutiBar  = $request->chart_cuti_bar;
        } else {
            $hadirPie = $request->chart_hadir_pie[$karyawan] ?? null;
            if (is_array($hadirPie)) {
                $hadirPie = $hadirPie['imgURI'] ?? reset($hadirPie);
            }

            $telatPie = $request->chart_telat_pie[$karyawan] ?? null;
            if (is_array($telatPie)) {
                $telatPie = $telatPie['imgURI'] ?? reset($telatPie);
            }

            $cutiPie  = $request->chart_cuti_pie[$karyawan] ?? null;
            if (is_array($cutiPie)) {
                $cutiPie = $cutiPie['imgURI'] ?? reset($cutiPie);
            }

            $hadirBar = $request->chart_hadir_bar[$karyawan] ?? null;
            if (is_array($hadirBar)) {
                $hadirBar = $hadirBar['imgURI'] ?? reset($hadirBar);
            }

            $telatBar = $request->chart_telat_bar[$karyawan] ?? null;
            if (is_array($telatBar)) {
                $telatBar = $telatBar['imgURI'] ?? reset($telatBar);
            }

            $cutiBar  = $request->chart_cuti_bar[$karyawan] ?? null;
            if (is_array($telatBar)) {
                $cutiBar = $cutiBar['imgURI'] ?? reset($cutiBar);
            }
        }

        $logoPath = public_path('img/danpac-logo-blue.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $startDate = null;
        $endDate = null;

        $year = Carbon::now()->year;

        if ($periode === 'monthly') {
            $month = monthToNumber($range); // pastikan ini mengembalikan angka bulan (1-12)
            $startDate = Carbon::create($year, $month, 1);
            $endDate = $startDate->copy()->endOfMonth();
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 3, 31);
            } elseif ($range == 'q2') {
                $startDate = Carbon::create($year, 4, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'q3') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 9, 30);
            } elseif ($range == 'q4') {
                $startDate = Carbon::create($year, 10, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'semester2') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'annual') {
            $startDate = Carbon::create($range, 1, 1);
            $endDate = Carbon::create($range, 12, 31);
        } elseif ($periode === 'range_tgl') {
            $startDate = Carbon::parse($tglAwal)->startOfDay();
            $endDate = Carbon::parse($tglAkhir)->endOfDay();
        }

        $timeoffs = DB::table('timeoffs')
            ->where('user_id', $karyawan)
            ->where('status', 'Approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->get();

        $timeoffMap = collect();

        foreach ($timeoffs as $to) {
            $period = CarbonPeriod::create($to->start_date, $to->end_date);
            foreach ($period as $date) {
                $tanggal = $date->toDateString();
                $timeoffMap[$tanggal] = [
                    'policy_name' => $to->policy_name, // Cuti / Sakit / IKK
                    'policy_code' => $to->policy_code,
                    'request_type' => $to->request_type
                ];
            }
        }

        // Ambil shift dari tabel schedules
        $schedules = DB::table('schedules')
            ->where('user_id', $karyawan)
            ->whereBetween('shift_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        // Mapping shift berdasarkan tanggal
        $shiftMap = collect();
        foreach ($schedules as $shift) {
            $tanggal = Carbon::parse($shift->shift_date)->toDateString();
            $shiftMap[$tanggal] = [
                'shift_in' => $shift->shift_sc_in,
                'shift_out' => $shift->shift_sc_out,
                'shift_name' => $shift->shift_name
            ];
        }

        $query = TalentaAbsen::query();

        if ($periode === 'monthly') {
            $query
                ->whereMonth('tanggal', monthToNumber($range))
                ->where('employee_id_fk', $karyawan);
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 3])
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [4, 6])
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q3') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 9])
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q4') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [10, 12])
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 6])
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'semester2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 12])
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'annual') {
            $query
                ->whereYear('tanggal', $range)
                ->where('employee_id_fk', $karyawan);
        } elseif ($periode === 'range_tgl') {
            $query
                ->whereBetween('tanggal', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        }

        $attendance = $query
            ->join('employees', 'employees.user_id', '=', 'talenta_absens.employee_id_fk')
            ->select('talenta_absens.*', 'employees.employment_employee_id', 'employees.employment_branch')
            ->orderBy('tanggal', 'asc')
            ->get();

        $grouped = $attendance->groupBy('tanggal')->map(function ($items) {
            return [
                'clock_in' => $items->firstWhere('type', 'Clock In'),
                'clock_out' => $items->firstWhere('type', 'Clock Out'),
                'location' => $items->firstWhere('type', 'Clock In')->location_gps_name ?? null,
                'schedule_in' => $items->last()->schedule_in,
                'schedule_out' => $items->last()->schedule_out,
            ];
        });

        // Ambil Jam Pulang dari tabel esk_absens
        $absenEska = DB::table('eska_absens')
            ->where('slsno', $id_karyawan)
            ->where('ket', 'Pulang')
            ->whereBetween('tgl', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->whereNotNull('flag_back')
            ->get();

        $absenEskaLogMap = collect();
        foreach ($absenEska as $eska) {
            $tanggal = Carbon::parse($eska->tgl)->toDateString();
            $absenEskaLogMap[$tanggal] = [
                'jam_pulang_sales' => $eska->waktu ?? $eska->time_server,
                'flag_back' => $eska->flag_back,
                'lokasi_la' => $eska->la,
                'lokasi_lg' => $eska->lg,
            ];
        }

        $period = CarbonPeriod::create($startDate, $endDate);

        $absensiLengkap = collect();

        foreach ($period as $date) {
            $tgl = $date->toDateString();
            $absen = $grouped[$tgl] ?? null;
            $timeoff = $timeoffMap[$tgl] ?? null;
            $shift = $shiftMap[$tgl] ?? null;
            $absEska = $absenEskaLogMap[$tgl] ?? null;

            $clockInTalenta = $absen['clock_in']->time ?? null;
            $clockOutTalenta = $absen['clock_out']->time ?? null;
            $clockOutEska = $absEska['jam_pulang_sales'] ?? null;

            if ($clockOutTalenta && $clockOutEska) {
                $clockOutFinal = Carbon::parse($clockOutTalenta)->greaterThan(Carbon::parse($clockOutEska)) ? $clockOutTalenta : $clockOutEska;
            } else {
                $clockOutFinal = $clockOutTalenta ?? $clockOutEska;
            }

            $absensiLengkap->push([
                'tanggal' => $tgl,
                'hari' => $date->translatedFormat('l'),
                'clock_in' => $absen['clock_in']->time ?? null,
                // 'clock_out' => $absen['clock_out']->time ?? $absEska['jam_pulang_sales'] ?? null,
                'clock_out' => $clockOutFinal,
                'photo_in' => $absen['clock_in']->photo_url ?? null,
                'photo_out' => $absen['clock_out']->photo_url ?? null,
                'lokasi' => $absen['location'] ?? null,
                'shift_in' => $shift['shift_in'] ?? null,
                'shift_out' => $shift['shift_out'] ?? null,
                'timeoff' => $timeoff['policy_name'] ?? null,
                'req_type' => $timeoff['request_type'] ?? null
            ]);
        }

        // Calculate cuti balance for PDF
        $firstDayYear = Carbon::now()->startOfYear()->format('Y-m-d');
        $todayDate = Carbon::now()->format('Y-m-d');

        $fSaldoCuti = Cutilog::where('user_id', $karyawan);
        $logCutiAwal = (clone $fSaldoCuti)->where('tanggal', $firstDayYear)->first();
        $saldoAwalCuti = $logCutiAwal->ending_balance ?? 0;

        $logCutiTerbaru = (clone $fSaldoCuti)->where('tanggal', '<=', $todayDate)
            ->orderBy('tanggal', 'desc')
            ->first();
        $cutiSisa = $logCutiTerbaru->ending_balance ?? 0;

        $logCutiTerpakai = (clone $fSaldoCuti)->whereBetween('tanggal', [$firstDayYear, $todayDate])
            ->sum('timeoff_taken');
        $cutiTerpakai = abs($logCutiTerpakai);

        $pdf = Pdf::loadView(
            'export.absen-pdf',
            compact(
                'attendance',
                'absensiLengkap',
                'id_karyawan',
                'nama_depan',
                'nama_belakang',
                'branch',
                'periode',
                'range',
                'logoBase64',
                'hadirPie',
                'telatPie',
                'cutiPie',
                'hadirBar',
                'telatBar',
                'cutiBar',
                'nilaiHariKerja',
                'nilaiKehadiran',
                'nilaiOntime',
                'nilaiTelat15',
                'nilaiTelatLebih15',
                'tglAwal',
                'tglAkhir',
                'saldoAwalCuti',
                'cutiSisa',
                'cutiTerpakai'
            ),
            [
                'attendance_grouped' => $grouped,
            ],
        )->setOption(['isRemoteEnabled' => true])
            ->setBasePath(public_path())
            ->setPaper('a4', 'portrait');
        return $pdf->stream('absen-' . $id_karyawan . '-' . $periode . ' -' . Carbon::now()->timestamp . '.pdf');
    }

    public function exportAbsenExcel(Request $request)
    {
        $karyawan = $request->input('user_id');
        $periode = $request->input('periode');
        $range = $request->input('range');

        $idKaryawan = Employee::where('user_id', $karyawan)->first();

        $startDate = null;
        $endDate = null;

        $year = Carbon::now()->year;

        if ($periode === 'monthly') {
            $month = monthToNumber($range); // pastikan ini mengembalikan angka bulan (1-12)
            $startDate = Carbon::create($year, $month, 1);
            $endDate = $startDate->copy()->endOfMonth();
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 3, 31);
            } elseif ($range == 'q2') {
                $startDate = Carbon::create($year, 4, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'q3') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 9, 30);
            } elseif ($range == 'q4') {
                $startDate = Carbon::create($year, 10, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $startDate = Carbon::create($year, 1, 1);
                $endDate = Carbon::create($year, 6, 30);
            } elseif ($range == 'semester2') {
                $startDate = Carbon::create($year, 7, 1);
                $endDate = Carbon::create($year, 12, 31);
            }
        } elseif ($periode === 'annual') {
            $startDate = Carbon::create($range, 1, 1);
            $endDate = Carbon::create($range, 12, 31);
        }

        $timeoffs = DB::table('timeoffs')
            ->where('user_id', $karyawan)
            ->where('status', 'Approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->get();

        $timeoffMap = collect();
        foreach ($timeoffs as $to) {
            $period = CarbonPeriod::create($to->start_date, $to->end_date);
            foreach ($period as $date) {
                $tanggal = $date->toDateString();
                $timeoffMap[$tanggal] = [
                    'policy_name' => $to->policy_name, // Cuti / Sakit
                    'policy_code' => $to->policy_code,
                    'request_type' => $to->request_type
                ];
            }
        }

        // Ambil shift dari tabel schedules
        $schedules = DB::table('schedules')
            ->where('user_id', $karyawan)
            ->whereBetween('shift_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        // Mapping shift berdasarkan tanggal
        $shiftMap = collect();
        foreach ($schedules as $shift) {
            $tanggal = Carbon::parse($shift->shift_date)->toDateString();
            $shiftMap[$tanggal] = [
                'shift_in' => $shift->shift_sc_in,
                'shift_out' => $shift->shift_sc_out,
                'shift_name' => $shift->shift_name
            ];
        }

        $query = TalentaAbsen::query();

        if ($periode === 'monthly') {
            $query
                ->whereMonth('tanggal', monthToNumber($range))
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        } elseif ($periode === 'quarterly') {
            if ($range == 'q1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 3])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [4, 6])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q3') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 9])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'q4') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [10, 12])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'semester') {
            if ($range == 'semester1') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [1, 6])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            } elseif ($range == 'semester2') {
                $query
                    ->whereBetween(DB::raw('MONTH(tanggal)'), [7, 12])
                    ->where('status', 'Approved')
                    ->where('employee_id_fk', $karyawan);
            }
        } elseif ($periode === 'annual') {
            $query
                ->whereYear('tanggal', $range)
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);
        }

        $attendance = $query
            ->join('employees', 'employees.user_id', '=', 'talenta_absens.employee_id_fk')
            ->select('talenta_absens.*', 'employees.employment_employee_id')
            ->orderBy('tanggal', 'asc')
            ->get();

        $grouped = $attendance->groupBy('tanggal')->map(function ($items) {
            return [
                'clock_in' => $items->firstWhere('type', 'Clock In'),
                'clock_out' => $items->firstWhere('type', 'Clock Out'),
                'location' => $items->firstWhere('type', 'Clock In')->location_gps_name ?? null,
                'schedule_in' => $items->last()->schedule_in,
                'schedule_out' => $items->last()->schedule_out,
            ];
        });

        // Ambil Jam Pulang dari tabel esk_absens
        $absenEska = DB::table('eska_absens')
            ->where('slsno', $idKaryawan->employment_employee_id)
            ->where('ket', 'Pulang')
            ->whereBetween('tgl', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->whereNotNull('flag_back')
            ->get();

        $absenEskaLogMap = collect();
        foreach ($absenEska as $eska) {
            $tanggal = Carbon::parse($eska->tgl)->toDateString();
            $absenEskaLogMap[$tanggal] = [
                'jam_pulang_sales' => $eska->waktu ?? $eska->time_server,
                'flag_back' => $eska->flag_back,
                'lokasi_la' => $eska->la,
                'lokasi_lg' => $eska->lg,
            ];
        }

        $period = CarbonPeriod::create($startDate, $endDate);

        $absensiLengkap = collect();

        foreach ($period as $date) {
            $tgl = $date->toDateString();
            $absen = $grouped[$tgl] ?? null;
            $timeoff = $timeoffMap[$tgl] ?? null;
            $shift = $shiftMap[$tgl] ?? null;
            $absEska = $absenEskaLogMap[$tgl] ?? null;

            $clockInTalenta = $absen['clock_in']->time ?? null;
            $clockOutTalenta = $absen['clock_out']->time ?? null;
            $clockOutEska = $absEska['jam_pulang_sales'] ?? null;

            if ($clockOutTalenta && $clockOutEska) {
                $clockOutFinal = Carbon::parse($clockOutTalenta)->greaterThan(Carbon::parse($clockOutEska)) ? $clockOutTalenta : $clockOutEska;
            } else {
                $clockOutFinal = $clockOutTalenta ?? $clockOutEska;
            }

            $absensiLengkap->push([
                'tanggal' => $tgl,
                'hari' => $date->translatedFormat('l'),
                'clock_in' => $absen['clock_in']->time ?? null,
                // 'clock_out' => $absen['clock_out']->time ?? $absEska['jam_pulang_sales'] ?? null,
                'clock_out' => $clockOutFinal,
                'photo_in' => $absen['clock_in']->photo_url ?? null,
                'photo_out' => $absen['clock_out']->photo_url ?? null,
                'lokasi' => $absen['location'] ?? null,
                'shift_in' => $shift['shift_in'] ?? null,
                'shift_out' => $shift['shift_out'] ?? null,
                'timeoff' => $timeoff['policy_name'] ?? null,
                'req_type' => $timeoff['request_type'] ?? null
            ]);
        }

        return Excel::download(
            new AbsenExcelExport($absensiLengkap, $idKaryawan, $karyawan, $periode, $range),
            'absen_' . $idKaryawan->employment_employee_id . '-' . $periode . '-' . Carbon::now()->timestamp . '.xlsx'
        );
    }

    function hitungUmut(Request $request)
    {
        set_time_limit(300); // Izinkan proses berjalan hingga maksimal 5 menit
        ini_set('memory_limit', '512M'); // Berikan kelonggaran RAM hingga 512MB

        Carbon::setLocale('id');

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $pt = $request->input('pt');

        $bulanAngka = monthToNumber($bulan);

        $startDate = Carbon::create($tahun, $bulanAngka, 1);
        $endDate = $startDate->copy()->endOfMonth();

        // $startDate = Carbon::create('2025', '09', '2');
        // $endDate = Carbon::create('2025', '09', '2');

        $daysInMonth = $startDate->daysInMonth();
        $days = range(1, $daysInMonth);
        $totalHari = count($days);

        $symbolMap = [
            'Clock In' => 'X',
            'Sakit' => 'S',
            'Cuti Tahunan' => 'C'
        ];

        $empQuery = Employee::query();

        if ($pt != 'all') {
            if ($pt == 'rtp') {
                $empQuery->where('employment_branch', 'LIKE', '%' . $pt . '%')
                    ->orWhere('employment_branch', 'PT Ritel Teknologi Pintar');
            } elseif ($pt == 'smid') {
                $empQuery->where('employment_branch', 'LIKE', '%Steril Medical Industry%');
            } else {
                $empQuery->where('employment_branch', 'LIKE', '%' . $pt . '%');
            }
        }

        $employeeId = $empQuery->pluck('user_id')->toArray();


        $umuts = DB::table('umuts')->select(
            'umuts.id',
            'umuts.user_id',
            'umuts.employee_id',
            'umuts.first_name',
            'umuts.last_name',
            'umuts.meal',
            'umuts.transport',
            'umuts.employee_status',
        )
            ->where('employee_status', 'Active')
            ->whereIn('user_id', $employeeId)
            ->get();

        // ambil semua absen dan join dalam bulan & tahun tersebut
        $absens = DB::table('talenta_absens')->select(
            'talenta_absens.tanggal',
            'talenta_absens.employee_id_fk',
            'talenta_absens.id_employee',
            'talenta_absens.time',
            'talenta_absens.type',
            'talenta_absens.status',
            'schedules.shift_name',
            'schedules.shift_sc_in',
            'schedules.shift_sc_out'
        )
            ->leftJoin('schedules', function ($join) {
                $join->on('talenta_absens.employee_id_fk', '=', 'schedules.user_id')
                    ->on('talenta_absens.tanggal', '=', 'schedules.shift_date');
            })
            ->whereBetween('talenta_absens.tanggal', [$startDate, $endDate])
            ->where('talenta_absens.status', '=', 'Approved')
            ->whereIn('talenta_absens.employee_id_fk', $employeeId)
            ->get();

        // Grupkan per id_employee -> hari -> collection rows
        $rekapAbsens = $absens->groupBy('id_employee')->map(function ($rows) {
            return $rows->groupBy(function ($row) {
                // Ambil angka tanggal (hari) langsung dari string 'YYYY-MM-DD' tanpa membuat objek Carbon
                return (int) substr($row->tanggal, 8, 2);
            })->map(function ($group) {
                return $group->sortBy('time')->values();
            });
        });

        $timeoffs = DB::table('timeoffs')
            ->where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->where('status', 'Approved')
            ->whereIn('user_id', $employeeId)
            ->get();

        $rekapTimeoffs = collect();
        foreach ($timeoffs as $t) {
            $start = Carbon::parse($t->start_date);
            $end = Carbon::parse($t->end_date);

            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                // hanya hari di bulan yang sedang diproses
                if ($d->month === $startDate->month && $d->year === $startDate->year) {
                    $emp = (string)$t->employee_id; // sesuaikan tipe, pakai string agar konsisten
                    $map = $rekapTimeoffs->get($emp, collect());
                    $map[$d->day] = $t; // simpan model timeoff
                    $rekapTimeoffs->put($emp, collect($map));
                }
            }
        }

        // daftar employee_id BOD → kalau tidak ada absen & tidak ada timeoff → dianggap hadir (X)
        $specialEmployees = ['5350914', '0831205', '0160704', '8520322', '1040207', '20150072'];

        // Ambil semua schedule sesuai bulan
        $schedules = Schedule::whereBetween('shift_date', [$startDate, $endDate])
            ->whereIn('user_id', $employeeId)
            ->get()
            ->groupBy('user_id')
            ->map(function ($items) {
                return $items->keyBy(function ($item) {
                    return $item->shift_date; // sudah Y-m-d
                });
            });

        // Pre-calculate semua string tanggal (misal "2026-07-01") agar tidak membuat objek Carbon berulang di dalam looping
        $dateStrings = [];
        foreach ($days as $d) {
            $dateStrings[$d] = Carbon::create($tahun, $bulanAngka, $d)->toDateString();
        }

        // Proses Hitung
        $rekap = [];

        $totalAkhir = [
            'totalAll' => 0,
            'meal' => 0,
            'transport' => 0,
            'uang_makan' => 0,
            'uang_transport' => 0,
            'total_umut' => 0,
            'denda_telat' => 0,
            'umut_didapat' => 0,
        ];

        foreach ($umuts as $umut) {
            $row = [
                'id' => $umut->id,
                'user_id' => $umut->user_id,
                'nik' => $umut->employee_id,
                'nama' => $umut->first_name . ' ' . $umut->last_name,
                'meal' => $umut->meal,
                'transport' => $umut->transport,
                'data' => [],
                'totalX' => 0,
                'totalT' => 0,
                'totalZ' => 0,
                'totalS' => 0,
                'totalC' => 0,
                'totalPC' => 0,
                'totalUC' => 0,
                'totalIKmin' => 0,
                'totalIK0' => 0,
                'totalIKplus' => 0,
                'totalAll' => 0,
            ];

            foreach ($days as $d) {
                $symbol = $this->getSymbol(
                    $umut,
                    $d,
                    $rekapAbsens,
                    $rekapTimeoffs,
                    $schedules,
                    $specialEmployees,
                    $tahun,
                    $bulanAngka,
                    $symbolMap,
                    $dateStrings
                );

                $row['data'][$d] = $symbol;

                if ($symbol === 'X') $row['totalX']++;
                if ($symbol === 'T') $row['totalT']++;
                if ($symbol === 'Z') $row['totalZ']++;
                if ($symbol === 'S') $row['totalS']++;
                if ($symbol === 'C') $row['totalC']++;
                if ($symbol === 'PC') $row['totalPC']++;
                if ($symbol === 'UC') $row['totalUC']++;
                if ($symbol === 'IKK-') $row['totalX']++;
                if ($symbol === 'IKK(X)') $row['totalX']++;
                if ($symbol === 'IKK(T)') $row['totalT']++;
                if ($symbol === 'IKK(Z)') $row['totalZ']++;
                if ($symbol === 'IKK+') $row['totalZ']++;
                if (in_array($symbol, ['X', 'T', 'Z', 'PC', 'IKK-', 'IKK(X)', 'IKK(T)', 'IKK(Z)', 'IKK+'])) $row['totalAll']++;
            }

            // Perhitungan rupiah
            $row['uang_makan'] = $row['totalAll'] * $row['meal'];
            $row['uang_transport'] = $row['totalAll'] * $row['transport'];
            $row['total_umut'] = $row['uang_makan'] + $row['uang_transport'];
            $row['denda_telat'] = $row['totalZ'] * $row['meal'];
            $row['umut_didapat'] = $row['total_umut'] - $row['denda_telat'];

            // Total Keseluruhan
            $totalAkhir['totalAll'] += $row['totalAll'];
            $totalAkhir['meal'] += $row['meal'];
            $totalAkhir['transport'] += $row['transport'];
            $totalAkhir['uang_makan'] += $row['uang_makan'];
            $totalAkhir['uang_transport'] += $row['uang_transport'];
            $totalAkhir['total_umut'] += $row['total_umut'];
            $totalAkhir['denda_telat'] += $row['denda_telat'];
            $totalAkhir['umut_didapat'] += $row['umut_didapat'];

            $rekap[] = $row;
        }

        // Pastikan semua nilai berbentuk angka bulat (int)
        $rekap = array_map(function ($r) {
            $r['totalAll']    = (int) round($r['totalAll']);
            $r['meal']    = (int) round($r['meal']);
            $r['transport']    = (int) round($r['transport']);
            $r['uang_makan']    = (int) round($r['uang_makan']);
            $r['uang_transport'] = (int) round($r['uang_transport']);
            $r['total_umut']    = (int) round($r['total_umut']);
            $r['denda_telat']   = (int) round($r['denda_telat']);
            $r['umut_didapat']  = (int) round($r['umut_didapat']);
            return $r;
        }, $rekap);

        // Hitung ulang grand totals dari hasil baris (mirip SUM Excel yang menjumlahkan tiap baris)
        $totalAkhir = [
            'totalAll'      => array_sum(array_column($rekap, 'totalAll')),
            'meal'      => array_sum(array_column($rekap, 'meal')),
            'transport'      => array_sum(array_column($rekap, 'transport')),
            'uang_makan'    => array_sum(array_column($rekap, 'uang_makan')),
            'uang_transport' => array_sum(array_column($rekap, 'uang_transport')),
            'total_umut'    => array_sum(array_column($rekap, 'total_umut')),
            'denda_telat'   => array_sum(array_column($rekap, 'denda_telat')),
            'umut_didapat'  => array_sum(array_column($rekap, 'umut_didapat')),
        ];

        $monthNumber = monthToNumber($bulan);

        $headerStyles = [];
        $firstUser = $rekap[1]['user_id'] ?? null;

        foreach ($days as $d) {
            // Gunakan $dateStrings yang sudah di-pre-calculate, lebih ringan dari Carbon::create
            $dateString = $dateStrings[$d];
            $shiftName = null;

            if ($firstUser && isset($schedules[$firstUser])) {
                // Ambil data shift berdasarkan tanggal
                $scheduleHari = $schedules[$firstUser]->get($dateString);
                $shiftName = $scheduleHari->shift_name ?? null;
            }

            if (in_array($shiftName, ['dayoff', 'National Holiday'])) {
                $headerStyles[$d] = 'text-red-500 border-black';
            } else {
                $headerStyles[$d] = 'text-black';
            }
        }

        $colorMap = [
            'Z'  => 'bg-orange-300 text-black',
            'S'  => 'bg-green-400 text-black',
            'C'  => 'bg-blue-400 text-black',
            'PC' => 'bg-blue-400 text-black',
            'UC' => 'bg-blue-400 text-black',
        ];

        foreach ($rekap as $key => &$r) {
            $styles = [];

            foreach ($days as $d) {
                // Gunakan $dateStrings yang sudah di-pre-calculate, lebih ringan dari Carbon::create
                $dateString = $dateStrings[$d];

                // Cek simbol kehadiran
                $symbol = $r['data'][$d] ?? null;
                $style = $colorMap[$symbol] ?? '';

                // Cek Shift Hari Libur
                $shiftName = null;
                if (isset($schedules[$r['user_id']])) {
                    $scheduleHari = $schedules[$r['user_id']]->get($dateString);
                    $shiftName = $scheduleHari->shift_name ?? null;
                }

                if (in_array($shiftName, ['dayoff', 'National Holiday', 'No Working Hours'])) {
                    $style = 'bg-red-500 text-white border-black';
                }

                // Simpan style per tanggal
                $styles[$d] = $style;
            }

            // Masukkan array styles ke dalam data rekap user tersebut
            $r['styles'] = $styles;
        }
        unset($r);

        return view('umut.rekap-umut', compact(
            'tahun',
            'bulan',
            'pt',
            'days',
            'totalHari',
            'umuts',
            'rekap',
            'schedules',
            'totalAkhir',
            'headerStyles'
        ));
    }

    public function exportRekapUmut(Request $request)
    {
        Carbon::setLocale('id');

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $pt = $request->input('pt');

        $bulanAngka = monthToNumber($bulan);

        $startDate = Carbon::create($tahun, $bulanAngka, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $daysInMonth = $startDate->daysInMonth();
        $days = range(1, $daysInMonth);
        $totalHari = count($days);

        $symbolMap = [
            'Clock In' => 'X',
            'Sakit' => 'S',
            'Cuti Tahunan' => 'C'
        ];

        $empQuery = Employee::query();

        if ($pt != 'all') {
            if ($pt == 'rtp') {
                $empQuery->where('employment_branch', 'LIKE', '%' . $pt . '%')
                    ->orWhere('employment_branch', 'PT Ritel Teknologi Pintar');
            } elseif ($pt == 'smid') {
                $empQuery->where('employment_branch', 'LIKE', '%Steril Medical Industry%');
            } else {
                $empQuery->where('employment_branch', 'LIKE', '%' . $pt . '%');
            }
        }

        $employeeId = $empQuery->pluck('user_id')->toArray();

        $umuts = DB::table('umuts')->select(
            'umuts.id',
            'umuts.user_id',
            'umuts.employee_id',
            'umuts.first_name',
            'umuts.last_name',
            'umuts.meal',
            'umuts.transport',
            'umuts.employee_status',
        )
            ->where('employee_status', 'Active')
            ->whereIn('user_id', $employeeId)
            ->get();

        // ambil semua absen dan join dalam bulan & tahun tersebut
        $absens = DB::table('talenta_absens')->select(
            'talenta_absens.tanggal',
            'talenta_absens.employee_id_fk',
            'talenta_absens.id_employee',
            'talenta_absens.time',
            'talenta_absens.type',
            'talenta_absens.status',
            'schedules.shift_name',
            'schedules.shift_sc_in',
            'schedules.shift_sc_out'
        )
            ->leftJoin('schedules', function ($join) {
                $join->on('talenta_absens.employee_id_fk', '=', 'schedules.user_id')
                    ->on('talenta_absens.tanggal', '=', 'schedules.shift_date');
            })
            ->whereBetween('talenta_absens.tanggal', [$startDate, $endDate])
            ->where('talenta_absens.status', '=', 'Approved')
            ->whereIn('talenta_absens.employee_id_fk', $employeeId)
            ->get();

        // Grupkan per id_employee -> hari -> collection rows
        $rekapAbsens = $absens->groupBy('id_employee')->map(function ($rows) {
            return $rows->groupBy(function ($row) {
                // Ambil angka tanggal (hari) langsung dari string 'YYYY-MM-DD' tanpa membuat objek Carbon
                return (int) substr($row->tanggal, 8, 2);
            })->map(function ($group) {
                return $group->sortBy('time')->values();
            });
        });

        $timeoffs = DB::table('timeoffs')
            ->where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->where('status', 'Approved')
            ->whereIn('user_id', $employeeId)
            ->get();

        $rekapTimeoffs = collect();
        foreach ($timeoffs as $t) {
            $start = Carbon::parse($t->start_date);
            $end = Carbon::parse($t->end_date);

            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                // hanya hari di bulan yang sedang diproses
                if ($d->month === $startDate->month && $d->year === $startDate->year) {
                    $emp = (string)$t->employee_id; // sesuaikan tipe, pakai string agar konsisten
                    $map = $rekapTimeoffs->get($emp, collect());
                    $map[$d->day] = $t; // simpan model timeoff
                    $rekapTimeoffs->put($emp, collect($map));
                }
            }
        }

        // daftar employee_id BOD → kalau tidak ada absen & tidak ada timeoff → dianggap hadir (X)
        $specialEmployees = ['5350914', '0831205', '0160704', '8520322', '1040207', '20150072'];

        // Ambil semua schedule sesuai bulan
        $schedules = DB::table('schedules')->whereBetween('shift_date', [$startDate, $endDate])
            ->whereIn('user_id', $employeeId)
            ->get()
            ->groupBy('user_id')
            ->map(function ($items) {
                return $items->keyBy(function ($item) {
                    return $item->shift_date; // sudah Y-m-d
                });
            });

        // Proses Hitung
        $rekap = [];

        $totalAkhir = [
            'totalAll' => 0,
            'meal' => 0,
            'transport' => 0,
            'uang_makan' => 0,
            'uang_transport' => 0,
            'total_umut' => 0,
            'denda_telat' => 0,
            'umut_didapat' => 0,
        ];


        // Pre-calculate semua string tanggal (misal "2026-07-01") agar tidak membuat objek Carbon berulang di dalam looping
        $dateStrings = [];
        foreach ($days as $d) {
            $dateStrings[$d] = Carbon::create($tahun, $bulanAngka, $d)->toDateString();
        }

        foreach ($umuts as $umut) {

            $row = [
                'id' => $umut->id,
                'user_id' => $umut->user_id,
                'nik' => $umut->employee_id,
                'nama' => $umut->first_name . ' ' . $umut->last_name,
                'meal' => $umut->meal,
                'transport' => $umut->transport,
                'data' => [],
                'totalX' => 0,
                'totalT' => 0,
                'totalZ' => 0,
                'totalS' => 0,
                'totalC' => 0,
                'totalPC' => 0,
                'totalUC' => 0,
                'totalIKmin' => 0,
                'totalIK0' => 0,
                'totalIKplus' => 0,
                'totalAll' => 0,
            ];

            foreach ($days as $d) {
                $symbol = $this->getSymbol(
                    $umut,
                    $d,
                    $rekapAbsens,
                    $rekapTimeoffs,
                    $schedules,
                    $specialEmployees,
                    $tahun,
                    $bulanAngka,
                    $symbolMap,
                    $dateStrings
                );

                $row['data'][$d] = $symbol;

                if ($symbol === 'X') $row['totalX']++;
                if ($symbol === 'T') $row['totalT']++;
                if ($symbol === 'Z') $row['totalZ']++;
                if ($symbol === 'S') $row['totalS']++;
                if ($symbol === 'C') $row['totalC']++;
                if ($symbol === 'PC') $row['totalPC']++;
                if ($symbol === 'UC') $row['totalUC']++;
                if ($symbol === 'IKK-') $row['totalX']++;
                if ($symbol === 'IKK(X)') $row['totalX']++;
                if ($symbol === 'IKK(T)') $row['totalT']++;
                if ($symbol === 'IKK(Z)') $row['totalZ']++;
                if ($symbol === 'IKK+') $row['totalZ']++;
                if (in_array($symbol, ['X', 'T', 'Z', 'PC', 'IKK-', 'IKK(X)', 'IKK(T)', 'IKK(Z)', 'IKK+'])) $row['totalAll']++;
            }

            // Perhitungan rupiah
            $row['uang_makan'] = $row['totalAll'] * $row['meal'];
            $row['uang_transport'] = $row['totalAll'] * $row['transport'];
            $row['total_umut'] = $row['uang_makan'] + $row['uang_transport'];
            $row['denda_telat'] = $row['totalZ'] * $row['meal'];
            $row['umut_didapat'] = $row['total_umut'] - $row['denda_telat'];

            // Total Keseluruhan
            $totalAkhir['totalAll'] += $row['totalAll'];
            $totalAkhir['meal'] += $row['meal'];
            $totalAkhir['transport'] += $row['transport'];
            $totalAkhir['uang_makan'] += $row['uang_makan'];
            $totalAkhir['uang_transport'] += $row['uang_transport'];
            $totalAkhir['total_umut'] += $row['total_umut'];
            $totalAkhir['denda_telat'] += $row['denda_telat'];
            $totalAkhir['umut_didapat'] += $row['umut_didapat'];

            $rekap[] = $row;
        }

        // Pastikan semua nilai berbentuk angka bulat (int)
        $rekap = array_map(function ($r) {
            $r['totalAll']    = (int) round($r['totalAll']);
            $r['meal']    = (int) round($r['meal']);
            $r['transport']    = (int) round($r['transport']);
            $r['uang_makan']    = (int) round($r['uang_makan']);
            $r['uang_transport'] = (int) round($r['uang_transport']);
            $r['total_umut']    = (int) round($r['total_umut']);
            $r['denda_telat']   = (int) round($r['denda_telat']);
            $r['umut_didapat']  = (int) round($r['umut_didapat']);
            return $r;
        }, $rekap);

        // Hitung ulang grand totals dari hasil baris (mirip SUM Excel yang menjumlahkan tiap baris)
        $totalAkhir = [
            'totalAll'      => array_sum(array_column($rekap, 'totalAll')),
            'meal'      => array_sum(array_column($rekap, 'meal')),
            'transport'      => array_sum(array_column($rekap, 'transport')),
            'uang_makan'    => array_sum(array_column($rekap, 'uang_makan')),
            'uang_transport' => array_sum(array_column($rekap, 'uang_transport')),
            'total_umut'    => array_sum(array_column($rekap, 'total_umut')),
            'denda_telat'   => array_sum(array_column($rekap, 'denda_telat')),
            'umut_didapat'  => array_sum(array_column($rekap, 'umut_didapat')),
        ];

        return Excel::download(
            new RekapUmutExport($umuts, $days, $tahun, $bulan, $rekap, $schedules, $pt, $totalHari, $totalAkhir),
            "rekap_umut_{$pt}_{$bulan}_{$tahun}.xlsx"
        );
    }

    private function getSymbol($umut, $d, $rekapAbsens, $rekapTimeoffs, $schedules, $specialEmployees, $tahun, $bulanAngka, $symbolMap, $dateStrings = [])
    {
        $empId = (string) $umut->employee_id;

        $empAbsens = $rekapAbsens->get($empId, collect());
        $dayRecords = $empAbsens->get($d, collect());

        $timeoff = $rekapTimeoffs->get($empId)
            ? $rekapTimeoffs->get($empId)->get($d)
            : null;

        $symbol = null;

        if ($dayRecords->isNotEmpty() && $timeoff == null) {    // Ada Absen dan tidak ada pengajuan timeoff
            $absenClockIn = $dayRecords->firstWhere('type', 'Clock In');
            $absenClockOut = $dayRecords->firstWhere('type', 'Clock Out');
            if ($absenClockIn && $absenClockIn->shift_sc_in) {
                $clockInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                $shiftInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->shift_sc_in);

                // Kondisi telat
                $diff = $clockInTime - $shiftInTime;
                if ($diff > 59 && $diff <= 959) {   // Telat 08:31:00 s/d 08:45:59
                    $symbol = 'T';
                } elseif ($diff > 959 && $diff <= 3659) {   // Telat 08:46:00 s/d 09:30:59
                    $symbol = 'Z';
                } elseif ($diff > 3659) {   // telat >09:30
                    $symbol = 'PC';
                } else {
                    $symbol = 'X';
                }
            } elseif (!$absenClockIn && $absenClockOut) {   // Tidak ada absen clock in tapi ada absen clock out
                $symbol = 'Z';
            } else {
                if ($dayRecords->contains('type', 'Clock In')) {
                    $symbol = $symbolMap['Clock In'] ?? null;
                } else {
                    $firstType = $dayRecords->first()->type ?? null;
                    $symbol = $firstType
                        ? $symbolMap[$firstType] ?? strtoupper(substr($firstType, 0, 1))
                        : null;
                }
            }
        } elseif (($dayRecords->isNotEmpty()) && $timeoff != null) {    // Ada absen dan ada pengajuan timeoff
            $policyName = strtolower($timeoff->policy_name) ?? null;
            $requestType = strtolower($timeoff->request_type) ?? null;
            $statusTimeoff = strtolower($timeoff->status) ?? null;
            $reqDate = $timeoff->requested_date ?? null;
            $startDate = $timeoff->start_date ?? null;

            if (str_contains($policyName, 'izin keluar kantor') && str_contains($statusTimeoff, 'approved') && ($reqDate < $startDate)) {
                $symbol = 'IKK-';
            } elseif (str_contains($policyName, 'izin keluar kantor') && str_contains($statusTimeoff, 'approved') && ($reqDate == $startDate)) {
                $absenClockIn = $dayRecords->firstWhere('type', 'Clock In');
                if ($absenClockIn && $absenClockIn->shift_sc_in) {
                    $clockInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                    $shiftInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->shift_sc_in);

                    // Kondisi telat
                    $diff = $clockInTime - $shiftInTime;
                    if ($diff > 59 && $diff <= 959) {
                        $symbol = 'IKK(T)';
                    } elseif ($diff > 959) {
                        $symbol = 'IKK(Z)';
                    } else {
                        $symbol = 'IKK(X)';
                    }
                }
            } elseif (str_contains($policyName, 'izin keluar kantor') && str_contains($statusTimeoff, 'approved') && ($reqDate > $startDate)) {
                $symbol = 'IKK+';
            } elseif (str_contains($policyName, 'dinas luar kota')) {
                $symbol = 'UC';
            } elseif ((str_contains($policyName, 'cuti tahunan') || str_contains($policyName, 'unpaid leave') || str_contains($policyName, 'sakit') || str_contains($policyName, 'izin mengambil raport')) &&
                (str_contains($requestType, 'half day before break') || str_contains($requestType, 'half day after break')) &&
                str_contains($statusTimeoff, 'approved')
            ) {
                $symbol = 'PC';
            } elseif ((str_contains($policyName, 'cuti tahunan') || str_contains($policyName, 'unpaid leave') || str_contains($policyName, 'sakit') || str_contains($policyName, 'izin mengambil raport')) &&
                (str_contains($requestType, 'full day')) && str_contains($statusTimeoff, 'approved')    // kondisi kalau sudah ada timeoff tapi absen masuk
            ) {
                $absenClockIn = $dayRecords->firstWhere('type', 'Clock In');
                $absenClockOut = $dayRecords->firstWhere('type', 'Clock Out');
                if ($absenClockIn && $absenClockIn->shift_sc_in) {
                    $clockInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                    $shiftInTime = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->shift_sc_in);

                    // Kondisi telat
                    $diff = $clockInTime - $shiftInTime;
                    if ($diff > 59 && $diff <= 959) {   // Telat 08:31:00 s/d 08:45:59
                        $symbol = 'T';
                    } elseif ($diff > 959 && $diff <= 3659) {   // Telat 08:46:00 s/d 09:30:59
                        $symbol = 'Z';
                    } elseif ($diff > 3659) {   // telat >09:30
                        $symbol = 'PC';
                    } else {
                        $symbol = 'X';
                    }
                }
            }
        } elseif ($dayRecords->isEmpty() && $timeoff != null) {     // Tidak ada absen dan ada pengajuan timeoff
            $policyName = strtolower($timeoff->policy_name) ?? null;
            $requestType = strtolower($timeoff->request_type) ?? null;
            $statusTimeoff = strtolower($timeoff->status) ?? null;
            $reqDate = $timeoff->requested_date ?? null;
            $startDate = $timeoff->start_date ?? null;

            if (str_contains($policyName, 'sakit') && str_contains($requestType, 'full day') && str_contains($statusTimeoff, 'approved')) {
                $symbol = 'S';
            } elseif ((str_contains($policyName, 'cuti tahunan') || str_contains($policyName, 'unpaid leave') || str_contains($policyName, 'cuti keluarga meninggal') || str_contains($policyName, 'cuti istri melahirkan atau keguguran') || str_contains($policyName, 'cuti ibadah haji') || str_contains($policyName, 'cuti menikah') || str_contains($policyName, 'cuti melahirkan') || str_contains($policyName, 'cuti baptis anak') || str_contains($policyName, 'cuti darurat') || str_contains($policyName, 'cuti menikahkan anak') || str_contains($policyName, 'cuti khitanan anak') || str_contains($policyName, 'cuti day off') || str_contains($policyName, 'cuti pendidikan / pelatihan')) &&
                str_contains($requestType, 'full day') && str_contains($statusTimeoff, 'approved')
            ) {
                $symbol = 'C';
            } elseif (str_contains($policyName, 'izin keluar kantor') && str_contains($statusTimeoff, 'approved') && ($reqDate < $startDate)) {
                $symbol = 'IKK-';
            } elseif (str_contains($policyName, 'izin keluar kantor') && str_contains($statusTimeoff, 'approved') && (($reqDate == $startDate) || ($reqDate > $startDate))) {
                $symbol = 'IKK+';
            } elseif (str_contains($policyName, 'dinas luar kota')) {
                $symbol = 'UC';
            }
        } elseif (in_array($empId, $specialEmployees, true)) {
            // Gunakan $dateStrings yang sudah di-pre-calculate, lebih ringan dari Carbon::create
            $dateStr = $dateStrings[$d] ?? Carbon::create($tahun, $bulanAngka, $d)->toDateString();
            $schedule = $schedules->get($umut->user_id) ? $schedules->get($umut->user_id)->get($dateStr) : null;

            if ($schedule) {
                $symbol = ($schedule->shift_sc_in !== '00:00:00') ? 'X' : null;
            }
        }

        return $symbol ?: null;
    }

    public function updateUmut(Request $request, $id)
    {
        $request->validate([
            'meal' => 'nullable|integer',
            'transport' => 'nullable|integer',
        ]);

        $umut = Umut::findOrFail($id);
        $umut->meal = $request->meal;
        $umut->transport = $request->transport;
        $umut->save();

        return redirect()->route('umut.rekap')->with('success', 'Nominal UMUT berhasil diupdate');
    }

    public function getEmployeePerformance()
    {
        $awalTahun = Carbon::now()->startOfYear()->format('Y-m-d');
        $hariIni = Carbon::today()->format('Y-m-d');

        $employee = Employee::where('employment_status', 'Active')
            ->where('employment_join_date', '<', $awalTahun)
            ->select(
                'user_id',
                'personal_first_name',
                'personal_last_name',
                'employment_branch',
                'employment_employee_id',
                'employment_job_position',
                'employment_organization_name',
                'employment_join_date',
            )
            ->get()
            ->keyBy('user_id');

        // Ambil absensi MIN(time) per tanggal
        $allAttendances = TalentaAbsen::whereBetween('tanggal', [$awalTahun, $hariIni])
            ->where('type', 'Clock In')
            ->whereNotNull('time')
            ->select('employee_id_fk', 'tanggal', DB::raw('MIN(time) as time'))
            ->groupBy('employee_id_fk', 'tanggal')
            ->get()
            ->groupBy('employee_id_fk');

        $allSchedules = Schedule::where('shift_sc_in', '!=', '00:00:00')
            ->whereBetween('shift_date', [$awalTahun, $hariIni])
            ->get()
            ->groupBy('user_id')
            ->map(function ($item) {
                return $item->keyBy('shift_date');
            });

        $allSakit = Timeoff::where('policy_name', 'Sakit')
            ->whereBetween('start_date', [$awalTahun, $hariIni])
            ->where('status', 'Approved')
            ->select(
                'user_id',
                DB::raw("SUM(CASE
                  WHEN request_type IN ('Half Day After Break','Half Day Before Break') THEN 0.5
                  ELSE days
               END) AS total")
            )
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        foreach ($employee as $userId => $emp) {

            $schedules = $allSchedules[$userId] ?? collect();
            $attendances = $allAttendances[$userId] ?? collect();

            $totalMasuk = $attendances->count();
            $totalHariKerja = $schedules->count();

            $emp->totalHariKerja = $totalHariKerja;
            $emp->totalMasuk = $totalMasuk;
            $emp->tidakHadir = $emp->totalHariKerja - $emp->totalMasuk;
            $emp->sakit = $allSakit[$userId] ?? 0;

            // Inisialisasi
            $onTime = 0;
            $telat = 0;
            $selisihList = [];

            foreach ($attendances as $absen) {
                $tanggal = $absen->tanggal;

                if (!isset($schedules[$tanggal])) continue;

                $shiftMasuk = Carbon::parse($schedules[$tanggal]->shift_sc_in);
                $clockIn = Carbon::parse($absen->time);

                $diff = $shiftMasuk->diffInSeconds($clockIn, false);

                // simpan ke list untuk dihitung rata-rata
                $selisihList[] = $diff;

                if ($diff <= 59) {
                    $onTime++;
                } elseif ($diff > 59) {
                    $telat++;
                }
            }

            if (count($selisihList) > 0) {
                $avgSeconds = array_sum($selisihList) / count($selisihList);
                $emp->avg_clockin = round($avgSeconds);

                // konversi ke format jam:menit
                $emp->avg_clockin = gmdate("H:i:s", abs($avgSeconds));
            } else {
                $emp->avg_clockin_seconds = null;
                $emp->avg_clockin = '-';
            }

            $emp->ontime = $onTime;
            $emp->telat = $telat;
        }

        $employee = $employee->sortBy([
            ['tidakHadir', 'asc'],
            ['sakit', 'asc'],
            ['totalMasuk', 'asc']
        ])->values();

        return view('karyawan.list-performance', compact('employee'));
    }

    public function getSelectDivisi()
    {
        $userId = Auth::user()->user_talenta_id;
        $jobPosition = Auth::user()->job_position;
        $employee = Employee::where('user_id', $userId)
            ->first();

        $pt = null;
        $availableDiv = [];

        if (Auth::user()->role === 'user' && $jobPosition !== 'GA MANAGER') {
            $branch = $employee->employment_branch;

            if (str_contains($branch, 'Danpac')) {
                $pt = 'danpac';
            } elseif (str_contains($branch, 'SMI')) {
                $pt = 'smi';
            } elseif (str_contains($branch, 'Steril Medical Industry')) {
                $pt = 'smid';
            } elseif (str_contains($branch, 'Ritel Teknologi Pintar') || str_contains($branch, 'RTP')) {
                $pt = 'rtp';
            }

            if ($jobPosition === "MANAGER LOGISTIK") {
                $availableDiv = [
                    [
                        'id' => '161165',
                        'name' => 'LOGISTIK'
                    ],
                    [
                        'id' => '161174',
                        'name' => 'PACKING'
                    ]
                ];
            } else {
                $availableDiv = [
                    [
                        'id' => $employee->employment_organization_id,
                        'name' => $employee->employment_organization_name
                    ]
                ];
            }
        }

        return view('absensi.evaluasi_divisi', compact('employee', 'pt', 'availableDiv'));
    }

    private function mapPerusahaan(string $pt): array
    {
        return match ($pt) {
            'danpac' => ['Danpac%'],
            'smi'    => ['SMI%'],
            'smid'   => ['PT  Steril Medical Industry'],
            'rtp'    => [
                'PT Ritel Teknologi Pintar%',
                'PT RTP%'
            ],
            default  => []
        };
    }

    public function getDivisi(Request $request)
    {
        $user = Auth::user();
        $isUser = $user->role === 'user';
        $isGA = $user->job_position === 'GENERAL AFFAIRS MANAGER';
        $isAdmin = in_array($user->role, ['admin', 'superadmin']);

        if ($isUser && !$isGA) {
            $employee = Employee::where('user_id', $user->user_talenta_id)->first();

            return collect([
                'employment_organization_id' => $employee->employment_organization_id,
                'employment_organization_name' => $employee->employment_organization_name,
            ]);
        }

        $patterns = $this->mapPerusahaan($request->pt);

        $query =  Employee::where('employment_status', 'Active')
            ->where(function ($q) use ($patterns) {
                foreach ($patterns as $pattern) {
                    $q->orWhere('employment_branch', 'LIKE', $pattern);
                }
            });

        if ($isGA) {
            $query->where('employment_organization_name', 'GA');
        }

        return $query->select(
            'employment_organization_id',
            'employment_organization_name'
        )
            ->distinct()
            ->orderBy('employment_organization_name')
            ->get();
    }

    public function getKaryawan(Request $request)
    {
        $patterns = $this->mapPerusahaan($request->pt);

        $user = Auth::user();
        if ($user->role === 'user' && $user->job_position !== 'GA MANAGER') {
            $employee = Employee::where('user_id', $user->user_talenta_id)->first();

            return Employee::where('employment_status', 'Active')
                ->where(function ($q) use ($patterns) {
                    foreach ($patterns as $pattern) {
                        $q->orWhere('employment_branch', 'LIKE', $pattern);
                    }
                })
                ->where('employment_organization_id', $request->divisi)
                ->select(
                    'user_id',
                    'personal_first_name',
                    'personal_last_name'
                )
                ->orderBy('personal_first_name')
                ->get();
        }

        return Employee::where('employment_status', 'Active')
            ->where(function ($q) use ($patterns) {
                foreach ($patterns as $pattern) {
                    $q->orWhere('employment_branch', 'LIKE', $pattern);
                }
            })
            ->where('employment_organization_id', $request->divisi)
            ->select(
                'user_id',
                'personal_first_name',
                'personal_last_name'
            )
            ->orderBy('personal_first_name')
            ->get();
    }

    public function getHasilDivisi(Request $request)
    {
        Carbon::setlocale('id');
        $userId = Auth::user()->user_talenta_id;
        $employee = Employee::where('user_id', $userId)
            ->first();

        $request->validate([
            'pt' => 'required',
            'divisi' => 'required',
            'karyawan' => 'required|array|min:1',
            'periode' => 'required',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',
        ]);

        $karyawanIds = $request->karyawan;
        $periode = $request->periode;
        $tglAwal = $request->tgl_awal;
        $tglAkhir = $request->tgl_akhir;

        $startDate = null;
        $endDate = null;

        // Ambil data karyawan
        $employees = Employee::whereIn('user_id', $karyawanIds)
            ->select(
                'user_id',
                'employment_employee_id',
                'personal_first_name',
                'personal_last_name',
                'employment_branch'
            )
            ->orderBy('personal_first_name')
            ->get();

        $hasil = [];

        foreach ($employees as $employee) {
            $karyawan = $employee->user_id;
            $startDate = Carbon::parse($tglAwal)->startOfDay();
            $endDate = Carbon::parse($tglAkhir)->endOfDay();

            $timeoffs = DB::table('timeoffs')
                ->where('user_id', $karyawan)
                ->where('status', 'Approved')
                ->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q2) use ($startDate, $endDate) {
                            $q2->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->get();

            $timeoffMap = collect();
            foreach ($timeoffs as $to) {
                $period = CarbonPeriod::create($to->start_date, $to->end_date);
                foreach ($period as $date) {
                    $tanggal = $date->toDateString();
                    $timeoffMap[$tanggal] = [
                        'policy_name' => $to->policy_name, // Cuti / Sakit
                        'policy_code' => $to->policy_code,
                        'request_type' => $to->request_type
                    ];
                }
            }

            // Ambil shift dari tabel schedules
            $schedules = DB::table('schedules')
                ->where('user_id', $karyawan)
                ->whereBetween('shift_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->get();

            // Mapping shift berdasarkan tanggal
            $shiftMap = collect();
            foreach ($schedules as $shift) {
                $tanggal = Carbon::parse($shift->shift_date)->toDateString();
                $shiftMap[$tanggal] = [
                    'shift_in' => $shift->shift_sc_in,
                    'shift_out' => $shift->shift_sc_out,
                    'shift_name' => $shift->shift_name
                ];
            }

            $query = TalentaAbsen::query()
                ->whereBetween('tanggal', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->where('status', 'Approved')
                ->where('employee_id_fk', $karyawan);

            $attendance = $query
                ->join('employees', 'employees.user_id', '=', 'talenta_absens.employee_id_fk')
                ->select('talenta_absens.*', 'employees.employment_employee_id')
                ->orderBy('tanggal', 'asc')
                ->get();

            $grouped = $attendance->groupBy('tanggal')->map(function ($items) {
                return [
                    'clock_in' => $items->firstWhere('type', 'Clock In'),
                    'clock_out' => $items->firstWhere('type', 'Clock Out'),
                    'location' => $items->firstWhere('type', 'Clock In')->location_gps_name ?? null,
                    'schedule_in' => $items->last()->schedule_in,
                    'schedule_out' => $items->last()->schedule_out,
                ];
            });

            // Ambil Jam Pulang dari tabel eska_absens
            $absenEska = DB::table('eska_absens')
                ->where('slsno', $employee->employment_employee_id)
                ->where('ket', 'Pulang')
                ->whereBetween('tgl', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->whereNotNull('flag_back')
                ->get();

            $absenEskaLogMap = collect();
            foreach ($absenEska as $eska) {
                $tanggal = Carbon::parse($eska->tgl)->toDateString();
                $absenEskaLogMap[$tanggal] = [
                    'jam_pulang_sales' => $eska->waktu ?? $eska->time_server,
                    'flag_back' => $eska->flag_back,
                    'lokasi_la' => $eska->la,
                    'lokasi_lg' => $eska->lg,
                ];
            }

            $period = CarbonPeriod::create($startDate, $endDate);

            $absensiLengkap = collect();

            foreach ($period as $date) {
                $tgl = $date->toDateString();
                $absen = $grouped[$tgl] ?? null;
                $timeoff = $timeoffMap[$tgl] ?? null;
                $shift = $shiftMap[$tgl] ?? null;
                $absEska = $absenEskaLogMap[$tgl] ?? null;

                $clockInTalenta = $absen['clock_in']->time ?? null;
                $clockOutTalenta = $absen['clock_out']->time ?? null;
                $clockOutEska = $absEska['jam_pulang_sales'] ?? null;

                if ($clockOutTalenta && $clockOutEska) {
                    $clockOutFinal = Carbon::parse($clockOutTalenta)->greaterThan(Carbon::parse($clockOutEska)) ? $clockOutTalenta : $clockOutEska;
                } else {
                    $clockOutFinal = $clockOutTalenta ?? $clockOutEska;
                }

                $absensiLengkap->push([
                    'tanggal' => $tgl,
                    'hari' => $date->translatedFormat('l'),
                    'clock_in' => $absen['clock_in']->time ?? null,
                    // 'clock_out' => $absen['clock_out']->time ?? $absEska['jam_pulang_sales'] ?? null,
                    'clock_out' => $clockOutFinal,
                    'photo_in' => $absen['clock_in']->photo_url ?? null,
                    'photo_out' => $absen['clock_out']->photo_url ?? null,
                    'lokasi' => $absen['location'] ?? null,
                    'shift_in' => $shift['shift_in'] ?? null,
                    'shift_out' => $shift['shift_out'] ?? null,
                    'timeoff' => $timeoff['policy_name'] ?? null,
                    'req_type' => $timeoff['request_type'] ?? null
                ]);
            }

            // Proses data Pie Chart Kehadiran dan Keterlambatan
            $hariKerja = 0;
            $kehadiran = 0;
            $ontime = 0;
            $telat15 = 0;
            $telatLebih15 = 0;

            foreach ($absensiLengkap as $item) {
                // Hari kerja = punya shift dan bukan cuti
                if ($item['shift_in'] && $item['shift_in'] != '00:00:00') {
                    $hariKerja++;

                    if ($item['clock_in']) {
                        $kehadiran++;

                        $shiftInTime = Carbon::parse($item['shift_in']);
                        $clockInTime = Carbon::parse($item['clock_in']);

                        $diffSeconds = $shiftInTime->diffInSeconds($clockInTime, false);

                        if ($diffSeconds <= 59) {
                            $ontime++;
                        } elseif ($diffSeconds > 59 && $diffSeconds <= 959) {
                            $telat15++;
                        } else {
                            $telatLebih15++;
                        }
                    }
                }
            }

            $chartData = [
                'hariKerja' => $hariKerja,
                'kehadiran' => $kehadiran,
                'ontime' => $ontime,
                'telat15' => $telat15,
                'telatLebih15' => $telatLebih15
            ];

            $nilaiHariKerja = $chartData['hariKerja'];
            $nilaiKehadiran = $chartData['kehadiran'];
            $nilaiOntime = $chartData['ontime'];
            $nilaiTelat15 = $chartData['telat15'];
            $nilaiTelatLebih15 = $chartData['telatLebih15'];

            $bulanRange = range(0, CarbonPeriod::create($startDate, '1 month', $endDate)->count() - 1);

            $tahun = Carbon::now()->year;

            $totalHariKerjaPerBulan = [];
            $totalKehadiranPerBulan = [];
            $totalOntimePerBulan = [];
            $totalTelat15PerBulan = [];
            $totalTelatLebih15PerBulan = [];
            $labelsBulan = [];

            $cutiPerBulan = [];
            $sakitPerBulan = [];
            $unpaidPerBulan = [];

            // ekspresi timeoff: groupBy start_date agar tanggal kembar hanya dihitung 1x

            $periodBulan = collect(CarbonPeriod::create($startDate, '1 month', $endDate))
                ->map(fn(Carbon $p) => [
                    'tahun' => $p->year,
                    'bulan' => $p->month,
                    'label' => $p->translatedFormat('M Y')
                ])
                ->values();

            foreach ($bulanRange as $bulan) {
                $tahunLoop = $periodBulan[$bulan]['tahun'];
                $bulanLoop = $periodBulan[$bulan]['bulan'];

                // Carbon bulan penuh
                $monthStartFull = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->startOfMonth();
                $monthEndFull   = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->endOfMonth();

                $startOfMonth = $monthStartFull->lessThan($startDate)
                    ? $startDate->toDateString()
                    : $monthStartFull->toDateString();

                $endOfMonth = $monthEndFull->greaterThan($endDate)
                    ? $endDate->toDateString()
                    : $monthEndFull->toDateString();

                $labelsBulan[] = Carbon::createFromDate($tahunLoop, $bulanLoop, 1)->translatedFormat('M Y');

                // Total Hari Kerja dari Schedule
                $hariKerja = Schedule::where('user_id', $karyawan)
                    ->whereNot('shift_sc_in', '00:00:00')
                    ->whereBetween('shift_date', [$startOfMonth, $endOfMonth])
                    ->pluck('shift_date')
                    ->unique()
                    ->count();

                $totalHariKerjaPerBulan[] = $hariKerja;

                // Total Kehadiran dari Absen
                $absen = TalentaAbsen::where('employee_id_fk', $karyawan)
                    ->where('type', 'Clock In')
                    ->whereNotNull('time')
                    ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                    ->select('tanggal', DB::raw('MIN(time) as time'))
                    ->groupBy('tanggal')
                    ->get();

                $totalKehadiran = 0;
                $ontime = 0;
                $telat15 = 0;
                $telatLebih15 = 0;

                foreach ($absen as $a) {
                    $shift = Schedule::where('user_id', $karyawan)
                        ->whereDate('shift_date', $a->tanggal)
                        ->first();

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

                // === Hitung Cuti (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
                $cutiList = Timeoff::where('user_id', $karyawan)
                    ->where('policy_name', 'Cuti Tahunan')
                    ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                    ->where('status', 'Approved')
                    ->groupBy('start_date', 'request_type', 'days')
                    ->get(['start_date', 'request_type', 'days']);

                $cuti = $cutiList->sum(function ($item) {
                    if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                        return 0.5;
                    }
                    return $item->days;
                });

                // === Hitung Sakit (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
                $sakitList = Timeoff::where('user_id', $karyawan)
                    ->where('policy_name', 'Sakit')
                    ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                    ->where('status', 'Approved')
                    ->groupBy('start_date', 'request_type', 'days')
                    ->get(['start_date', 'request_type', 'days']);

                $sakit = $sakitList->sum(function ($item) {
                    if (in_array($item->request_type, ['Half Day After Break', 'Half Day Before Break'])) {
                        return 0.5;
                    }
                    return $item->days;
                });

                // === Hitung Ijin / Unpaid Leave (groupBy start_date agar tanggal kembar hanya dihitung 1x) ===
                $unpaidList = Timeoff::where('user_id', $karyawan)
                    ->where('policy_name', 'Unpaid Leave')
                    ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                    ->where('status', 'Approved')
                    ->groupBy('start_date', 'request_type', 'days')
                    ->get(['start_date', 'request_type', 'days']);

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

            $chartColumnKehadiran = [
                'bulan' => $labelsBulan,
                'hari_kerja' => $totalHariKerjaPerBulan,
                'kehadiran' => $totalKehadiranPerBulan,
                'ontime' => $totalOntimePerBulan,
                'telatB15' => $totalTelat15PerBulan,
                'telatA15' => $totalTelatLebih15PerBulan
            ];

            $chartColumnTimeoff = [
                'bulan' => $labelsBulan,
                'cuti' => $cutiPerBulan,
                'sakit' => $sakitPerBulan,
                'unpaid' => $unpaidPerBulan
            ];
            // Calculate cuti balance for pie chart & text
            $firstDayYear = Carbon::now()->startOfYear()->format('Y-m-d');
            $todayDate = Carbon::now()->format('Y-m-d');

            $fSaldoCuti = Cutilog::where('user_id', $karyawan);
            $logCutiAwal = (clone $fSaldoCuti)->where('tanggal', $firstDayYear)->first();
            $saldoAwalCuti = $logCutiAwal->ending_balance ?? 0;

            $logCutiTerbaru = (clone $fSaldoCuti)->where('tanggal', '<=', $todayDate)
                ->orderBy('tanggal', 'desc')
                ->first();
            $cutiSisa = $logCutiTerbaru->ending_balance ?? 0;

            $logCutiTerpakai = (clone $fSaldoCuti)->whereBetween('tanggal', [$firstDayYear, $todayDate])
                ->sum('timeoff_taken');
            $cutiTerpakai = abs($logCutiTerpakai);

            $hasil[$karyawan] = [
                'absensi' => $absensiLengkap,
                'chartData' => $chartData,
                'chartColumnKehadiran' => $chartColumnKehadiran,
                'chartColumnTimeoff' => $chartColumnTimeoff,
                'saldoAwalCuti' => $saldoAwalCuti,
                'cutiSisa' => $cutiSisa,
                'cutiTerpakai' => $cutiTerpakai,
                'nilai' => [
                    'hariKerja' => $hariKerja,
                    'kehadiran' => $kehadiran,
                    'ontime' => $nilaiOntime,
                    'telat15' => $nilaiTelat15,
                    'telatLebih15' => $nilaiTelatLebih15
                ]
            ];
        }

        return view('absensi.hasil', compact(
            'employees',
            'tglAwal',
            'tglAkhir',
            'periode',
            'hasil',
            'employee'
        ));
    }

    public function getHasilAbsenKaryawan(Request $request)
    {
        $request->validate([
            'pt' => 'required',
            'tgl_awal' => 'date|required',
            'tgl_akhir' => 'date|required',
        ]);

        $pt = $request->pt;
        $tglAwal = Carbon::parse($request->tgl_awal)->format('Y-m-d');
        $tglAkhir = Carbon::parse($request->tgl_akhir)->format('Y-m-d');
        $period = CarbonPeriod::create($tglAwal, $tglAkhir);

        $patterns = $this->mapPerusahaan($request->pt);

        // Tampilkan employee
        $employees = Employee::where('employment_status', 'Active')
            ->where(function ($q) use ($patterns) {
                foreach ($patterns as $pattern) {
                    $q->orWhere('employment_branch', 'LIKE', $pattern);
                }
            })
            ->select(
                'id',
                'user_id',
                'personal_first_name',
                'personal_last_name',
                'employment_employee_id',
                'employment_organization_name',
                'employment_job_position',
                'employment_employment_status',
                'employment_branch',
                'employment_job_level',
                'employment_join_date'

            )
            ->get();

        // Ambil data absen
        $rawAbsens = TalentaAbsen::whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->whereIn('employee_id_fk', $employees->pluck('user_id'))
            ->get()
            ->groupBy(function ($item) {
                // Grouping key: ID_User + Tanggal
                return $item->employee_id_fk . '-' . $item->tanggal;
            });

        // Ambil data absen pulang Eska
        $rawAbsenEska = EskaAbsen::whereBetween('tgl', [$tglAwal, $tglAkhir])
            ->whereIn('slsno', $employees->pluck('employment_employee_id'))
            ->where('ket', 'Pulang')
            ->get()
            ->keyBy(function ($item) {
                return $item->slsno . '-' . $item->tgl;
            });

        // Ambil data schedule
        $rawSchedule = Schedule::whereBetween('shift_date', [$tglAwal, $tglAkhir])
            ->whereIn('user_id', $employees->pluck('user_id'))
            ->get()
            ->keyBy(function ($item) {
                // Buat key unik dari id_user + tanggal_shift
                return $item->user_id . '-' . $item->shift_date;
            });

        // Ambil data Timeoff
        $rawTimeoff = Timeoff::where('start_date', '>=', $tglAwal)
            ->where('end_date', '<=', $tglAkhir)
            ->whereIn('user_id', $employees->pluck('user_id'))
            ->get()
            ->keyBy(function ($item) {
                return $item->user_id . '-' . $item->start_date;
            });

        $finalData = collect();

        // Daftar shift libur
        $offShifts = ['dayoff', 'National Holiday', 'No Working Hours'];
        $jobWithOvertime = ['OB', 'DRIVER', 'KURIR', 'OFFICE BOY', 'OPERATOR VM', 'LOGISTIC & WAREHOUSE VM JAKARTA', 'LOGISTIC & WAREHOUSE ONLINE JAKARTA', 'COURIER JAKARTA', 'COURIER BANDUNG'];

        foreach ($employees as $emp) {
            foreach ($period as $date) {
                $currentDate = $date->format('Y-m-d');
                $key = $emp->user_id . '-' . $currentDate;

                $keyEska = $emp->employment_employee_id . '-' . $currentDate;

                $logs = $rawAbsens->get($key);

                $clockIn = null;
                $clockOut = null;

                if ($logs) {
                    // Logic cari jam masuk & pulang
                    $inLog = $logs->where('type', 'Clock In')->sortBy('time')->first();
                    $outLog = $logs->where('type', 'Clock Out')->sortByDesc('time')->first();

                    $clockIn = $inLog ? Carbon::parse($inLog->time)->format('H:i') : null;
                    $clockOut = $outLog ? Carbon::parse($outLog->time)->format('H:i') : null;
                }

                $eskaLog = $rawAbsenEska->get($keyEska);

                if ($eskaLog) {
                    $clockOut = Carbon::parse($eskaLog->waktu)->format('H:i');
                }

                // Logic schedule
                $schedule = $rawSchedule->get($key);

                $shiftName = null;
                $shiftIn = null;
                $shiftOut = null;
                $otCheckIn = null;
                $otCheckOut = null;
                $otBefore = null;
                $otAfter = null;

                if ($schedule) {
                    $shiftName = $schedule->shift_name;
                    $shiftIn = Carbon::parse($schedule->shift_sc_in)->format('H:i');
                    $shiftOut = Carbon::parse($schedule->shift_sc_out)->format('H:i');
                    $rawOtAfter = Carbon::parse($shiftOut)->diffInMinutes($clockOut);

                    if (!in_array($shiftName, $offShifts) && $clockIn != null && in_array($emp->employment_job_position, $jobWithOvertime) && $rawOtAfter >= 60) {
                        $otAfter = $rawOtAfter;
                    }
                }

                // Jika offday tapi masuk
                if (in_array($shiftName, $offShifts) && $clockIn != null) {
                    $shiftIn = $clockIn;
                    $shiftOut = $clockOut;
                    $otCheckIn = $clockIn;
                    $otCheckOut = $clockOut;
                    $otBefore = Carbon::parse($otCheckIn)->diffInMinutes(Carbon::parse($otCheckOut));
                }

                // Logic Timeoff
                $timeoff = $rawTimeoff->get($key);
                $policyCode = null;
                $requestType = null;
                $reqTypeSymbol = null;


                if ($timeoff) {
                    $rawCode = $timeoff->policy_code;
                    if (in_array($rawCode, ['CTAB', 'CTBB'])) $policyCode = 'CT';
                    elseif (in_array($rawCode, ['ULAB', 'ULBB'])) $policyCode = 'UL';
                    elseif (in_array($rawCode, ['IMRAB', 'IMRBB'])) $policyCode = 'IMR';
                    elseif (in_array($rawCode, ['SAB', 'SBB'])) $policyCode = 'S';
                    else $policyCode = $rawCode;

                    $requestType = $timeoff->request_type;
                    if ($requestType == 'Half Day Before Break') {
                        $reqTypeSymbol = '1';
                    } elseif ($requestType == 'Half Day After Break') {
                        $reqTypeSymbol = '2';
                    } else {
                        $reqTypeSymbol = null;
                    }
                }

                $attendCode = null;
                $isWorkDay = !in_array($shiftName, $offShifts);
                $isOffDay = in_array($shiftName, $offShifts);

                if (($isWorkDay || $isOffDay) && $clockIn != null && $policyCode == null) {
                    // Shift tidak libur/off, ada clockin dan tidak ada timeoff
                    $attendCode = 'H';
                } elseif ($policyCode != null) {
                    $attendCode = $policyCode;
                } else {
                    $attendCode = null;
                }

                // Push ke collection hasil akhir
                $finalData->push((object)[
                    'id_employee' => $emp->id,
                    'employment_employee_id' => $emp->employment_employee_id,
                    'full_name' => $emp->personal_first_name . ' ' . $emp->personal_last_name,
                    'tanggal' => $currentDate,
                    'clock_in' => $clockIn,
                    'clock_out' => $clockOut,
                    'branch' => $emp->employment_branch,
                    'organization' => $emp->employment_organization_name,
                    'job_position' => $emp->employment_job_position,
                    'job_level' => $emp->employment_job_level,
                    'employee_status' => $emp->employment_employment_status,
                    'join_date' => $emp->employment_join_date,
                    'shift_name' => $shiftName,
                    'schedule_in' => $shiftIn,
                    'schedule_out' => $shiftOut,
                    'policy_code' => $policyCode,
                    'request_type' => $reqTypeSymbol,
                    'attendance_code' => $attendCode,
                    'ot_check_in' => $otCheckIn,
                    'ot_check_out' => $otCheckOut,
                    'ot_before' => $otBefore,
                    'ot_after' => $otAfter,

                ]);
            }
        }

        // SORTING FINAL
        $absens = $finalData->sortBy([
            ['id_employee', 'asc'],
            ['full_name', 'asc'],
            ['tanggal', 'asc'],
        ])->values();

        return view('absensi.absen_karyawan_rekap', compact('absens'));
    }
}
