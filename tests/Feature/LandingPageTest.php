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
        'job_position' => 'People Ops',
        'organization_name' => 'Danpac',
        'employment_join_date' => '2020-01-01',
        'employment_duration' => '3 Tahun 6 Bulan',
    ];
    $controller = \Mockery::mock(LandingPage::class)->makePartial();
    $controller->shouldReceive('getUserProfile')->once()->andReturn($profile);
    $this->app->instance(LandingPage::class, $controller);

    $this->actingAs($user)
        ->get(route('landing'))
        ->assertOk()
        ->assertSeeText('Halo, Nisa.')
        ->assertSeeText('People Ops')
        ->assertSeeText('Masa Kerja')
        ->assertSeeText('Kamu telah bersama Danpac selama')
        ->assertSeeText('3 Tahun 6 Bulan')
        ->assertViewHas('profile', function (array $profile) {
            return $profile['first_name'] === 'Nisa';
        });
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
