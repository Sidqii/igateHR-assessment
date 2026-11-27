<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EskaAbsen extends Model
{
    protected $fillable = [
        'tgl',
        'slsno',
        'slsname',
        'la',
        'lg',
        'jarak',
        'waktu',
        'time_server',
        'ket',
        'flag_back',
        'branchcode',
        'branchname',
        'entitycode',
        'entityname',
        'regioncode',
        'regionname',
        'team',
        'teamname',
    ];
}
