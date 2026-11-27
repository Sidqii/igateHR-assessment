<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TalentaAbsen extends Model
{
    protected $fillable = [
        'activity_id',
        'branch',
        'tanggal',
        'description',
        'device_id',
        'device_name',
        'face_accuracy',
        'employee_id_fk',
        'full_name',
        'job',
        'id_employee',
        'location_coordinate',
        'location_gps_name',
        'location_name',
        'location_setting_name',
        'time',
        'type',
        'mask',
        'mobile_flag',
        'organisation_user_id',
        'schedule_date',
        'status',
        'temperature',
        'photo_id',
        'photo_is_image',
        'photo_name_file',
        'photo_url',

    ];
}
