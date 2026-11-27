<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Try to add unique indexes to prevent duplicates.
        // If duplicates exist, this might fail, so we catch and ignore if needed in a live environment,
        // but typically migrations should fail loudly if data integrity is compromised.
        // For safety on existing data, you may need to clean duplicates manually before migrating.
        
        Schema::table('employees', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('user_talenta_id');
        });

        Schema::table('umuts', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('timeoffs', function (Blueprint $table) {
            $table->unique(['timeoff_id', 'start_date', 'policy_code']);
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->unique(['user_id', 'shift_date']);
        });

        Schema::table('cutilogs', function (Blueprint $table) {
            $table->unique(['user_id', 'policy_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['user_talenta_id']);
        });

        Schema::table('umuts', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });

        Schema::table('timeoffs', function (Blueprint $table) {
            $table->dropUnique(['timeoff_id', 'start_date', 'policy_code']);
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'shift_date']);
        });

        Schema::table('cutilogs', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'policy_id', 'tanggal']);
        });
    }
};
