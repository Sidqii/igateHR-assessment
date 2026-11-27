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
        Schema::create('umuts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('employee_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->integer('meal')->nullable();
            $table->integer('transport')->nullable();
            $table->string('employee_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umuts');
    }
};
