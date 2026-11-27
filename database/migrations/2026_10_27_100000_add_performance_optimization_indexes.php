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
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasIndex('schedules', 'idx_schedules_user_date')) {
                $table->index(['user_id', 'shift_date'], 'idx_schedules_user_date');
            }
        });

        Schema::table('talenta_absens', function (Blueprint $table) {
            if (!Schema::hasIndex('talenta_absens', 'idx_talenta_absens_user_date_type')) {
                $table->index(['employee_id_fk', 'tanggal', 'type'], 'idx_talenta_absens_user_date_type');
            }
            if (!Schema::hasIndex('talenta_absens', 'idx_talenta_absens_nik_date')) {
                $table->index(['id_employee', 'tanggal'], 'idx_talenta_absens_nik_date');
            }
        });

        Schema::table('timeoffs', function (Blueprint $table) {
            if (!Schema::hasIndex('timeoffs', 'idx_timeoffs_user_date_status')) {
                $table->index(['user_id', 'start_date', 'status'], 'idx_timeoffs_user_date_status');
            }
            if (!Schema::hasIndex('timeoffs', 'idx_timeoffs_emp_date')) {
                $table->index(['employee_id', 'start_date'], 'idx_timeoffs_emp_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasIndex('schedules', 'idx_schedules_user_date')) {
                $table->dropIndex('idx_schedules_user_date');
            }
        });

        Schema::table('talenta_absens', function (Blueprint $table) {
            if (Schema::hasIndex('talenta_absens', 'idx_talenta_absens_user_date_type')) {
                $table->dropIndex('idx_talenta_absens_user_date_type');
            }
            if (Schema::hasIndex('talenta_absens', 'idx_talenta_absens_nik_date')) {
                $table->dropIndex('idx_talenta_absens_nik_date');
            }
        });

        Schema::table('timeoffs', function (Blueprint $table) {
            if (Schema::hasIndex('timeoffs', 'idx_timeoffs_user_date_status')) {
                $table->dropIndex('idx_timeoffs_user_date_status');
            }
            if (Schema::hasIndex('timeoffs', 'idx_timeoffs_emp_date')) {
                $table->dropIndex('idx_timeoffs_emp_date');
            }
        });
    }
};
