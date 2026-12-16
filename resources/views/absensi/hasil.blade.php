@extends('layouts.app')

@section('title', 'Hasil evaluasi divisi')

@section('content')
    <x-page-heading
        eyebrow="Evaluasi organisasi"
        title="Ringkasan kehadiran tim."
        description="Perbandingan individual untuk periode {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} – {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}."
    />

    @forelse ($employees as $index => $emp)
        @php
            $data = $hasil[$emp->user_id];
            $nilai = $data['nilai'];
            $totalTerlamBat = $nilai['telat15'] + $nilai['telatLebih15'];
            $employeeName = trim($emp->personal_first_name . ' ' . $emp->personal_last_name);
        @endphp

        <article class="panel report-card">
            <div class="record-heading">
                <div>
                    <p class="eyebrow">Karyawan {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>

                    <h2>{{ $employeeName }}</h2>

                    <p>{{ $emp->employment_employee_id }} · {{ $emp->employment_branch }} · {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d M Y') }}—{{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d M Y') }}</p>
                </div>

                <form
                    class="button-row"
                    data-report-export
                    action="{{ route('export.absen-pdf') }}"
                    method="POST"
                    target="_blank"
                >
                    @csrf

                    <input type="hidden" name="user_id" value="{{ $emp->user_id }}">
                    <input type="hidden" name="id_karyawan" value="{{ $emp->employment_employee_id }}">
                    <input type="hidden" name="first_name" value="{{ $emp->personal_first_name }}">
                    <input type="hidden" name="last_name" value="{{ $emp->personal_last_name }}">
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <input type="hidden" name="tgl_awal" value="{{ $tglAwal }}">
                    <input type="hidden" name="tgl_akhir" value="{{ $tglAkhir }}">
                    <input type="hidden" name="ev_divisi" value="evaluasi_divisi">
                    <input type="hidden" name="branch" value="{{ $emp->employment_branch }}">
                    <input type="hidden" name="nilai_hari_kerja" value="{{ $nilai['hariKerja'] }}">
                    <input type="hidden" name="nilai_kehadiran" value="{{ $nilai['kehadiran'] }}">
                    <input type="hidden" name="nilai_ontime" value="{{ $nilai['ontime'] }}">
                    <input type="hidden" name="nilai_telat15" value="{{ $nilai['telat15'] }}">
                    <input type="hidden" name="nilai_telat_lebih15" value="{{ $nilai['telatLebih15'] }}">
                    <input type="hidden" name="chart_hadir_pie[{{ $emp->user_id }}]">
                    <input type="hidden" name="chart_telat_pie[{{ $emp->user_id }}]">
                    <input type="hidden" name="chart_cuti_pie[{{ $emp->user_id }}]">
                    <input type="hidden" name="chart_hadir_bar[{{ $emp->user_id }}]">
                    <input type="hidden" name="chart_telat_bar[{{ $emp->user_id }}]">
                    <input type="hidden" name="chart_cuti_bar[{{ $emp->user_id }}]">
                    <input type="hidden" data-leave-remaining value="{{ $data['cutiSisa'] ?? 0 }}">
                    <input type="hidden" data-leave-used value="{{ $data['cutiTerpakai'] ?? 0 }}">
                    <button class="button button--small" type="submit">Unduh PDF</button>
                </form>
            </div>

            <div class="report-metrics">
                <div class="report-metric">
                    <span>Hari kerja</span>
                    <strong>{{ $nilai['hariKerja'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Kehadiran</span>
                    <strong>{{ $nilai['kehadiran'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Tepat waktu</span>
                    <strong>{{ $nilai['ontime'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Telat ≤15 menit</span>
                    <strong>{{ $nilai['telat15'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Telat &gt;15 menit</span>
                    <strong>{{ $nilai['telatLebih15'] }}</strong>
                </div>
            </div>

            <div class="report-chart-grid">
                <section class="report-chart">
                    <h3>Saldo cuti</h3>
                    <div class="stat-list">
                        <div class="stat-row"><span>Saldo awal</span><strong>{{ $data['saldoAwalCuti'] ?? 0 }}</strong></div>
                        <div class="stat-row"><span>Terpakai</span><strong>{{ $data['cutiTerpakai'] ?? 0 }}</strong></div>
                        <div class="stat-row"><span>Sisa</span><strong>{{ $data['cutiSisa'] ?? 0 }}</strong></div>
                    </div>
                </section>

                <section class="report-chart">
                    <h3>Ketepatan waktu</h3>
                    <div class="stat-list">
                        <div class="stat-row">
                            <span>Tepat waktu</span>
                            <strong>{{ $nilai['ontime'] }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Terlambat</span>
                            <strong>{{ $totalTerlamBat }}</strong>
                        </div>
                    </div>
                </section>

                <section class="report-chart">
                    <h3>Rentang evaluasi</h3>
                    <div class="stat-list">
                        <div class="stat-row">
                            <span>Dari</span>
                            <strong>{{ \Carbon\Carbon::parse($tglAwal)->format('d/m/Y') }}</strong>
                        </div>

                        <div class="stat-row">
                            <span>Sampai</span>
                            <strong>{{ \Carbon\Carbon::parse($tglAkhir)->format('d/m/Y') }}</strong>
                        </div>
                    </div>
                </section>
            </div>

            <div class="report-table-card">
                <div class="table-tools">
                    <div>
                        <h3 class="section-title">Log kehadiran</h3>
                        <p class="section-intro">{{ count($data['absensi']) }} baris data</p>
                    </div>

                    <input class="field" type="search" placeholder="Cari catatan…" aria-label="Cari log kehadiran" data-search-target="division-attendance-{{ $emp->user_id }}">
                </div>

                <div class="table-wrap">
                    <table class="data-table" id="division-attendance-{{ $emp->user_id }}">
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
                            @forelse ($data['absensi'] as $row => $att)
                                <tr>
                                    <td>{{ $row + 1 }}</td>
                                    <td>{{ $att['hari'] }}, {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}</td>
                                    <td>{{ $att['shift_in'] }}</td>
                                    <td>{{ $att['shift_out'] }}</td>
                                    <td>
                                        @if ($att['photo_in'])
                                            <a class="inline-link" href="{{ \Illuminate\Support\Str::before($att['photo_in'], '?') }}" target="_blank" rel="noreferrer">{{ $att['clock_in'] }}</a>
                                        @else
                                            {{ $att['clock_in'] ?? '—' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($att['photo_out'])
                                            <a class="inline-link" href="{{ \Illuminate\Support\Str::before($att['photo_out'], '?') }}" target="_blank" rel="noreferrer">{{ $att['clock_out'] }}</a>
                                        @else
                                            {{ $att['clock_out'] ?? '—' }}
                                        @endif
                                    </td>
                                    <td>{{ $att['lokasi'] ?? '—' }}</td>
                                    <td>{{ trim(($att['timeoff'] ?? '') . ' ' . ($att['req_type'] ?? '')) ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td class="empty-cell" colspan="8">Tidak ada catatan pada rentang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </article>
    @empty
        <section class="panel empty-state">
            <strong>Tidak ada hasil untuk periode ini.</strong>Periksa kembali filter dan karyawan yang dipilih.
        </section>
    @endforelse
@endsection
