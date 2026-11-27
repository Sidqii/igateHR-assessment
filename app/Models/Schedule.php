<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'shift_date',
        'shift_name',
        'shift_sc_in',
        'shift_sc_out',
    ];
}
