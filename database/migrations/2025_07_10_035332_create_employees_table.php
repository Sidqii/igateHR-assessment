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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('personal_first_name');
            $table->string('personal_last_name');
            $table->string('personal_email');
            $table->string('personal_identity_type');
            $table->string('personal_identity_number');
            $table->string('personal_nik');
            $table->string('personal_passport')->nullable();
            $table->string('personal_expired_date_identity_id')->nullable();
            $table->string('personal_postal_code')->nullable();
            $table->text('personal_address');
            $table->text('personal_current_address');
            $table->string('personal_birth_place');
            $table->date('personal_birth_date');
            $table->string('personal_phone')->nullable();
            $table->string('personal_mobile_phone')->nullable();
            $table->string('personal_gender');
            $table->string('personal_marital_status')->nullable();
            $table->string('personal_blood_type')->nullable();
            $table->string('personal_religion');
            $table->text('personal_avatar');
            $table->string('employment_employee_id');
            $table->integer('employment_company_id');
            $table->string('employment_organization_id');
            $table->string('employment_organization_name');
            $table->integer('employment_job_position_id');
            $table->string('employment_job_position');
            $table->integer('employment_job_level_id');
            $table->string('employment_job_level');
            $table->integer('employment_status_id');
            $table->string('employment_employment_status');
            $table->string('employment_end_date')->nullable();
            $table->string('employment_branch_id');
            $table->string('employment_branch');
            $table->date('employment_join_date');
            $table->string('employment_length_of_service')->nullable();
            $table->string('employment_grade')->nullable();
            $table->string('employment_class')->nullable();
            $table->integer('employment_approval_line');
            $table->string('employment_approval_line_employee_id');
            $table->string('employment_status');
            $table->string('employment_resign_date');
            $table->string('employment_nationality_code')->nullable();
            $table->string('employment_sign_date');
            $table->integer('access_role_id');
            $table->string('access_role_name');
            $table->integer('access_role_role_id');
            $table->string('access_role_role_name');
            $table->string('access_role_type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
