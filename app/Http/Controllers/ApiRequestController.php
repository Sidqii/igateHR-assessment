<?php

namespace App\Http\Controllers;

use App\Models\Cutilog;
use App\Models\Employee;
use App\Models\EskaAbsen;
use App\Models\Schedule;
use App\Models\TalentaAbsen;
use App\Models\Timeoff;
use App\Models\Umut;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiRequestController extends Controller
{
    public function getAllEmployee()
    {
        $hmacUsername = env('TALENTA_HMAC_USERNAME');
        $hmacSecret = env('TALENTA_HMAC_SECRET');

        $baseUrl = 'https://api.mekari.com/v2/talenta/v2/employee';
        $limit = 50;
        $page = 1;

        $superadmins = config('talenta.superadmins', ['1355589', '3297742', '1957224']);
        $defaultPassword = Hash::make('12345678');

        $employeeData = [];
        $userData = [];
        $umutData = [];

        do {
            $urlWithParams = $baseUrl . "?limit={$limit}&page={$page}";
            $parsedUrl = parse_url($urlWithParams);
            $path = $parsedUrl['path'] . (isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '');

            $date = gmdate('D, d M Y H:i:s') . ' GMT+7';
            $requestLine = "GET {$path} HTTP/1.1";
            $signatureBase = "date: {$date}\n{$requestLine}";
            $digest = base64_encode(hash_hmac('sha256', $signatureBase, $hmacSecret, true));
            $authorizationHeader = 'hmac username="' . $hmacUsername . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $digest . '"';

            $response = Http::withHeaders([
                'Authorization' => $authorizationHeader,
                'Date' => $date,
            ])->timeout(30)->get($urlWithParams);

            if ($response->failed()) {
                Log::error('API request failed (getAllEmployee): ' . $response->body());

                return response()->json(['error' => 'API request failed', 'details' => $response->body()], 500);
            }

            $json = $response->json();
            $employees = $json['data']['employees'] ?? [];

            foreach ($employees as $emp) {
                $employeeData[] = [
                    'user_id' => $emp['user_id'],
                    'personal_first_name' => $emp['personal']['first_name'],
                    'personal_last_name' => $emp['personal']['last_name'],
                    'personal_email' => $emp['personal']['email'],
                    'personal_identity_type' => $emp['personal']['identity_type'],
                    'personal_identity_number' => $emp['personal']['identity_number'],
                    'personal_nik' => $emp['personal']['nik'],
                    'personal_passport' => $emp['personal']['passport'],
                    'personal_expired_date_identity_id' => $emp['personal']['expired_date_identity_id'],
                    'personal_postal_code' => $emp['personal']['postal_code'],
                    'personal_address' => $emp['personal']['address'],
                    'personal_current_address' => $emp['personal']['current_address'],
                    'personal_birth_place' => $emp['personal']['birth_place'],
                    'personal_birth_date' => $emp['personal']['birth_date'],
                    'personal_phone' => $emp['personal']['phone'],
                    'personal_mobile_phone' => $emp['personal']['mobile_phone'],
                    'personal_gender' => $emp['personal']['gender'],
                    'personal_marital_status' => $emp['personal']['marital_status'],
                    'personal_blood_type' => $emp['personal']['blood_type'],
                    'personal_religion' => $emp['personal']['religion'],
                    'personal_avatar' => $emp['personal']['avatar'],
                    'employment_employee_id' => $emp['employment']['employee_id'],
                    'employment_company_id' => $emp['employment']['company_id'],
                    'employment_organization_id' => $emp['employment']['organization_id'],
                    'employment_organization_name' => $emp['employment']['organization_name'],
                    'employment_job_position_id' => $emp['employment']['job_position_id'],
                    'employment_job_position' => $emp['employment']['job_position'],
                    'employment_job_level_id' => $emp['employment']['job_level_id'],
                    'employment_job_level' => $emp['employment']['job_level'],
                    'employment_status_id' => $emp['employment']['employment_status_id'],
                    'employment_employment_status' => $emp['employment']['employment_status'],
                    'employment_end_date' => $emp['employment']['end_date'],
                    'employment_branch_id' => $emp['employment']['branch_id'],
                    'employment_branch' => $emp['employment']['branch'],
                    'employment_join_date' => $emp['employment']['join_date'],
                    'employment_length_of_service' => $emp['employment']['length_of_service'],
                    'employment_grade' => $emp['employment']['grade'],
                    'employment_class' => $emp['employment']['class'],
                    'employment_approval_line' => $emp['employment']['approval_line'],
                    'employment_approval_line_employee_id' => $emp['employment']['approval_line_employee_id'],
                    'employment_status' => $emp['employment']['status'],
                    'employment_resign_date' => $emp['employment']['resign_date'],
                    'employment_nationality_code' => $emp['employment']['nationality_code'],
                    'employment_sign_date' => $emp['employment']['sign_date'],
                    'access_role_id' => $emp['access_role']['id'],
                    'access_role_name' => $emp['access_role']['name'],
                    'access_role_role_id' => $emp['access_role']['role_id'],
                    'access_role_role_name' => $emp['access_role']['role_name'],
                    'access_role_type' => $emp['access_role']['role_type'],
                ];

                $userId = $emp['user_id'];
                $orgName = $emp['employment']['organization_name'];
                $role = 'user';
                if (in_array($userId, $superadmins)) {
                    $role = 'superadmin';
                } elseif ($orgName == 'HUMAN RESOURCES' || ($orgName == 'INFORMATION TECHNOLOGY' && $userId != '1957224')) {
                    $role = 'admin';
                }

                $userData[] = [
                    'user_talenta_id' => $userId,
                    'email' => $emp['personal']['email'],
                    'employee_id' => $emp['employment']['employee_id'],
                    'first_name' => $emp['personal']['first_name'],
                    'last_name' => $emp['personal']['last_name'],
                    'mobile_phone' => $emp['personal']['mobile_phone'],
                    'avatar' => $emp['personal']['avatar'],
                    'job_position' => $emp['employment']['job_position'],
                    'organization_name' => $orgName,
                    'approval_line' => $emp['employment']['approval_line'],
                    'employee_status' => $emp['employment']['status'],
                    'employee_resign_date' => $emp['employment']['resign_date'],
                    'role' => $role,
                    'password' => $defaultPassword,
                ];

                $umutData[] = [
                    'user_id' => $userId,
                    'employee_id' => $emp['employment']['employee_id'],
                    'first_name' => $emp['personal']['first_name'],
                    'last_name' => $emp['personal']['last_name'],
                    'email' => $emp['personal']['email'],
                    'employee_status' => $emp['employment']['status'],
                ];
            }
            $pagination = $json['data']['pagination'] ?? null;
            $last_page = $pagination['last_page'] ?? 1;
            $page++;
        } while ($page <= $last_page);

        // Transaction bulk updateOrCreate instead of upsert (safeguards against missing unique indexes)
        DB::transaction(function () use ($employeeData, $userData, $umutData) {
            foreach ($employeeData as $emp) {
                Employee::updateOrCreate(['user_id' => $emp['user_id']], $emp);
            }
            foreach ($userData as $u) {
                $user = User::firstOrNew(['user_talenta_id' => $u['user_talenta_id']]);
                if (! $user->exists) {
                    $user->password = $u['password'];
                }
                unset($u['password']);
                $user->fill($u);
                if ($user->isDirty()) {
                    $user->save();
                }
            }
            foreach ($umutData as $umut) {
                Umut::updateOrCreate(['user_id' => $umut['user_id']], $umut);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Semua data karyawan sudah tersimpan',
        ]);
    }

    public function tarikSimpanAbsen()
    {
        $hmac_username = env('TALENTA_HMAC_USERNAME');
        $hmac_secret = env('TALENTA_HMAC_SECRET');
        $method = 'GET';
        $host = 'https://api.mekari.com';
        $endpoint_base = '/v2/talenta/v2/attendance/{employee_id}/activities';

        $employee_id = request('employee_id', '1355590'); // Fallback to original hardcode if no param passed
        $today = Carbon::now();
        $start_date = $today->copy()->subDays(1)->format('Y-m-d');
        $end_date = $today->format('Y-m-d');
        $limit = 100;
        $page = 1;
        $absenData = [];

        do {
            $endpoint = str_replace('{employee_id}', $employee_id, $endpoint_base) . "?start_date={$start_date}&end_date={$end_date}&limit={$limit}&page={$page}";
            $url = $host . $endpoint;

            $dateString = gmdate('D, d M Y H:i:s T') . ' GMT+7';
            $requestLine = $method . ' ' . $endpoint . ' HTTP/1.1';
            $signingString = "date: {$dateString}\n{$requestLine}";
            $digest = hash_hmac('sha256', $signingString, $hmac_secret, true);
            $signature = base64_encode($digest);
            $hmac_header = 'hmac username="' . $hmac_username . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $signature . '"';

            $response = Http::withHeaders([
                'Authorization' => $hmac_header,
                'Date' => $dateString,
                'Accept' => 'application/json',
            ])->timeout(30)->get($url);

            if ($response->failed()) {
                Log::error('tarikSimpanAbsen failed: ' . $response->body());

                return response()->json(['status' => 'error', 'message' => $response->body()], $response->status());
            }

            $result = $response->json();
            $activities = $result['data']['attendance_activities'] ?? [];

            foreach ($activities as $act) {
                $absenData[] = [
                    'activity_id' => $act['id'],
                    'branch' => $act['branch'] ?? '',
                    'tanggal' => $act['date'] ?? null,
                    'description' => $act['description'] ?? '',
                    'device_id' => $act['device_id'] ?? '',
                    'device_name' => $act['device_name'] ?? '',
                    'face_accuracy' => (string) ($act['face_accuracy'] ?? ''),
                    'employee_id_fk' => $act['employee_id_fk'] ?? '',
                    'full_name' => $act['full_name'] ?? '',
                    'job' => $act['job'] ?? '',
                    'id_employee' => $act['id_employee'] ?? '',
                    'location_coordinate' => $act['location_coordinate'] ?? '',
                    'location_gps_name' => $act['location_gps_name'] ?? '',
                    'location_name' => $act['location_name'] ?? '',
                    'location_setting_name' => $act['location_setting_name'] ?? '',
                    'time' => $act['time'] ?? '',
                    'type' => $act['type'] ?? '',
                    'mask' => $act['mask'] ?? null,
                    'mobile_flag' => (string) ($act['mobile_flag'] ?? ''),
                    'organisation_user_id' => $act['organisation_user_id'] ?? null,
                    'schedule_date' => $act['schedule_date'] ?? '',
                    'status' => $act['status'] ?? '',
                    'temperature' => $act['temperature'] ?? null,
                    'photo_id' => $act['photo']['id'] ?? null,
                    'photo_is_image' => $act['photo']['is_image'] ?? 0,
                    'photo_name_file' => $act['photo']['name_file'] ?? '',
                    'photo_url' => $act['photo']['url'] ?? '',
                ];
            }
            $pagination = $result['data']['pagination'] ?? null;
            $last_page = $pagination['last_page'] ?? 1;
            $page++;
        } while ($page <= $last_page);

        if (! empty($absenData)) {
            DB::transaction(function () use ($absenData) {
                foreach ($absenData as $act) {
                    TalentaAbsen::updateOrCreate(['activity_id' => $act['activity_id']], $act);
                }
            });
        }

        return response()->json(['status' => 'success', 'message' => 'Semua data absen sudah tersimpan']);
    }

    public function getTimeOff()
    {
        return $this->processTimeOff(
            Carbon::now()->startOfMonth()->format('Y-m-d'),
            Carbon::now()->format('Y-m-d')
        );
    }

    public function getTimeOffPrevMonth()
    {
        $today = Carbon::now();

        return $this->processTimeOff(
            $today->copy()->subMonth()->startOfMonth()->format('Y-m-d'),
            $today->copy()->subMonth()->endOfMonth()->format('Y-m-d')
        );
    }

    private function processTimeOff($start_date, $end_date)
    {
        $hmac_username = env('TALENTA_HMAC_USERNAME');
        $hmac_secret = env('TALENTA_HMAC_SECRET');
        $method = 'GET';
        $urlPath = "/v2/talenta/v2/time-off?start_date={$start_date}&end_date={$end_date}";
        $requestLine = "{$method} {$urlPath} HTTP/1.1";
        $date = gmdate('D, d M Y H:i:s') . ' GMT+7';
        $signingString = "date: {$date}\n{$requestLine}";
        $signature = base64_encode(hash_hmac('sha256', $signingString, $hmac_secret, true));
        $authorization = 'hmac username="' . $hmac_username . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $signature . '"';

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Date' => $date,
            'Accept' => 'application/json',
        ])->get("https://api.mekari.com{$urlPath}");

        if ($response->failed()) {
            Log::error('processTimeOff failed: ' . $response->body());

            return response()->json(['status' => 'error', 'message' => $response->body()], $response->status());
        }

        $result = $response->json();
        $timeOff = $result['data']['time_off'] ?? [];
        $timeoffData = [];

        foreach ($timeOff as $item) {
            $start = Carbon::parse($item['start_date']);
            $end = Carbon::parse($item['end_date']);

            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $timeoffData[] = [
                    'timeoff_id' => $item['id'] ?? (string) random_int(1000000, 9999999),
                    'user_id' => $item['user_id'],
                    'employee_id' => $item['employee_id'] ?? '',
                    'policy_id' => $item['policy_id'] ?? 0,
                    'policy_name' => $item['policy_name'] ?? '',
                    'policy_code' => $item['policy_code'] ?? '',
                    'reason' => $item['reason'] ?? '',
                    'filename' => $item['filename'] ?? null,
                    'request_type' => $item['request_type'] ?? '',
                    'start_date' => $d->format('Y-m-d'),
                    'end_date' => $d->format('Y-m-d'),
                    'requested_date' => $item['requested_date'] ?? $d->format('Y-m-d'),
                    'status' => $item['status'] ?? 'Approved',
                    'days' => 1,
                ];
            }
        }

        if (! empty($timeoffData)) {
            DB::transaction(function () use ($timeoffData) {
                foreach ($timeoffData as $data) {
                    Timeoff::updateOrCreate([
                        'timeoff_id' => $data['timeoff_id'],
                        'start_date' => $data['start_date'],
                        'end_date' => $data['end_date'],
                    ], $data);
                }
            });
        }

        return response()->json(['status' => 'success', 'message' => 'Semua data timeoff sudah tersimpan']);
    }

    public function getScheduleEmployee($customDate = null)
    {
        $hmacUsername = env('TALENTA_HMAC_USERNAME');
        $hmacSecret = env('TALENTA_HMAC_SECRET');
        $date = $customDate ? \Carbon\Carbon::parse($customDate) : \Carbon\Carbon::now();
        $tanggal = $date->toDateString();

        $baseUrl = 'https://api.mekari.com/v2/talenta/v2/live-attendance/schedule';

        $employees = Employee::whereNotNull('user_id')->where('employment_status', 'Active')->get();
        $berhasil = 0;
        $gagal = 0;
        $scheduleData = [];

        $employeeChunks = $employees->chunk(20);
        foreach ($employeeChunks as $chunk) {
            $responses = Http::pool(function (Pool $pool) use ($chunk, $baseUrl, $tanggal, $hmacUsername, $hmacSecret) {
                $reqs = [];
                foreach ($chunk as $employee) {
                    $userId = $employee->user_id;
                    $urlWithParams = $baseUrl . "?date={$tanggal}&user_id={$userId}";
                    $parsedUrl = parse_url($urlWithParams);
                    $path = $parsedUrl['path'] . (isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '');

                    $dateHeader = gmdate('D, d M Y H:i:s') . ' GMT+7';
                    $requestLine = "GET {$path} HTTP/1.1";
                    $signatureBase = "date: {$dateHeader}\n{$requestLine}";
                    $digest = base64_encode(hash_hmac('sha256', $signatureBase, $hmacSecret, true));
                    $authorizationHeader = 'hmac username="' . $hmacUsername . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $digest . '"';

                    $reqs[] = $pool->as("emp_{$userId}")->withHeaders([
                        'Authorization' => $authorizationHeader,
                        'Date' => $dateHeader,
                        'Accept' => 'application/json',
                    ])->timeout(30)->get($urlWithParams);
                }

                return $reqs;
            });

            foreach ($responses as $key => $response) {
                $userId = str_replace('emp_', '', $key);
                if ($response instanceof \Exception || $response->failed()) {
                    Log::error("Gagal get schedule Talenta untuk User ID {$userId}");
                    $gagal++;

                    continue;
                }

                $schedule = $response->json('data.schedule');
                if (is_array($schedule)) {
                    $scheduleData[] = [
                        'user_id' => $userId,
                        'shift_date' => $schedule['current_shift_date'] ?? $tanggal,
                        'shift_name' => $schedule['current_shift_name'] ?? '',
                        'shift_sc_in' => $schedule['current_shift_sc_in'] ?? null,
                        'shift_sc_out' => $schedule['current_shift_sc_out'] ?? null,
                    ];
                    $berhasil++;
                }
            }
        }

        if (! empty($scheduleData)) {
            DB::transaction(function () use ($scheduleData) {
                foreach ($scheduleData as $s) {
                    Schedule::updateOrCreate([
                        'user_id' => $s['user_id'],
                        'shift_date' => $s['shift_date'],
                    ], $s);
                }
            });
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule berhasil disimpan',
            'data' => ['berhasil_disimpan' => $berhasil, 'gagal_disimpan' => $gagal],
        ]);
    }

    public function getCutiLog()
    {
        $hmac_username = env('TALENTA_HMAC_USERNAME');
        $hmac_secret = env('TALENTA_HMAC_SECRET');
        $method = 'GET';
        $host = 'https://api.mekari.com';
        $endpoint_base = '/v2/talenta/v3/time-off/balance-history';
        $today = Carbon::now()->format('Y-m-d');
        $start_date = $today;
        $end_date = $today;
        $policy_name = 'cuti tahunan';
        $page = 1;
        $limit = 100;

        $cutiData = [];

        do {
            $endpoint = $endpoint_base . "?page={$page}&limit={$limit}&start_date={$start_date}&end_date={$end_date}&policy_name=" . urlencode($policy_name);
            $url = $host . $endpoint;

            $dateString = gmdate('D, d M Y H:i:s') . ' GMT+7';
            $requestLine = $method . ' ' . $endpoint . ' HTTP/1.1';
            $signingString = "date: {$dateString}\n{$requestLine}";
            $digest = hash_hmac('sha256', $signingString, $hmac_secret, true);
            $signature = base64_encode($digest);
            $hmac_header = 'hmac username="' . $hmac_username . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $signature . '"';

            $response = Http::withHeaders([
                'Authorization' => $hmac_header,
                'Date' => $dateString,
                'Accept' => 'application/json',
            ])->timeout(30)->get($url);

            if ($response->failed()) {
                Log::error('getCutiLog failed: ' . $response->body());

                return response()->json(['status' => 'error', 'message' => $response->body()], $response->status());
            }

            $result = $response->json();
            $balance_history = $result['data']['balance_history'] ?? [];

            foreach ($balance_history as $d) {
                $timeOff = $d['time_off'][0] ?? [];
                $cutiData[] = [
                    'user_id' => $d['user_id'],
                    'employee_id' => $d['employee_id'] ?? '',
                    'policy_id' => $timeOff['policy_id'] ?? 0,
                    'tanggal' => $today,
                    'job_position' => $d['job_position'] ?? '',
                    'branch' => $d['branch'] ?? '',
                    'policy_name' => $timeOff['policy_name'] ?? '',
                    'ending_balance' => $timeOff['ending_balance'] ?? 0,
                    'timeoff_taken' => $timeOff['time_off_taken'] ?? 0,
                    'expired' => $timeOff['expired'] ?? 0,
                ];
            }
            $pagination = $result['data']['pagination'] ?? null;
            $last_page = $pagination['last_page'] ?? 1;
            $page++;
        } while ($page <= $last_page);

        if (! empty($cutiData)) {
            DB::transaction(function () use ($cutiData) {
                foreach ($cutiData as $c) {
                    Cutilog::updateOrCreate([
                        'user_id' => $c['user_id'],
                        'employee_id' => $c['employee_id'],
                        'policy_id' => $c['policy_id'],
                        'tanggal' => $c['tanggal'],
                    ], $c);
                }
            });
        }

        return response()->json(['status' => 'success', 'message' => 'Semua data sudah tersimpan']);
    }

    public function getAbsenEska()
    {
        $url = 'http://34.101.36.186:8081/trx/export?block=Absent';
        $response = Http::withToken('RzU4Q0toZGNkT1dSN0M5SzJldXRYQTZneElFWG9WWXFKZlpsR0ppZXxOQVM=')->get($url);

        if ($response->successful()) {
            $datas = $response->json()['data'];
            $eskaData = [];
            foreach ($datas as $row) {
                $eskaData[] = [
                    'tgl' => Carbon::createFromFormat('d/m/Y', $row['TGL'])->format('Y-m-d'),
                    'slsno' => $row['SLSNO'],
                    'waktu' => $row['WAKTU'],
                    'slsname' => $row['SLSNAME'],
                    'la' => $row['LA'],
                    'lg' => $row['LG'],
                    'jarak' => $row['JARAK'],
                    'time_server' => $row['TIME_SERVER'],
                    'ket' => $row['KET'],
                    'flag_back' => $row['FLAG_BACK'],
                    'branchcode' => $row['BRANCHCODE'],
                    'branchname' => $row['BRANCHNAME'],
                    'entitycode' => $row['ENTITYCODE'],
                    'entityname' => $row['ENTITYNAME'],
                    'regioncode' => $row['REGIONCODE'],
                    'regionname' => $row['REGIONNAME'],
                    'team' => $row['TEAM'],
                    'teamname' => $row['TEAMNAME'],
                ];
            }
            if (! empty($eskaData)) {
                DB::transaction(function () use ($eskaData) {
                    foreach ($eskaData as $e) {
                        EskaAbsen::updateOrCreate([
                            'tgl' => $e['tgl'],
                            'slsno' => $e['slsno'],
                            'waktu' => $e['waktu'],
                        ], $e);
                    }
                });
            }

            return response()->json(['success' => true, 'message' => 'Data Berhasil disimpan']);
        }

        return response()->json(['error' => true, 'message' => $response->body()], $response->status());
    }

    public function getLiveAttend($customStartDate = null, $customEndDate = null, $customUserId = null)
    {
        $hmac_username = env('TALENTA_HMAC_USERNAME');
        $hmac_secret = env('TALENTA_HMAC_SECRET');
        $skipUser = config('talenta.skip_users', [1355589, 1355590, 1355591, 1355592, 1355593, 1355732, 1355733, 1355734, 1355750]);

        $today = Carbon::now();
        // Gunakan custom date jika ada, jika tidak default ke 3 hari kebelakang untuk sync cepat
        $start_date = $customStartDate ?: $today->copy()->subDays(3)->format('Y-m-d');
        $end_date = $customEndDate ?: $today->format('Y-m-d');

        $absenData = [];
        $timeoffData = [];

        $query = Employee::where('employment_status', 'Active')
            ->whereNotIn('user_id', $skipUser);

        if ($customUserId) {
            $query->where('user_id', $customUserId);
        }

        $query->chunk(20, function ($employees) use ($hmac_username, $hmac_secret, $start_date, $end_date, &$absenData, &$timeoffData) {

                $responses = Http::pool(function (Pool $pool) use ($employees, $hmac_username, $hmac_secret, $start_date, $end_date) {
                    $reqs = [];
                    foreach ($employees as $employee) {
                        $method = 'GET';
                        $urlPath = "/v2/talenta/v2/live-attendance?user_id={$employee->user_id}&start_date={$start_date}&end_date={$end_date}";
                        $date = gmdate('D, d M Y H:i:s') . ' GMT+7';
                        $requestLine = "{$method} {$urlPath} HTTP/1.1";
                        $stringToSign = "date: {$date}\n{$requestLine}";
                        $signature = base64_encode(hash_hmac('sha256', $stringToSign, $hmac_secret, true));
                        $hmac_header = "hmac username=\"{$hmac_username}\", algorithm=\"hmac-sha256\", headers=\"date request-line\", signature=\"{$signature}\"";

                        $reqs[] = $pool->as("emp_{$employee->user_id}")->withHeaders([
                            'Authorization' => $hmac_header,
                            'Date' => $date,
                        ])->timeout(30)->get('https://api.mekari.com' . $urlPath);
                    }

                    return $reqs;
                });

                foreach ($employees as $employee) {
                    $userId = $employee->user_id;
                    $response = $responses["emp_{$userId}"] ?? null;

                    if (! $response || $response instanceof \Exception || $response->failed()) {
                        Log::error("Failed LiveAttend API for user {$userId}");

                        continue;
                    }

                    $data = $response->json();
                    if (! empty($data['data']['attendances'])) {
                        foreach ($data['data']['attendances'] as $attendance) {
                            try {
                                if (! empty($attendance['final_check_in']) && $attendance['schedule_in'] != '00:00:00') {
                                    $absenData[] = $this->prepareAttendanceData($employee, $attendance, 'Clock In');
                                }
                                if (! empty($attendance['final_check_out']) && $attendance['schedule_in'] != '00:00:00') {
                                    $absenData[] = $this->prepareAttendanceData($employee, $attendance, 'Clock Out');
                                }
                                if (! empty($attendance['timeoff_code']) && ! empty($attendance['timeoff'])) {
                                    $timeoffData[] = $this->prepareTimeoffData($employee, $attendance);
                                }
                            } catch (\Exception $subE) {
                                Log::error("Detail Error | User: {$userId} | Msg: {$subE->getMessage()}");
                            }
                        }
                    }
                }
            });

        try {
            DB::transaction(function () use ($absenData, $timeoffData) {
                foreach ($absenData as $act) {
                    $matchAttrs = [
                        'employee_id_fk' => $act['employee_id_fk'],
                        'tanggal' => $act['tanggal'],
                        'type' => $act['type'],
                    ];
                    $model = TalentaAbsen::firstOrNew($matchAttrs);
                    if (! $model->exists) {
                        $model->activity_id = $act['activity_id'];
                    }
                    $model->fill($act);
                    if ($model->isDirty()) {
                        $model->save();
                    }
                }

                foreach ($timeoffData as $to) {
                    $matchAttrs = [];
                    if (! empty($to['timeoff_id_api'])) {
                        $matchAttrs = ['timeoff_id' => $to['timeoff_id_api']];
                    } else {
                        $matchAttrs = [
                            'user_id' => $to['user_id'],
                            'start_date' => $to['start_date'],
                            'policy_code' => $to['policy_code'],
                        ];
                    }
                    $model = Timeoff::firstOrNew($matchAttrs);
                    if (! $model->exists) {
                        if (empty($to['timeoff_id_api'])) {
                            $model->timeoff_id = $to['timeoff_id'];
                        }
                        $model->requested_date = $to['requested_date'];
                        $model->status = $to['status'];
                    } else {
                        $lastMonth = Carbon::now()->subMonth()->format('Y-m');
                        $existingStartMonth = Carbon::parse($model->start_date)->format('Y-m');
                        if ($existingStartMonth === $lastMonth && $model->status !== 'Canceled') {
                            $to['filename'] = $model->filename;
                            $to['reason'] = $model->reason;
                            $to['status'] = 'Approved';
                        }
                    }
                    
                    if (empty($to['timeoff_id_api'])) {
                        unset($to['timeoff_id']);
                    }
                    unset($to['timeoff_id_api']);

                    $model->fill($to);
                    if ($model->isDirty()) {
                        $model->save();
                    }
                }
            });
        } catch (\Exception $e) {
            Log::error('Error bulk updating LiveAttend data: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => "Data absen dari {$start_date} sampai {$end_date} berhasil disinkronkan.",
        ]);
    }

    private function prepareAttendanceData($employee, $attendance, $type)
    {
        $keyType = ($type === 'Clock In') ? 'check_in' : 'check_out';
        $timeValue = ($type === 'Clock In') ? $attendance['final_check_in'] : $attendance['final_check_out'];
        $live = $attendance['live_attendance'][$keyType] ?? [];

        return [
            'activity_id' => random_int(1000000, 9223372036854775807),
            'employee_id_fk' => (string) $employee->user_id,
            'tanggal' => $attendance['date'],
            'type' => $type,
            'full_name' => trim($employee->personal_first_name . ' ' . $employee->personal_last_name),
            'job' => $employee->employment_job_position ?? '',
            'branch' => $employee->employment_branch ?? '',
            'id_employee' => $employee->employment_employee_id ?? '',
            'location_coordinate' => $live['coordinate'] ?? null,
            'time' => $timeValue,
            'organisation_user_id' => (string) $employee->user_id,
            'schedule_date' => $attendance['date'],
            'status' => 'Approved',
            'photo_url' => $live['photo'] ?? null,
            'photo_is_image' => ! empty($live['photo']) ? 1 : 0,
        ];
    }

    private function prepareTimeoffData($employee, $attendance)
    {
        $timeoffData = $attendance['timeoff'];
        $timeoffId = $timeoffData['id'] ?? null;
        $startDateRaw = $timeoffData['start_date'] ?? $attendance['date'];
        $start = Carbon::parse($startDateRaw);
        $end = Carbon::parse($timeoffData['end_date'] ?? $attendance['date']);
        $days = $start->diffInDays($end) + 1;

        $attendanceCode = $attendance['attendance_code'];
        $timeoffCode = $attendance['timeoff_code'];

        $requestType = 'Full Day';
        if (in_array($timeoffCode, ['ULBB', 'CTBB', 'SBB', 'IMRBB'])) {
            $requestType = 'Half Day Before Break';
        } elseif (in_array($timeoffCode, ['ULAB', 'CTAB', 'SAB', 'IMRAB'])) {
            $requestType = 'Half Day After Break';
        }

        return [
            'timeoff_id_api' => $timeoffId,
            'timeoff_id' => $timeoffId ?? (string) random_int(1000000, 9223372036854775807),
            'user_id' => (string) $employee->user_id,
            'start_date' => $start->format('Y-m-d'),
            'policy_code' => $timeoffCode ?? $attendanceCode,
            'employee_id' => $employee->employment_employee_id ?? '',
            'policy_id' => (int) ($timeoffData['policy_id'] ?? 0),
            'policy_name' => $timeoffData['policy_name'] ?? '',
            'reason' => $timeoffData['reason'] ?? '',
            'filename' => $timeoffData['filename'] ?? null,
            'request_type' => $requestType,
            'end_date' => $end->format('Y-m-d'),
            'days' => $days,
            'requested_date' => Carbon::now()->format('Y-m-d'),
            'status' => 'Approved',
        ];
    }

    public function syncScheduleEmployeeMonthly($targetMonth = null, $targetYear = null)
    {
        $hmacUsername = env('TALENTA_HMAC_USERNAME');
        $hmacSecret = env('TALENTA_HMAC_SECRET');

        $now = Carbon::now();
        $month = $targetMonth ?: $now->month;
        $year = $targetYear ?: $now->year;

        // Dapatkan semua tanggal di bulan tersebut
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $dates = [];
        for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
            $dates[] = $d->toDateString();
        }

        $baseUrl = 'https://api.mekari.com/v2/talenta/v2/live-attendance/schedule';
        $employees = Employee::whereNotNull('user_id')->where('employment_status', 'Active')->get();

        $berhasil = 0;
        $gagal = 0;

        foreach ($employees as $employee) {
            $userId = $employee->user_id;

            // Tarik 1 bulan full untuk 1 karyawan menggunakan Pool
            $responses = Http::pool(function (Pool $pool) use ($dates, $userId, $baseUrl, $hmacUsername, $hmacSecret) {
                $reqs = [];
                foreach ($dates as $tanggal) {
                    $urlWithParams = $baseUrl . "?date={$tanggal}&user_id={$userId}";
                    $parsedUrl = parse_url($urlWithParams);
                    $path = $parsedUrl['path'] . (isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '');

                    $dateHeader = gmdate('D, d M Y H:i:s') . ' GMT+7';
                    $requestLine = "GET {$path} HTTP/1.1";
                    $signatureBase = "date: {$dateHeader}\n{$requestLine}";
                    $digest = base64_encode(hash_hmac('sha256', $signatureBase, $hmacSecret, true));
                    $authorizationHeader = 'hmac username="' . $hmacUsername . '", algorithm="hmac-sha256", headers="date request-line", signature="' . $digest . '"';

                    $reqs[] = $pool->as("date_{$tanggal}")->withHeaders([
                        'Authorization' => $authorizationHeader,
                        'Date' => $dateHeader,
                        'Accept' => 'application/json',
                    ])->timeout(30)->get($urlWithParams);
                }

                return $reqs;
            });

            $scheduleData = [];
            foreach ($responses as $key => $response) {
                $tanggal = str_replace('date_', '', $key);
                if ($response instanceof \Exception || $response->failed()) {
                    Log::error("Gagal get schedule Talenta untuk User ID {$userId} tanggal {$tanggal}");
                    $gagal++;

                    continue;
                }

                $schedule = $response->json('data.schedule');
                if (is_array($schedule)) {
                    $scheduleData[] = [
                        'user_id' => $userId,
                        'shift_date' => $schedule['current_shift_date'] ?? $tanggal,
                        'shift_name' => $schedule['current_shift_name'] ?? '',
                        'shift_sc_in' => $schedule['current_shift_sc_in'] ?? null,
                        'shift_sc_out' => $schedule['current_shift_sc_out'] ?? null,
                    ];
                    $berhasil++;
                }
            }

            if (! empty($scheduleData)) {
                DB::transaction(function () use ($scheduleData) {
                    foreach ($scheduleData as $s) {
                        Schedule::updateOrCreate([
                            'user_id' => $s['user_id'],
                            'shift_date' => $s['shift_date'],
                        ], $s);
                    }
                });
            }

            // Jeda 1 detik antar karyawan agar tidak kena limit API (misal 100 karyawan = ~1.5 menit total)
            sleep(1);
        }

        return "Berhasil disimpan: {$berhasil} hari, Gagal: {$gagal} hari.";
    }
}
