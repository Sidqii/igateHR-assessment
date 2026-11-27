<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('talenta_absens', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('activity_id')->unique();
            $table->text('branch')->nullable();
            $table->date('tanggal');
            $table->text('description')->nullable();
            $table->string('device_id')->nullable();
            $table->string('device_name')->nullable();
            $table->string('face_accuracy')->nullable();
            $table->integer('employee_id_fk');
            $table->string('full_name');
            $table->string('job');
            $table->string('id_employee');
            $table->string('location_coordinate')->nullable();
            $table->string('location_gps_name')->nullable();
            $table->string('location_name')->nullable();
            $table->string('location_setting_name')->nullable();
            $table->string('time');
            $table->string('type');
            $table->boolean('mask')->nullable();
            $table->string('mobile_flag')->nullable();
            $table->integer('organisation_user_id')->nullable();
            $table->string('schedule_date');
            $table->string('status');
            $table->float('temperature')->nullable();
            $table->integer('photo_id')->nullable();
            $table->boolean('photo_is_image');
            $table->string('photo_name_file')->nullable();
            $table->string('photo_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talenta_absens');
    }
};
