<?php

use App\Http\Controllers\LandingPage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\DataEmployeeController;
use App\Http\Controllers\ApiRequestController;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use Symfony\Component\HttpKernel\DataCollector\DataCollector;

Route::middleware(['web', 'guest'])->group(function () {
    Route::get('/', fn() => view('auth.login'))->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'tampilResetForm'])->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::group(['middleware' => ['web', 'auth', 'check_role:superadmin,admin,user']], function () {
    Route::get('/landing', [LandingPage::class, 'index'])->name('landing');
    Route::get('/landing/quick-access/{route}', [LandingPage::class, 'getQuickAccess'])->name('landing.quick-access');

    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    Route::get('/cuti', [DataEmployeeController::class, 'cuti'])->name('cuti.index');

    Route::get('/sakit', [DataEmployeeController::class, 'sakit'])->name('sakit.index');

    Route::get('/unpaid-leave', [DataEmployeeController::class, 'unpaidLeave'])->name('unpaid-leave.index');

    Route::get('/absensi', [DataController::class, 'getSelectAbsen'])->name('absensi.index');

    Route::post('/absensi/list', [DataController::class, 'getAbsenPegawai'])->name('absensi.list');

    Route::post('/export-pdf', [DataController::class, 'exportAbsen'])->name('export.absen-pdf');

    Route::post('/export-absen-excel', [DataController::class, 'exportAbsenExcel'])->name('export.absen-excel');

    Route::get('/evaluasi-divisi', [DataController::class, 'getSelectDivisi'])->name('absensi.evaluasi-divisi');

    Route::post('evaluasi/divisi', [DataController::class, 'getDivisi']);

    Route::post('evaluasi/karyawan', [DataController::class, 'getKaryawan']);

    Route::post('evaluasi/hasil-divisi', [DataController::class, 'getHasilDivisi'])->name('absensi.hasil-div');

    Route::get('/logout', [AuthController::class, 'logout']);
});

Route::group(['middleware' => ['web', 'auth', 'check_role:superadmin,admin']], function () {
    Route::get('/karyawan', [DataController::class, 'showAllEmployee'])->name('karyawan.index');

    Route::get('/karyawan-performance', [DataController::class, 'getEmployeePerformance'])->name('karyawan.karyawan-performance');

    Route::get('/umut', function () {
        return view('umut.index');
    })->name('umut.index');

    Route::post('/umut/rekap-umut', [DataController::class, 'hitungUmut'])->name('umut.rekap');

    Route::get('/umut/rekap-umut', [DataController::class, 'hitungUmut'])->name('umut.rekap');

    Route::put('/umut/{id}', [DataController::class, 'updateUmut'])->name('umut.update');

    Route::get('/export-umut', [DataController::class, 'exportRekapUmut'])->name('export.umut-excel');

    Route::get('/evaluasi', [DataController::class, 'getSelectEmployee'])->name('absensi.evaluasi');

    Route::get('/absen-karyawan', function () {
        return view('absensi.karyawan_pilih_pt');
    })->name('absen.pilih-pt');

    Route::post('/absen-karyawan/rekap', [DataController::class, 'getHasilAbsenKaryawan'])->name('absen.rekap-karyawan');
});
