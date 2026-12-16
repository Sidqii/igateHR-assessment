<?php

use App\Http\Controllers\LandingPage;
use App\Models\Employee;
use App\Models\User;

test('landing page requires an authenticated user', function () {
    $this->get(route('landing'))
        ->assertRedirect(route('login'));
});

test('landing page displays the profile supplied by its controller', function () {
    $user = new User([
        'first_name' => 'Nisa',
        'role' => 'user',
        'job_position' => 'People Ops',
        'organization_name' => 'Danpac',
    ]);
    $profile = [
        'first_name' => 'Nisa',
        'last_name' => 'Putri',
        'job_position' => 'People Ops',
        'organization_name' => 'Danpac',
        'email' => 'nisa@example.com',
        'mobile_phone' => '+62 812 3456 7890',
        'employment_join_date' => '2020-01-01',
        'employment_duration' => '3 Tahun 6 Bulan',
    ];
    $controller = \Mockery::mock(LandingPage::class)->makePartial();
    $controller->shouldReceive('getUserProfile')->once()->andReturn($profile);
    $this->app->instance(LandingPage::class, $controller);

    $this->actingAs($user)
        ->get(route('landing'))
        ->assertOk()
        ->assertSeeText('Selamat datang,')
        ->assertSeeText('Nisa Putri')
        ->assertSeeText('People Ops')
        ->assertSeeText('Masa Kerja')
        ->assertSeeText('Kamu telah bersama DANPAC selama')
        ->assertSeeText('3 Tahun 6 Bulan')
        ->assertSeeText('Jabatan')
        ->assertSeeText('Organisasi')
        ->assertSeeText('Email')
        ->assertSeeText('No. Telepon')
        ->assertSeeText('nisa@example.com')
        ->assertSeeText('+62 812 3456 7890')
        ->assertViewHas('profile', function (array $profile) {
            return $profile['first_name'] === 'Nisa';
        });
});

test('landing page displays fallbacks for missing staff information', function () {
    $user = new User(['first_name' => 'Nisa', 'role' => 'user']);
    $profile = [
        'first_name' => 'Nisa',
        'last_name' => '',
        'job_position' => ' ',
        'organization_name' => null,
        'email' => '',
        'mobile_phone' => null,
        'employment_duration' => 'Belum tersedia',
    ];
    $controller = \Mockery::mock(LandingPage::class)->makePartial();
    $controller->shouldReceive('getUserProfile')->once()->andReturn($profile);
    $this->app->instance(LandingPage::class, $controller);

    $response = $this->actingAs($user)->get(route('landing'));

    $response->assertOk();
    expect(substr_count($response->getContent(), 'Belum tersedia'))->toBe(5);
});

test('regular users cannot access admin quick access routes', function () {
    $this->actingAs(new User(['role' => 'user']))
        ->get(route('landing.quick-access', ['route' => 'karyawan.index']))
        ->assertNotFound();
});

test('regular users can access the home page through quick access', function () {
    $this->actingAs(new User(['role' => 'user']))
        ->get(route('landing.quick-access', ['route' => 'home']))
        ->assertRedirect(route('home'));
});

test('organization members can access admin quick access routes', function (string $role) {
    $this->actingAs(new User([
        'role' => $role,
        'organization_name' => 'HUMAN RESOURCES',
    ]))
        ->get(route('landing.quick-access', ['route' => 'karyawan.index']))
        ->assertRedirect(route('karyawan.index'));
})->with(['admin', 'superadmin']);

test('organization admin pages follow the main organization allowlist', function (
    string $organization,
    bool $expectedAccess
) {
    $user = new User(['organization_name' => $organization]);

    expect($user->canAccessOrganizationAdminPages())->toBe($expectedAccess);
})->with([
    'information technology' => ['INFORMATION TECHNOLOGY', true],
    'human resources' => ['HUMAN RESOURCES', true],
    'combined department' => ['HUMAN RESOURCES & INFORMATION TECHNOLOGY', true],
    'other department' => ['OPERATIONS', false],
]);

test('landing quick access links and quote follow legacy organization permissions', function (
    string $role,
    string $organization,
    array $visibleQuickAccessRoutes,
    array $hiddenQuickAccessRoutes,
    array $visibleNavigationRoutes,
    array $hiddenNavigationRoutes
) {
    $user = new User([
        'first_name' => 'Nisa',
        'last_name' => 'Putri',
        'role' => $role,
        'organization_name' => $organization,
    ]);
    $profile = [
        'first_name' => 'Nisa',
        'last_name' => 'Putri',
        'job_position' => 'People Ops',
        'organization_name' => 'Danpac',
        'email' => 'nisa@example.com',
        'mobile_phone' => '+62 812 3456 7890',
        'employment_duration' => '3 Tahun 6 Bulan',
    ];
    $quotes = ['Kutipan uji pertama.', 'Kutipan uji kedua.'];
    $controller = \Mockery::mock(LandingPage::class)->makePartial();
    $controller->shouldReceive('getUserProfile')->once()->andReturn($profile);
    $controller->shouldReceive('quotes')->once()->andReturn($quotes);
    $this->app->instance(LandingPage::class, $controller);

    $response = $this->actingAs($user)->get(route('landing'));

    $response->assertOk()
        ->assertSeeText('Akses Cepat')
        ->assertSeeText('Lihat semua fitur');

    foreach ($visibleQuickAccessRoutes as $routeName) {
        $response->assertSee(route('landing.quick-access', ['route' => $routeName]));
    }

    foreach ($hiddenQuickAccessRoutes as $routeName) {
        $response->assertDontSee(route('landing.quick-access', ['route' => $routeName]));
    }

    foreach ($visibleNavigationRoutes as $routeName) {
        $response->assertSee(route($routeName));
    }

    foreach ($hiddenNavigationRoutes as $routeName) {
        $response->assertDontSee(route($routeName));
    }

    $renderedQuotes = array_filter($quotes, function (string $quote) use ($response) {
        return str_contains($response->getContent(), $quote);
    });

    expect($renderedQuotes)->toHaveCount(1);
})->with([
    'user' => [
        'user',
        'OPERATIONS',
        ['home', 'absensi.index'],
        ['absensi.evaluasi-divisi', 'umut.index'],
        ['home', 'absensi.index'],
        ['absen.pilih-pt', 'karyawan.index', 'absensi.evaluasi', 'absensi.evaluasi-divisi', 'umut.index'],
    ],
    'admin' => [
        'admin',
        'HUMAN RESOURCES',
        ['home', 'absensi.index', 'absensi.evaluasi-divisi', 'umut.index'],
        [],
        ['home', 'absensi.index', 'absen.pilih-pt', 'karyawan.index', 'absensi.evaluasi', 'absensi.evaluasi-divisi', 'umut.index'],
        [],
    ],
    'superadmin' => [
        'superadmin',
        'FINANCE',
        ['home', 'absensi.index'],
        ['absen.pilih-pt', 'karyawan.index', 'absensi.evaluasi', 'absensi.evaluasi-divisi', 'umut.index'],
        ['home', 'absensi.index'],
        ['absen.pilih-pt', 'karyawan.index', 'absensi.evaluasi', 'absensi.evaluasi-divisi', 'umut.index'],
    ],
]);

test('division evaluation visibility follows legacy job conditions and exclusion', function (
    array $employeeAttributes,
    bool $expectedVisibility
) {
    $user = new User([
        'role' => 'user',
        'organization_name' => 'OPERATIONS',
    ]);
    $user->setRelation('employee', new Employee($employeeAttributes));

    expect($user->canAccessDivisionEvaluation())->toBe($expectedVisibility);
})->with([
    'eligible job level' => [
        ['employment_job_level_id' => 70914, 'employment_job_position_id' => 123],
        true,
    ],
    'alternate eligible job level' => [
        ['employment_job_level_id' => 70915, 'employment_job_position_id' => 123],
        true,
    ],
    'eligible seniority level' => [
        ['employment_job_level_id' => 79413, 'employment_job_level' => '1', 'employment_job_position_id' => 123],
        true,
    ],
    'eligible graphic design position' => [
        ['employment_job_position' => 'SPV GRAPHIC DESIGN', 'employment_job_position_id' => 123],
        true,
    ],
    'eligible packing position' => [
        ['employment_job_position' => 'PACKING SPV', 'employment_job_position_id' => 123],
        true,
    ],
    'eligible logistics position' => [
        ['employment_job_position' => 'SPV LOGISTIC SMI', 'employment_job_position_id' => 123],
        true,
    ],
    'eligible supervisor position' => [
        ['employment_job_position' => 'SUPERVISOR LOGISTIC', 'employment_job_position_id' => 123],
        true,
    ],
    'excluded position id' => [
        ['employment_job_level_id' => 70914, 'employment_job_position_id' => 1062322],
        false,
    ],
    'not eligible' => [
        ['employment_job_level_id' => 123, 'employment_job_position_id' => 456],
        false,
    ],
]);
