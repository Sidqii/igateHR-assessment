<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'password',
        'user_talenta_id',
        'employee_id',
        'first_name',
        'last_name',
        'mobile_phone',
        'job_position',
        'organization_name',
        'approval_line',
        'employee_status',
        'employee_resign_date',
        'avatar',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id', 'user_talenta_id');
    }

    public function canAccessOrganizationAdminPages(): bool
    {
        return \in_array($this->organization_name, [
            'INFORMATION TECHNOLOGY',
            'HUMAN RESOURCES',
            'HUMAN RESOURCES & INFORMATION TECHNOLOGY',
        ], true);
    }

    public function canAccessDivisionEvaluation(): bool
    {
        $employee = $this->employeeForAccessChecks();
        $jobLevelId = (string) ($employee?->employment_job_level_id ?? '');
        $jobPosition = (string) ($employee?->employment_job_position ?? '');

        $hasEligibleJobLevel = \in_array($jobLevelId, ['70914', '70915'], true)
            || $jobLevelId === '79413' && (string) ($employee?->employment_job_level ?? '') === '1';

        $hasEligibleJobPosition = str_contains($jobPosition, 'SPV GRAPHIC DESIGN')
            || str_contains($jobPosition, 'PACKING SPV')
            || str_contains($jobPosition, 'SPV LOGISTIC SMI')
            || str_contains($jobPosition, 'SUPERVISOR');

        $hasEligibleOrganizationOrPosition = $this->canAccessOrganizationAdminPages()
            || $hasEligibleJobLevel
            || $hasEligibleJobPosition;

        return $hasEligibleOrganizationOrPosition
            && (string) ($employee?->employment_job_position_id ?? '') !== '1062322';
    }

    private function employeeForAccessChecks(): ?Employee
    {
        if (!$this->relationLoaded('employee')) {
            if ($this->getAttribute('user_talenta_id') === null) {
                return null;
            }

            $this->load('employee');
        }

        $employee = $this->getRelation('employee');

        return $employee instanceof Employee ? $employee : null;
    }
}
