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
        Schema::create('timeoffs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('timeoff_id');
            $table->integer('user_id');
            $table->string('employee_id');
            $table->integer('policy_id');
            $table->string('policy_name');
            $table->string('policy_code');
            $table->text('reason')->nullable();
            $table->text('filename')->nullable();
            $table->string('request_type');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('requested_date');
            $table->string('status');
            $table->integer('days');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeoffs');
    }
};
