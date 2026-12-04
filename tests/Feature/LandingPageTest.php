<?php

use App\Http\Controllers\LandingPage;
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

test('admin roles can access admin quick access routes', function (string $role) {
    $this->actingAs(new User(['role' => $role]))
        ->get(route('landing.quick-access', ['route' => 'karyawan.index']))
        ->assertRedirect(route('karyawan.index'));
})->with(['admin', 'superadmin']);
