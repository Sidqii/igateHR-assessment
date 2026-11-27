<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $employee_id
 * @property string|null $job_position
 * @property string|null $branch
 * @property string $policy_id
 * @property string $policy_name
 * @property string $tanggal
 * @property float $ending_balance
 * @property float $timeoff_taken
 * @property float $expired
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereBranch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereEndingBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereExpired($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereJobPosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog wherePolicyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog wherePolicyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereTimeoffTaken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cutilog whereUserId($value)
 */
	class Cutilog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $personal_first_name
 * @property string $personal_last_name
 * @property string $personal_email
 * @property string $personal_identity_type
 * @property string $personal_identity_number
 * @property string $personal_nik
 * @property string|null $personal_passport
 * @property string|null $personal_expired_date_identity_id
 * @property string|null $personal_postal_code
 * @property string $personal_address
 * @property string $personal_current_address
 * @property string $personal_birth_place
 * @property string $personal_birth_date
 * @property string|null $personal_phone
 * @property string|null $personal_mobile_phone
 * @property string $personal_gender
 * @property string|null $personal_marital_status
 * @property string|null $personal_blood_type
 * @property string $personal_religion
 * @property string $personal_avatar
 * @property string $employment_employee_id
 * @property int $employment_company_id
 * @property string $employment_organization_id
 * @property string $employment_organization_name
 * @property int $employment_job_position_id
 * @property string $employment_job_position
 * @property int $employment_job_level_id
 * @property string $employment_job_level
 * @property int $employment_status_id
 * @property string $employment_employment_status
 * @property string|null $employment_end_date
 * @property string $employment_branch_id
 * @property string $employment_branch
 * @property string $employment_join_date
 * @property string|null $employment_length_of_service
 * @property string|null $employment_grade
 * @property string|null $employment_class
 * @property int $employment_approval_line
 * @property string $employment_approval_line_employee_id
 * @property string $employment_status
 * @property string $employment_resign_date
 * @property string|null $employment_nationality_code
 * @property string $employment_sign_date
 * @property int $access_role_id
 * @property string $access_role_name
 * @property int $access_role_role_id
 * @property string $access_role_role_name
 * @property string $access_role_type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAccessRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAccessRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAccessRoleRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAccessRoleRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAccessRoleType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentApprovalLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentApprovalLineEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentBranch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentEmploymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentGrade($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentJobLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentJobLevelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentJobPosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentJobPositionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentJoinDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentLengthOfService($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentNationalityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentOrganizationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentResignDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentSignDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmploymentStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalBirthPlace($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalBloodType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalCurrentAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalExpiredDateIdentityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalIdentityNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalIdentityType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalMaritalStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalMobilePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalPassport($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalPostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePersonalReligion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUserId($value)
 */
	class Employee extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $tgl
 * @property string $slsno
 * @property string $slsname
 * @property string|null $la
 * @property string|null $lg
 * @property numeric|null $jarak
 * @property string|null $waktu
 * @property string|null $time_server
 * @property string|null $ket
 * @property string|null $flag_back
 * @property string|null $branchcode
 * @property string|null $branchname
 * @property string|null $entitycode
 * @property string|null $entityname
 * @property string|null $regioncode
 * @property string|null $regionname
 * @property string|null $team
 * @property string|null $teamname
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereBranchcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereBranchname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereEntitycode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereEntityname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereFlagBack($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereJarak($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereKet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereLa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereLg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereRegioncode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereRegionname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereSlsname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereSlsno($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereTeam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereTeamname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereTgl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereTimeServer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EskaAbsen whereWaktu($value)
 */
	class EskaAbsen extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $shift_date
 * @property string $shift_name
 * @property string $shift_sc_in
 * @property string $shift_sc_out
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereShiftDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereShiftName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereShiftScIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereShiftScOut($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Schedule whereUserId($value)
 */
	class Schedule extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $activity_id
 * @property string|null $branch
 * @property string $tanggal
 * @property string|null $description
 * @property string|null $device_id
 * @property string|null $device_name
 * @property string|null $face_accuracy
 * @property int $employee_id_fk
 * @property string $full_name
 * @property string $job
 * @property string $id_employee
 * @property string|null $location_coordinate
 * @property string|null $location_gps_name
 * @property string|null $location_name
 * @property string|null $location_setting_name
 * @property string $time
 * @property string $type
 * @property int|null $mask
 * @property string|null $mobile_flag
 * @property int|null $organisation_user_id
 * @property string $schedule_date
 * @property string $status
 * @property float|null $temperature
 * @property int|null $photo_id
 * @property int $photo_is_image
 * @property string|null $photo_name_file
 * @property string|null $photo_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereActivityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereBranch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereDeviceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereDeviceName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereEmployeeIdFk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereFaceAccuracy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereIdEmployee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereJob($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereLocationCoordinate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereLocationGpsName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereLocationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereLocationSettingName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereMask($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereMobileFlag($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereOrganisationUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen wherePhotoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen wherePhotoIsImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen wherePhotoNameFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen wherePhotoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereScheduleDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereTemperature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentaAbsen whereUpdatedAt($value)
 */
	class TalentaAbsen extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $timeoff_id
 * @property int $user_id
 * @property string $employee_id
 * @property int $policy_id
 * @property string $policy_name
 * @property string $policy_code
 * @property string|null $reason
 * @property string|null $filename
 * @property string $request_type
 * @property string $start_date
 * @property string $end_date
 * @property string $requested_date
 * @property string $status
 * @property int $days
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereFilename($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff wherePolicyCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff wherePolicyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff wherePolicyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereRequestType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereRequestedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereTimeoffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timeoff whereUserId($value)
 */
	class Timeoff extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $employee_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property int|null $meal
 * @property int|null $transport
 * @property string $employee_status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereEmployeeStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereMeal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereTransport($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Umut whereUserId($value)
 */
	class Umut extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_talenta_id
 * @property string $email
 * @property string $employee_id
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $password
 * @property string $first_name
 * @property string $last_name
 * @property string|null $mobile_phone
 * @property string $job_position
 * @property string $organization_name
 * @property int $approval_line
 * @property string $employee_status
 * @property string $employee_resign_date
 * @property string $avatar
 * @property string|null $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereApprovalLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmployeeResignDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmployeeStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereJobPosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMobilePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOrganizationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserTalentaId($value)
 */
	class User extends \Eloquent {}
}

