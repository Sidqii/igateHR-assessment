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

            <strong>{{ $cutiSisa ?? 0 }} <small>hari</small></strong>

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
            <span class="metric-label">Tidak hadir</span>

            <strong class="metric-value">{{ $tidakHadir }}</strong>

            <span class="metric-note">Hari kerja tanpa kehadiran</span>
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
                <div class="chart-legend">
                    <span><i class="legend-dot legend-dot--muted"></i>Hari kerja</span>

                    <span><i class="legend-dot"></i>Kehadiran</span>
                </div>

                @php
                    $maxHariKerja = max(1, max($chartKehadiran['hari_kerja'] ?: [1]));
                    $jumlahBulan = max(1, count($chartKehadiran['bulan']));
                @endphp

                <div class="data-bars" style="--bar-count: {{ $jumlahBulan }}">
                    @foreach ($chartKehadiran['bulan'] as $index => $bulan)
                        @php
                            $hariKerja = $chartKehadiran['hari_kerja'][$index] ?? 0;
                            $kehadiran = $chartKehadiran['kehadiran'][$index] ?? 0;
                            $tinggiKerja = max(3, ($hariKerja / $maxHariKerja) * 100);
                            $tinggiHadir = max(3, ($kehadiran / $maxHariKerja) * 100);
                        @endphp

                        <div
                            class="data-bar-item"
                            title="{{ $bulan }} · {{ $kehadiran }} hadir dari {{ $hariKerja }} hari kerja"
                        >
                            <div class="data-bar-stack">
                                <span class="data-bar data-bar--muted" style="height: {{ $tinggiKerja }}%"></span>

                                <span class="data-bar" style="height: {{ $tinggiHadir }}%"></span>
                            </div>

                            <span class="data-bar-label">{{ $bulan }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Ketepatan waktu</h2>
                    <p>Ringkasan clock-in tahun berjalan</p>
                </div>
            </div>

            @php
                $totalClockIn = max(1, $telat['onTime'] + $telat['telat_≤15_menit'] + $telat['telat_>15_menit']);
            @endphp

            <div class="panel-body">
                <div class="meter-list">
                    <div class="meter-row">
                        <span>Tepat waktu</span>

                        <span class="meter-track">
                            <i class="meter-fill meter-fill--green" style="width: {{ min(100, ($telat['onTime'] / $totalClockIn) * 100) }}%"></i>
                        </span>

                        <strong class="meter-number">{{ $telat['onTime'] }}</strong>
                    </div>

                    <div class="meter-row">
                        <span>Telat ≤ 15 menit</span>

                        <span class="meter-track">
                            <i class="meter-fill meter-fill--warning" style="width: {{ min(100, ($telat['telat_≤15_menit'] / $totalClockIn) * 100) }}%"></i>
                        </span>

                        <strong class="meter-number">{{ $telat['telat_≤15_menit'] }}</strong>
                    </div>

                    <div class="meter-row">
                        <span>Telat &gt; 15 menit</span>

                        <span class="meter-track">
                            <i class="meter-fill" style="width: {{ min(100, ($telat['telat_>15_menit'] / $totalClockIn) * 100) }}%"></i>
                        </span>

                        <strong class="meter-number">{{ $telat['telat_>15_menit'] }}</strong>
                    </div>
                </div>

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
                <div class="chart-legend">
                    <span><i class="legend-dot"></i>Cuti</span>
                    <span><i class="legend-dot legend-dot--green"></i>Sakit</span>
                    <span><i class="legend-dot legend-dot--muted"></i>Unpaid</span>
                </div>

                @php
                    $maxTimeoff = max(1, max(array_merge($chartTimeoff['cuti'], $chartTimeoff['sakit'], $chartTimeoff['unpaid'], [1])));
                    $jumlahTimeoff = max(1, count($chartTimeoff['bulan']));
                @endphp

                <div class="data-bars" style="--bar-count: {{ $jumlahTimeoff }}">
                    @foreach ($chartTimeoff['bulan'] as $index => $bulan)
                        <div class="data-bar-item" title="{{ $bulan }}">
                            <div class="data-bar-stack">
                                <span class="data-bar"
                                    style="height: {{ max(3, (($chartTimeoff['cuti'][$index] ?? 0) / $maxTimeoff) * 100) }}%"></span>
                                <span class="data-bar data-bar--green"
                                    style="height: {{ max(3, (($chartTimeoff['sakit'][$index] ?? 0) / $maxTimeoff) * 100) }}%"></span>
                                <span class="data-bar data-bar--muted"
                                    style="height: {{ max(3, (($chartTimeoff['unpaid'][$index] ?? 0) / $maxTimeoff) * 100) }}%"></span>
                            </div>
                            <span class="data-bar-label">{{ $bulan }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection