<?php

namespace App\Http\Controllers;

use App\Models\Cutilog;
use App\Models\Timeoff;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

class DataEmployeeController extends Controller
{
    private const CUTI_POLICY_CODES = ['CT', 'CTAB', 'CTBB', 'CTO', 'CTOAB', 'CTOBB'];

    private const UNPAID_LEAVE_POLICY_CODES = ['UL', 'ULAB', 'ULBB'];

    private const SAKIT_POLICY_CODES = ['S'];

    public function fetchCutiBalance(): array
    {
        $user = auth()->user();

        $now = now();

        $firstDayYear = $now->copy()->startOfYear()->toDateString();
        $todayDate = $now->toDateString();
        $endOfCurrentMonth = $now->copy()->endOfMonth()->toDateString();

        // Saldo tetap menggunakan Cutilog
        $saldoQuery = Cutilog::query()
            ->where('employee_id', $user->employee_id);

        $saldoAwal = (clone $saldoQuery)
            ->whereDate('tanggal', $firstDayYear)
            ->value('ending_balance') ?? 0;

        $saldoTerbaru = (clone $saldoQuery)
            ->whereDate('tanggal', '<=', $todayDate)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->value('ending_balance') ?? 0;

        // Penggunaan cuti mengikuti DashboardController
        $timeoffs = Timeoff::query()
            ->where('user_id', $user->user_talenta_id)
            ->where('policy_name', 'Cuti Tahunan')
            ->whereBetween('start_date', [
                $firstDayYear,
                $endOfCurrentMonth,
            ])
            ->where('status', 'Approved')
            ->get([
                'start_date',
                'request_type',
                'days',
            ]);

        $cutiTerpakai = $timeoffs
            ->unique(fn(Timeoff $timeoff): string => implode('|', [
                $timeoff->start_date,
                $timeoff->request_type,
                $timeoff->days,
            ]))
            ->sum(function (Timeoff $timeoff) {
                if (
                    in_array($timeoff->request_type, [
                        'Half Day After Break',
                        'Half Day Before Break',
                    ])
                ) {
                    return 0.5;
                }

                return $timeoff->days;
            });

        return [
            'balance' => $saldoAwal,
            'current_balance' => $saldoTerbaru,
            'time_taken' => $cutiTerpakai,
        ];
    }

    public function fetchTimeOff(string $policyCode)
    {
        $user = auth()->user();

        return Timeoff::query()
            ->where('employee_id', $user->employee_id)
            ->where('policy_code', $policyCode)
            ->where('status', 'Approved')
            ->whereYear('start_date', now()->year)
            ->orderByDesc('start_date')
            ->get();
    }

    public function cuti()
    {
        return view('timeoff.index', [
            'pageTitle' => 'Cuti',
            'pageDescription' => 'Pantau saldo dan riwayat penggunaan cuti tahunan Anda.',
            'records' => $this->fetchTimeOffHistory(self::CUTI_POLICY_CODES),
            'balance' => $this->fetchCutiBalance(),
            'showBalance' => true,
        ]);
    }

    public function sakit()
    {
        return view('timeoff.index', [
            'pageTitle' => 'Sakit',
            'pageDescription' => 'Lihat riwayat izin sakit dan durasi ketidakhadiran Anda sepanjang tahun ini.',
            'records' => $this->fetchTimeOffHistory(self::SAKIT_POLICY_CODES),
            'balance' => null,
            'showBalance' => false
        ]);
    }

    public function unpaidLeave()
    {
        return view('timeoff.index', [
            'pageTitle' => 'Unpaid Leave',
            'pageDescription' => 'Lihat riwayat unpaid leave yang tercatat untuk Anda.',
            'records' => $this->fetchTimeOffHistory(self::UNPAID_LEAVE_POLICY_CODES),
            'balance' => null,
            'showBalance' => false,
        ]);
    }

    private function fetchTimeOffHistory(array $policyCodes): Collection
    {
        $timeoffs = collect();

        foreach ($policyCodes as $policyCode) {
            $timeoffs = $timeoffs->concat($this->fetchTimeOff($policyCode));
        }

        return $timeoffs
            ->unique(fn(Timeoff $timeoff): string => implode('|', [
                $timeoff->policy_name,
                $timeoff->start_date,
                $timeoff->end_date,
                $timeoff->days,
                $timeoff->request_type,
                $timeoff->status,
            ]))
            ->sortByDesc('start_date')
            ->values()
            ->map(fn(Timeoff $timeoff): array => [
                'start_date' => $timeoff->start_date,
                'end_date' => $timeoff->end_date,
                'days' => $timeoff->days,
                'policy_name' => $timeoff->policy_name,
                'request_type' => $timeoff->request_type,
                'status' => $timeoff->status,
            ]);
    }
}
