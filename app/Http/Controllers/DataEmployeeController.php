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

    public function fetchCutiBalance()
    {
        $user = auth()->user();

        return Cutilog::query()
            ->where('employee_id', $user->employee_id)
            ->orderByDesc('tanggal')
            ->first();
    }

    public function fetchTimeOff(string $policyCode)
    {
        $user = auth()->user();

        return Timeoff::query()
            ->where('employee_id', $user->employee_id)
            ->where('policy_code', $policyCode)
            ->where('status', 'Approved')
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
            ->groupBy(fn (Timeoff $timeoff): string => $timeoff->getAttribute('timeoff_id') . ':' . $timeoff->getAttribute('policy_code'))
            ->map(function (Collection $requestRows): array {
                $firstRow = $requestRows->first();

                return [
                    'policy_name' => $firstRow->policy_name,
                    'start_date' => $requestRows->min('start_date'),
                    'end_date' => $requestRows->max('end_date'),
                    'days' => $requestRows->sum('days'),
                    'request_type' => $firstRow->request_type,
                    'status' => $firstRow->status,
                ];
            })
            ->sortByDesc('start_date')
            ->values();
    }
}
