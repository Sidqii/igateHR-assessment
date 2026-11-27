<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umut extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'meal',
        'transport',
        'employee_status',
    ];
}
