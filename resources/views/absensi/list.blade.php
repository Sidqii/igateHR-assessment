@extends('layouts.app')

@section('title', 'Laporan kehadiran')

@section('content')
    @php
        $namaKaryawan = trim(($idKaryawan->personal_first_name ?? '') . ' ' . ($idKaryawan->personal_last_name ?? ''));
    @endphp

    <x-page-heading
        eyebrow="Laporan personal"
        title="Catatan kehadiran."
        description="{{ $namaKaryawan }} · {{ $idKaryawan->employment_branch }}"
    >
        <x-slot:actions>
            <a class="button button--line" href="{{ route('absensi.index') }}">Ubah filter</a>
        </x-slot:actions>
    </x-page-heading>

    <section class="metric-ribbon" aria-label="Ringkasan laporan">
        <div class="metric">
            <span class="metric-label">Hari kerja</span>
            <strong class="metric-value">{{ $chartData['hariKerja'] }}</strong>
            <span class="metric-note">Dalam periode</span>
        </div>
        <div class="metric metric--green">
            <span class="metric-label">Kehadiran</span>
            <strong class="metric-value">{{ $chartData['kehadiran'] }}</strong>
            <span class="metric-note">Clock-in tercatat</span>
        </div>
        <div class="metric">
            <span class="metric-label">Tepat waktu</span>
            <strong class="metric-value">{{ $chartData['ontime'] }}</strong>
            <span class="metric-note">Maks. selisih 59 detik</span>
        </div>
        <div class="metric metric--danger">
            <span class="metric-label">Terlambat</span>
            <strong class="metric-value">{{ $chartData['telat15'] + $chartData['telatLebih15'] }}</strong>
            <span class="metric-note">{{ $chartData['telat15'] }} ≤15 menit · {{ $chartData['telatLebih15'] }} &gt;15 menit</span>
        </div>
    </section>

    {{-- <section class="panel" style="margin-top: 17px">
        <div class="panel-header">
            <div>
                <h2>Ringkasan laporan</h2>
                
                <p>Periode: {{ $periode === 'range_tgl' ? \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') . ' – ' . \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') : ucfirst($range) }}</p>
            </div>
            <div class="button-row">
                <form
                    id="pdfForm"
                    class="button-row"
                    data-report-export
                    action="{{ route('export.absen-pdf') }}"
                    method="POST"
                    target="_blank"
                >
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $karyawan }}">
                    <input type="hidden" name="id_karyawan" value="{{ $idKaryawan->employment_employee_id }}">
                    <input type="hidden" name="first_name" value="{{ $idKaryawan->personal_first_name }}">
                    <input type="hidden" name="last_name" value="{{ $idKaryawan->personal_last_name }}">
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <input type="hidden" name="range" value="{{ $range }}">
                    <input type="hidden" name="tgl_awal" value="{{ $tglAwal }}">
                    <input type="hidden" name="tgl_akhir" value="{{ $tglAkhir }}">
                    <input type="hidden" name="branch" value="{{ $idKaryawan->employment_branch }}">
                    <input type="hidden" name="nilai_hari_kerja" value="{{ $nilaiHariKerja }}">
                    <input type="hidden" name="nilai_kehadiran" value="{{ $nilaiKehadiran }}">
                    <input type="hidden" name="nilai_ontime" value="{{ $nilaiOntime }}">
                    <input type="hidden" name="nilai_telat15" value="{{ $nilaiTelat15 }}">
                    <input type="hidden" name="nilai_telat_lebih15" value="{{ $nilaiTelatLebih15 }}">
                    <input type="hidden" name="chart_hadir_pie" id="chart_hadir_pie">
                    <input type="hidden" name="chart_telat_pie" id="chart_telat_pie">
                    <input type="hidden" name="chart_cuti_pie" id="chart_cuti_pie">
                    <input type="hidden" name="chart_hadir_bar" id="chart_hadir_bar">
                    <input type="hidden" name="chart_telat_bar" id="chart_telat_bar">
                    <input type="hidden" name="chart_cuti_bar" id="chart_cuti_bar">
                    <input type="hidden" data-leave-remaining value="{{ $cutiSisa ?? 0 }}">
                    <input type="hidden" data-leave-used value="{{ $cutiTerpakai ?? 0 }}">
                    <button class="button button--small" type="submit">Unduh PDF</button>
                    @if ($periode !== 'range_tgl')
                        <button class="button button--green button--small" type="submit" formaction="{{ route('export.absen-excel') }}">Unduh Excel</button>
                    @endif
                </form>
            </div>
        </div>

        <div class="panel-body">
            <div class="stat-list">
                <div class="stat-row">
                    <span>Tepat waktu</span>
                    <strong>{{ $chartData['ontime'] }}</strong>
                </div>

                <div class="stat-row">
                    <span>Terlambat ≤ 15 menit</span>
                    <strong>{{ $chartData['telat15'] }}</strong>
                </div>

                <div class="stat-row">
                    <span>Terlambat &gt; 15 menit</span>
                    <strong>{{ $chartData['telatLebih15'] }}</strong>
                </div>
            </div>
        </div>

        <div class="panel-body">
            <div class="dashboard-columns dashboard-columns--equal" style="margin-top: 0">
                <div>
                    <div class="eyebrow-rule">Keterlambatan</div>
                    <div class="stat-list">
                        <div class="stat-row">
                            <span>Tepat waktu</span>
                            <strong>{{ $chartData['ontime'] }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Terlambat ≤ 15 menit</span>
                            <strong>{{ $chartData['telat15'] }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Terlambat &gt; 15 menit</span>
                            <strong>{{ $chartData['telatLebih15'] }}</strong>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="eyebrow-rule">Saldo cuti</div>

                    <div class="stat-list">
                        <div class="stat-row">
                            <span>Saldo awal</span>
                            <strong>{{ $saldoAwalCuti ?? 0 }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Terpakai</span>
                            <strong>{{ $cutiTerpakai ?? 0 }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Sisa</span>
                            <strong>{{ $cutiSisa ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <br> --}}

    {{-- <div class="dashboard-columns--single">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Hari kerja dan kehadiran</h2>
                    <p>Ringkasan per bulan di dalam rentang laporan.</p>
                </div>
            </div>

            <div class="panel-body">
                @include('page.attendance.component.attendance-chart')
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2>Cuti dan ketidakhadiran</h2>
                <p>Cuti disetujui menurut kategori.</p>
            </div>

            <div class="panel-body">
                @include('page.attendance.component.timeoff-chart')
            </div>
        </section>
    </div> --}}

    <div class="eyebrow-rule">Rincian harian</div>

    <section class="panel panel--plain">
        <div class="table-tools">
            <div>
                <h2 class="section-title">Log kehadiran</h2>
                <p class="section-intro">{{ count($absensiLengkap) }} catatan di dalam periode.</p>
            </div>

            <div class="table-tools-actions">
                <input
                    class="field"
                    type="search"
                    placeholder="Cari tanggal, lokasi, kategori…"
                    aria-label="Cari catatan kehadiran"
                    data-search-target="attendance-log"
                >
    
                <div class="button-row">
                    <form
                        id="pdfForm"
                        class="button-row"
                        data-report-export
                        action="{{ route('export.absen-pdf') }}"
                        method="POST"
                        target="_blank"
                    >
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $karyawan }}">
                        <input type="hidden" name="id_karyawan" value="{{ $idKaryawan->employment_employee_id }}">
                        <input type="hidden" name="first_name" value="{{ $idKaryawan->personal_first_name }}">
                        <input type="hidden" name="last_name" value="{{ $idKaryawan->personal_last_name }}">
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        <input type="hidden" name="range" value="{{ $range }}">
                        <input type="hidden" name="tgl_awal" value="{{ $tglAwal }}">
                        <input type="hidden" name="tgl_akhir" value="{{ $tglAkhir }}">
                        <input type="hidden" name="branch" value="{{ $idKaryawan->employment_branch }}">
                        <input type="hidden" name="nilai_hari_kerja" value="{{ $nilaiHariKerja }}">
                        <input type="hidden" name="nilai_kehadiran" value="{{ $nilaiKehadiran }}">
                        <input type="hidden" name="nilai_ontime" value="{{ $nilaiOntime }}">
                        <input type="hidden" name="nilai_telat15" value="{{ $nilaiTelat15 }}">
                        <input type="hidden" name="nilai_telat_lebih15" value="{{ $nilaiTelatLebih15 }}">
                        <input type="hidden" name="chart_hadir_pie" id="chart_hadir_pie">
                        <input type="hidden" name="chart_telat_pie" id="chart_telat_pie">
                        <input type="hidden" name="chart_cuti_pie" id="chart_cuti_pie">
                        <input type="hidden" name="chart_hadir_bar" id="chart_hadir_bar">
                        <input type="hidden" name="chart_telat_bar" id="chart_telat_bar">
                        <input type="hidden" name="chart_cuti_bar" id="chart_cuti_bar">
                        <input type="hidden" data-leave-remaining value="{{ $cutiSisa ?? 0 }}">
                        <input type="hidden" data-leave-used value="{{ $cutiTerpakai ?? 0 }}">
                        <button class="button button--small" type="submit">Unduh PDF</button>
                        @if ($periode !== 'range_tgl')
                            <button class="button button--green button--small" type="submit" formaction="{{ route('export.absen-excel') }}">Unduh Excel</button>
                        @endif
                    </form>
                </div>
            </div>

        </div>

        <div class="table-wrap">
            <table class="data-table" id="attendance-log">
                <thead>
                    <tr>
                        <th data-sort>No.</th>
                        <th data-sort>Tanggal</th>
                        <th data-sort>Jadwal masuk</th>
                        <th data-sort>Jadwal pulang</th>
                        <th data-sort>Clock-in</th>
                        <th data-sort>Clock-out</th>
                        <th data-sort>Lokasi</th>
                        <th data-sort>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensiLengkap as $index => $att)
                        @php
                            $shiftMasuk = $att['shift_in'] ?? null;
                            $clockMasuk = $att['clock_in'] ?? null;
                            $statusClock = 'status-tag--green';
                            if ($clockMasuk && $shiftMasuk && $shiftMasuk !== '00:00:00') {
                                $selisih = \Carbon\Carbon::parse($shiftMasuk)->diffInSeconds(\Carbon\Carbon::parse($clockMasuk), false);
                                if ($selisih > 959) $statusClock = 'status-tag--red';
                                elseif ($selisih > 59) $statusClock = 'status-tag--warning';
                            }
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $att['hari'] }}, {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}</td>
                            <td>{{ $att['shift_in'] }}</td>
                            <td>{{ $att['shift_out'] }}</td>
                            <td>
                                @if ($att['photo_in'])
                                    <a
                                        class="inline-link {{ $statusClock }}"
                                        href="{{ $att['photo_in'] }}"
                                        target="_blank"
                                        rel="noreferrer"
                                    >
                                        {{ $att['clock_in'] }}
                                    </a>
                                @else
                                    <span class="status-tag {{ $statusClock }}">{{ $att['clock_in'] ?? '—' }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($att['photo_out'])
                                    <a
                                        class="inline-link"
                                        href="{{ $att['photo_out'] }}"
                                        target="_blank"
                                        rel="noreferrer"
                                    >
                                        {{ $att['clock_out'] }}
                                    </a>
                                @else
                                    {{ $att['clock_out'] ?? '—' }}
                                @endif
                            </td>
                            <td>{{ $att['lokasi'] ?? '—' }}</td>
                            <td>{{ trim(($att['timeoff'] ?? '') . ' ' . ($att['req_type'] ?? '')) ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="8">Tidak ada catatan kehadiran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
