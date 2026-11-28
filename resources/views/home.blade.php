@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <x-page-heading
        eyebrow="Ringkasan kehadiran"
        title="Ritme kerja Anda."
        description="Pantau kehadiran, ketepatan waktu, dan saldo cuti tahun ini."
    />

    <div class="dashboard-lead">
        <section class="welcome-panel">
            <p class="eyebrow">I-GATE HR · Dashboard personal</p>

            <h2>Halo, {{ $employee->personal_first_name ?? auth()->user()->first_name }}.</h2>

            <p>Ringkasan aktivitas dari {{ $awalTahun }} sampai {{ $bulanIni }}.</p>

            <span class="welcome-date">{{ $hari }}, {{ $today }}</span>
        </section>

        <section class="leave-balance" aria-label="Saldo cuti tersedia">
            <span>Saldo cuti saat ini</span>

            <strong>{{ $cutiSisa ?? 0 }} <small style="letter-spacing: 1px;">hari</small></strong>

            <small>{{ $cutiTerpakai ?? 0 }} hari sudah digunakan · {{ $cutiHangus ?? 0 }} hari hangus</small>
        </section>
    </div>

    <section class="metric-ribbon" aria-label="Ringkasan kehadiran">
        <div class="metric metric--accent">
            <span class="metric-label">Kehadiran</span>

            <strong class="metric-value">{{ $persenKehadiran }}%</strong>

            <span class="metric-note">{{ $totalKehadiran }} dari {{ $totalHariKerja }} hari kerja</span>
        </div>

        <div class="metric metric--green">
            <span class="metric-label">Hari kerja</span>

            <strong class="metric-value">{{ $totalHariKerja }}</strong>

            <span class="metric-note">Tahun berjalan</span>
        </div>

        <div class="metric">
            <span class="metric-label">Hadir</span>

            <strong class="metric-value">{{ $totalKehadiran }}</strong>

            <span class="metric-note">Catatan clock-in</span>
        </div>

        <div class="metric metric--warning">
            <span class="metric-label">Keterlambatan</span>

            <strong class="metric-value">{{ ($telat['telat_≤15_menit'] ?? 0) + ($telat['telat_>15_menit'] ?? 0) }}</strong>

            <span class="metric-note">Total clock-in terlambat</span>
        </div>
    </section>

    <div class="dashboard-columns">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Hari kerja &amp; kehadiran</h2>

                    <p>Pergerakan bulanan sepanjang {{ $awalTahun }}–{{ $bulanIni }}</p>
                </div>
            </div>

            <div class="panel-body">
                @include('page.dashboard.component.attendance-chart')
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Ketepatan waktu</h2>
                    <p>Ringkasan clock-in tahun berjalan</p>
                </div>
            </div>



            <div class="panel-body">
                @include('page.dashboard.component.punctuality-chart')

                <div class="eyebrow-rule">Saldo cuti</div>

                <div class="stat-list">
                    <div class="stat-row">
                        <span>Saldo awal</span>
                        <strong>{{ $saldoAwalCuti }}</strong>
                    </div>

                    <div class="stat-row">
                        <span>Terpakai</span>
                        <strong>{{ $cutiTerpakai }}</strong>
                    </div>

                    <div class="stat-row">
                        <span>Hangus</span>
                        <strong>{{ $cutiHangus }}</strong>
                    </div>

                    <div class="stat-row">
                        <span>Sisa</span>
                        <strong>{{ $cutiSisa ?? 0 }}</strong>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="dashboard-columns dashboard-columns--equal">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Rincian keterlambatan</h2>
                    <p>Jumlah hari berdasarkan waktu clock-in pertama.</p>
                </div>
            </div>

            <div class="panel-body stat-list">
                <div class="stat-row">
                    <span>Tepat waktu</span>
                    <strong>{{ $telat['onTime'] }}</strong>
                </div>

                <div class="stat-row">
                    <span>Terlambat sampai 15 menit</span>
                    <strong>{{ $telat['telat_≤15_menit'] }}</strong>
                </div>

                <div class="stat-row"><span>Terlambat lebih dari 15 menit</span>
                    <strong>{{ $telat['telat_>15_menit'] }}</strong>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Penggunaan cuti bulanan</h2>
                    <p>Cuti, sakit, dan unpaid leave yang disetujui.</p>
                </div>
            </div>

            <div class="panel-body">
                @include('page.dashboard.component.timeoff-chart')
            </div>
        </section>
    </div>
@endsection
