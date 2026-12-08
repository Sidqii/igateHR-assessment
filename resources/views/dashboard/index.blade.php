@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <x-page-heading
        eyebrow="Ringkasan kehadiran"
        title="Ritme kerja Anda."
        description="Pantau kehadiran, ketepatan waktu, dan saldo cuti tahun ini."
    />

    {{-- <div class="dashboard-lead dashboard-lead--balance-only">
        <section class="leave-balance" aria-label="Saldo cuti tersedia">
            <span>Saldo cuti saat ini</span>

            <strong>{{ $cutiSisa ?? 0 }} <small style="letter-spacing: 1px;">hari</small></strong>

            <small>{{ $cutiTerpakai ?? 0 }} hari sudah digunakan · {{ $cutiHangus ?? 0 }} hari hangus</small>
        </section>
    </div> --}}

    <section class="metric-ribbon" aria-label="Ringkasan kehadiran">
        <div class="metric metric--accent">
            <span class="metric-label">Produktivitas</span>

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
                @include('dashboard.components.attendance-chart')
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Rekap kehadiran</h2>
                    <p>Ringkasan clock-in tahun berjalan</p>
                </div>
            </div>

            <div class="panel-body">
                @include('dashboard.components.punctuality-chart')

                <div class="eyebrow-rule">Keterangan pada diagram</div>

                <div class="stat-list">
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
            </div>
        </section>
    </div>

    <div class="dashboard-columns dashboard-columns--single">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Performa aktivitas</h2>
                    <p>Penggunaan cuti, sakit, dan unpaid leave tahun berjalan</p>
                </div>
            </div>

            <div class="panel-body">
                @include('dashboard.components.timeoff-chart')
            </div>
        </section>
    </div>
@endsection
