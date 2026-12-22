<?php

use App\Http\Controllers\DataEmployeeController;
use App\Models\Cutilog;
use App\Models\Timeoff;
use App\Models\User;

test('cuti page shows grouped history and the latest balance with active navigation', function () {
    $requestedCodes = [];
    $controller = Mockery::mock(DataEmployeeController::class)->makePartial();
    $controller->shouldReceive('fetchCutiBalance')
        ->once()
        ->andReturn(new Cutilog([
            'ending_balance' => 4.5,
            'timeoff_taken' => 3,
            'expired' => 1,
            'tanggal' => '2026-03-02',
        ]));
    $controller->shouldReceive('fetchTimeOff')
        ->times(6)
        ->andReturnUsing(function (string $policyCode) use (&$requestedCodes) {
            $requestedCodes[] = $policyCode;

            if ($policyCode === 'CTBB') {
                return collect([
                    new Timeoff([
                        'timeoff_id' => 10,
                        'policy_code' => 'CTBB',
                        'policy_name' => 'Cuti Tahunan',
                        'start_date' => '2025-03-10',
                        'end_date' => '2025-03-10',
                        'days' => 1,
                        'request_type' => 'Full Day',
                        'status' => 'Approved',
                    ]),
                    new Timeoff([
                        'timeoff_id' => 10,
                        'policy_code' => 'CTBB',
                        'policy_name' => 'Cuti Tahunan',
                        'start_date' => '2025-03-11',
                        'end_date' => '2025-03-11',
                        'days' => 1,
                        'request_type' => 'Full Day',
                        'status' => 'Approved',
                    ]),
                ]);
            }

            return collect();
        });
    $this->app->instance(DataEmployeeController::class, $controller);

    $response = $this->actingAs(new User([
        'role' => 'user',
        'employee_id' => 'EMP-01',
    ]))->get(route('cuti.index'));

    $response->assertOk()
        ->assertSeeText('Saldo tersedia')
        ->assertSeeText('4,5')
        ->assertSeeText('Riwayat Cuti')
        ->assertSeeText('10 Mar 2025 – 11 Mar 2025')
        ->assertSeeText('Disetujui')
        ->assertViewHas('records', fn ($records) => $records->count() === 1
            && $records->first()['days'] === 2);

    expect($requestedCodes)->toBe(['CT', 'CTAB', 'CTBB', 'CTO', 'CTOAB', 'CTOBB'])
        ->and(substr_count($response->getContent(), 'aria-current="page"'))->toBe(2)
        ->and(substr_count($response->getContent(), 'scope="col" data-sort'))->toBe(5);
});

test('unpaid leave page only loads unpaid leave history and marks its navigation active', function () {
    $requestedCodes = [];
    $controller = Mockery::mock(DataEmployeeController::class)->makePartial();
    $controller->shouldReceive('fetchTimeOff')
        ->times(3)
        ->andReturnUsing(function (string $policyCode) use (&$requestedCodes) {
            $requestedCodes[] = $policyCode;

            if ($policyCode !== 'ULBB') {
                return collect();
            }

            return collect([
                new Timeoff([
                    'timeoff_id' => 20,
                    'policy_code' => 'ULBB',
                    'policy_name' => 'Unpaid Leave',
                    'start_date' => '2026-04-04',
                    'end_date' => '2026-04-04',
                    'days' => 1,
                    'request_type' => 'Full Day',
                    'status' => 'Pending',
                ]),
            ]);
        });
    $this->app->instance(DataEmployeeController::class, $controller);

    $response = $this->actingAs(new User([
        'role' => 'user',
        'employee_id' => 'EMP-01',
    ]))->get(route('unpaid-leave.index'));

    $response->assertOk()
        ->assertSeeText('Riwayat Unpaid Leave')
        ->assertSeeText('Menunggu')
        ->assertDontSeeText('Saldo cuti terakhir')
        ->assertDontSeeText('Cuti Tahunan');

    expect($requestedCodes)->toBe(['UL', 'ULAB', 'ULBB'])
        ->and(substr_count($response->getContent(), 'aria-current="page"'))->toBe(2);
});
