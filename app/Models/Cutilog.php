<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cutilog extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'job_position',
        'branch',
        'policy_id',
        'policy_name',
        'tanggal',
        'ending_balance',
        'timeoff_taken',
        'expired'
    ];
}
