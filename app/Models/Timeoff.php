<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeoff extends Model
{
    protected $fillable = [
        'timeoff_id',
        'user_id',
        'employee_id',
        'policy_id',
        'policy_name',
        'policy_code',
        'reason',
        'filename',
        'request_type',
        'start_date',
        'end_date',
        'requested_date',
        'status',
        'days',
    ];
}
