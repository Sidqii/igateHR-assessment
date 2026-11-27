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
        Schema::table('cutilogs', function (Blueprint $table) {
            $table->dropColumn([
                'id_employee',
                'policy_name',
                'action',
                'balance',
                'initial_balance',
                'transaction_time'
            ]);

            $table->string('employee_id')->after('user_id');
            $table->string('job_position')->nullable()->after('employee_id');
            $table->string('branch')->nullable()->after('job_position');
            $table->string('policy_id')->after('branch');
            $table->string('policy_name')->after('policy_id');
            $table->float('ending_balance')->default(0)->after('policy_name');
            $table->float('timeoff_taken')->default(0)->after('ending_balance');
            $table->float('expired')->default(0)->after('timeoff_taken');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cutilogs', function (Blueprint $table) {
            $table->dropColumn([
                'employee_id',
                'job_position',
                'branch',
                'policy_id',
                'policy_name',
                'ending_balance',
                'timeoff_taken',
                'expired'
            ]);

            $table->string('id_employee')->nullable();
            $table->string('policy_name');
            $table->string('action');
            $table->float('balance');
            $table->float('initial_balance')->nullable();
            $table->timestamp('transaction_time');
        });
    }
};
