<?php

namespace App\Http\Controllers;

use App\Models\Cutilog;
use App\Models\Timeoff;
use App\Models\User;
use Illuminate\Http\Request;

class DataEmployeeController extends Controller
{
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
            ->orderBy('start_date')
            ->get();
    }
}
