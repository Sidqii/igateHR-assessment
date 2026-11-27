<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\TalentaAbsen;
use App\Models\Timeoff;
use App\Models\Umut;
use Carbon\Carbon;

class UmutService
{
    public function generate($tahun, $bulan, $pt)
    {
        $bulanAngka = is_numeric($bulan) ? (int) $bulan : monthToNumber($bulan);

        $startDate = Carbon::create($tahun, $bulanAngka, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $days = range(1, $startDate->daysInMonth());

        $symbolMap = [
            'Clock In' => 'X',
            'Sakit' => 'S',
            'Cuti Tahunan' => 'C'
        ];

        // Employee Filter
        $empQuery = Employee::query();

        if ($pt != 'all') {
            if ($pt == 'rtp') {
                $empQuery->where(function ($q) {
                    $q->where('employment_branch', 'LIKE', '%rtp%')
                        ->orWhere('employment_branch', 'PT Ritel Teknologi Pintar');
                });
            } elseif ($pt == 'smid') {
                $empQuery->where('employment_branch', 'LIKE', '%Steril Medical Industry%');
            } else {
                $empQuery->where('employment_branch', 'LIKE', "%$pt%");
            }
        }

        // Poin 4: Hapus ->toArray() agar berupa Collection / SubQuery
        $employeeId = $empQuery->pluck('user_id');

        // UMUT Employee
        $umutQuery = Umut::select(
            'id',
            'user_id',
            'employee_id',
            'first_name',
            'last_name',
            'meal',
            'transport'
        )->where('employee_status', 'Active');

        if ($pt != 'all') {
            $umutQuery->whereIn('user_id', $employeeId);
        }

        $umuts = $umutQuery->get();

        // Poin 2: Bebani PHP dengan Lookup, Bukan Database dengan LEFT JOIN yang Berat
        $absensQuery = TalentaAbsen::select(
            'tanggal',
            'employee_id_fk',
            'id_employee',
            'time',
            'type'
        )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'Approved');

        if ($pt != 'all') {
            $absensQuery->whereIn('employee_id_fk', $employeeId);
        }

        $absens = $absensQuery->get();

        // Poin 3: Optimasi Pengelompokkan Array (Avoid Repeated Loops)
        $rekapAbsens = [];

        foreach ($absens as $a) {
            $emp = $a->id_employee;
            $day = (int) substr($a->tanggal, 8, 2);

            $rekapAbsens[$emp][$day][$a->type] = $a;
        }

        // Poin 1: Filter Data Secara Kondisional pada Timeoff
        $timeoffQuery = Timeoff::whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->where('status', 'Approved');

        if ($pt != 'all') {
            $timeoffQuery->whereIn('user_id', $employeeId);
        }

        $timeoffs = $timeoffQuery->get();

        $rekapTimeoffs = [];

        foreach ($timeoffs as $t) {
            $start = strtotime($t->start_date);
            $end = strtotime($t->end_date);

            for ($date = $start; $date <= $end; $date += 86400) {
                if (date('m', $date) == $bulanAngka) {
                    $day = (int) date('d', $date);
                    $emp = (string) $t->employee_id;

                    $rekapTimeoffs[$emp][$day] = $t;
                }
            }
        }

        // Poin 1: Filter Data Secara Kondisional pada Schedule
        $scheduleQuery = Schedule::whereBetween('shift_date', [$startDate, $endDate]);

        if ($pt != 'all') {
            $scheduleQuery->whereIn('user_id', $employeeId);
        }

        $scheduleRows = $scheduleQuery->get();

        $schedules = [];

        foreach ($scheduleRows as $s) {
            $schedules[$s->user_id][$s->shift_date] = $s;
        }

        // Special Employee
        $specialEmployees = [
            '5350914',
            '0831205',
            '0160704',
            '8520322',
            '1040207',
            '20150072'
        ];

        // Rekap
        $rekap = [];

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
                    $symbolMap
                );

                $row['data'][$d] = $symbol;

                if ($symbol === 'X') $row['totalX']++;
                if ($symbol === 'T') $row['totalT']++;
                if ($symbol === 'Z') $row['totalZ']++;

                if (in_array($symbol, ['X', 'T', 'Z', 'PC'])) {
                    $row['totalAll']++;
                }
            }

            $row['uang_makan'] = $row['totalAll'] * $row['meal'];
            $row['uang_transport'] = $row['totalAll'] * $row['transport'];
            $row['total_umut'] = $row['uang_makan'] + $row['uang_transport'];
            $row['denda_telat'] = $row['totalZ'] * $row['meal'];
            $row['umut_didapat'] = $row['total_umut'] - $row['denda_telat'];

            $rekap[] = $row;
        }

        return [
            'rekap' => $rekap,
            'days' => $days,
            'umuts' => $umuts,
            'schedules' => $schedules,
            'totalHari' => count($days),
        ];
    }

    private function getSymbol(
        $umut,
        $d,
        $rekapAbsens,
        $rekapTimeoffs,
        $schedules,
        $specialEmployees,
        $tahun,
        $bulanAngka,
        $symbolMap
    ) {
        $empId = (string) $umut->employee_id;
        $date = sprintf('%04d-%02d-%02d', $tahun, $bulanAngka, $d);

        $dayRecords = $rekapAbsens[$empId][$d] ?? [];
        $timeoff = $rekapTimeoffs[$empId][$d] ?? null;

        $schedule = $schedules[$umut->user_id][$date] ?? null;
        $shiftScIn = $schedule->shift_sc_in ?? null;

        $symbol = null;

        /*
        |--------------------------------------------------------------------------
        | ADA ABSEN TANPA TIMEOFF
        |--------------------------------------------------------------------------
        */
        if (!empty($dayRecords) && $timeoff == null) {
            $absenClockIn = $dayRecords['Clock In'] ?? null;
            $absenClockOut = $dayRecords['Clock Out'] ?? null;

            if ($absenClockIn && $shiftScIn) {
                $clockIn = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                $shiftIn = strtotime($absenClockIn->tanggal . ' ' . $shiftScIn);

                $diff = $clockIn - $shiftIn;

                if ($diff > 59 && $diff <= 959) {
                    $symbol = 'T';
                } elseif ($diff > 959 && $diff <= 3659) {
                    $symbol = 'Z';
                } elseif ($diff > 3659) {
                    $symbol = 'PC';
                } else {
                    $symbol = 'X';
                }
            } elseif (!$absenClockIn && $absenClockOut) {
                $symbol = 'Z';
            } else {
                if ($absenClockIn) {
                    $symbol = $symbolMap['Clock In'] ?? null;
                } else {
                    $firstRecord = reset($dayRecords);
                    $firstType = $firstRecord ? $firstRecord->type : null;

                    if ($firstType) {
                        $symbol = $symbolMap[$firstType] ?? strtoupper(substr($firstType, 0, 1));
                    }
                }
            }
        }
        /*
        |--------------------------------------------------------------------------
        | ADA ABSEN + ADA TIMEOFF
        |--------------------------------------------------------------------------
        */ elseif (!empty($dayRecords) && $timeoff != null) {
            $policyName = strtolower($timeoff->policy_name ?? '');
            $requestType = strtolower($timeoff->request_type ?? '');
            $statusTimeoff = strtolower($timeoff->status ?? '');
            $reqDate = $timeoff->requested_date ?? null;
            $startDate = $timeoff->start_date ?? null;

            if (str_contains($policyName, 'izin keluar kantor') && $statusTimeoff == 'approved' && $reqDate < $startDate) {
                $symbol = 'IKK-';
            } elseif (str_contains($policyName, 'izin keluar kantor') && $statusTimeoff == 'approved' && $reqDate == $startDate) {
                $absenClockIn = $dayRecords['Clock In'] ?? null;

                if ($absenClockIn && $shiftScIn) {
                    $clockIn = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                    $shiftIn = strtotime($absenClockIn->tanggal . ' ' . $shiftScIn);

                    $diff = $clockIn - $shiftIn;

                    if ($diff > 59 && $diff <= 959) {
                        $symbol = 'IKK(T)';
                    } elseif ($diff > 959) {
                        $symbol = 'IKK(Z)';
                    } else {
                        $symbol = 'IKK(X)';
                    }
                }
            } elseif (str_contains($policyName, 'izin keluar kantor') && $statusTimeoff == 'approved' && $reqDate > $startDate) {
                $symbol = 'IKK+';
            } elseif (str_contains($policyName, 'dinas luar kota') && (empty($statusTimeoff) || str_contains($statusTimeoff, 'approved'))) {
                $symbol = 'UC';
            } elseif (
                (
                    str_contains($policyName, 'cuti tahunan') ||
                    str_contains($policyName, 'unpaid leave') ||
                    str_contains($policyName, 'sakit') ||
                    str_contains($policyName, 'izin mengambil raport')
                )
                &&
                (
                    str_contains($requestType, 'half day before break') ||
                    str_contains($requestType, 'half day after break')
                )
                &&
                $statusTimeoff == 'approved'
            ) {
                $symbol = 'PC';
            } elseif (
                (
                    str_contains($policyName, 'cuti tahunan') ||
                    str_contains($policyName, 'unpaid leave') ||
                    str_contains($policyName, 'sakit') ||
                    str_contains($policyName, 'izin mengambil raport')
                )
                &&
                str_contains($requestType, 'full day')
                &&
                $statusTimeoff == 'approved'
            ) {
                $absenClockIn = $dayRecords['Clock In'] ?? null;

                if ($absenClockIn && $shiftScIn) {
                    $clockIn = strtotime($absenClockIn->tanggal . ' ' . $absenClockIn->time);
                    $shiftIn = strtotime($absenClockIn->tanggal . ' ' . $shiftScIn);

                    $diff = $clockIn - $shiftIn;

                    if ($diff > 59 && $diff <= 959) {
                        $symbol = 'T';
                    } elseif ($diff > 959 && $diff <= 3659) {
                        $symbol = 'Z';
                    } elseif ($diff > 3659) {
                        $symbol = 'PC';
                    } else {
                        $symbol = 'X';
                    }
                }
            }
        }
        /*
        |--------------------------------------------------------------------------
        | TIDAK ADA ABSEN + ADA TIMEOFF
        |--------------------------------------------------------------------------
        */ elseif (empty($dayRecords) && $timeoff != null) {
            $policyName = strtolower($timeoff->policy_name ?? '');
            $requestType = strtolower($timeoff->request_type ?? '');
            $statusTimeoff = strtolower($timeoff->status ?? '');
            $reqDate = $timeoff->requested_date ?? null;
            $startDate = $timeoff->start_date ?? null;

            if (str_contains($policyName, 'sakit') && str_contains($requestType, 'full day') && $statusTimeoff == 'approved') {
                $symbol = 'S';
            } elseif (str_contains($policyName, 'cuti') && str_contains($requestType, 'full day') && $statusTimeoff == 'approved') {
                $symbol = 'C';
            } elseif (str_contains($policyName, 'izin keluar kantor') && $statusTimeoff == 'approved' && $reqDate < $startDate) {
                $symbol = 'IKK-';
            } elseif (str_contains($policyName, 'izin keluar kantor') && $statusTimeoff == 'approved') {
                $symbol = 'IKK+';
            } elseif (str_contains($policyName, 'dinas luar kota') && (empty($statusTimeoff) || str_contains($statusTimeoff, 'approved'))) {
                $symbol = 'UC';
            }
        }
        /*
        |--------------------------------------------------------------------------
        | SPECIAL EMPLOYEE
        |--------------------------------------------------------------------------
        */ elseif (in_array($empId, $specialEmployees, true)) {
            if ($schedule) {
                $symbol = ($schedule->shift_sc_in !== '00:00:00') ? 'X' : null;
            }
        }

        return $symbol ?: null;
    }
}
