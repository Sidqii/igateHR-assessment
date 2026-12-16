@extends('layouts.app')

@section('title', 'Rekap absensi seluruh karyawan')

@section('content')
    <x-page-heading
        eyebrow="Laporan organisasi"
        title="Rekap absensi karyawan."
        description="Rincian absensi harian, jadwal, lembur, dan status karyawan."
    />

    <section class="panel panel--plain">
        <div class="table-tools">
            <div>
                <h2 class="section-title">Data absensi</h2>
                <p class="section-intro">{{ count($absens) }} baris · termasuk seluruh hari pada rentang yang dipilih.</p>
            </div>
            <div class="button-row">
                <input
                    class="field"
                    type="search"
                    placeholder="Cari karyawan atau tanggal…"
                    aria-label="Cari data absensi"
                    data-search-target="employee-attendance"
                >
                <button
                    class="button button--green button--small"
                    type="button"
                    data-export-table="employee-attendance"
                    data-export-filename="rekap-absensi.xlsx">
                    Unduh Excel
                </button>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table" id="employee-attendance">
                <thead><tr>
                    <th data-sort>No.</th>
                    <th data-sort>ID karyawan</th>
                    <th data-sort>Nama</th>
                    <th data-sort>Tanggal</th>
                    <th data-sort>Shift</th>
                    <th data-sort>Jadwal masuk</th>
                    <th data-sort>Jadwal pulang</th>
                    <th data-sort>Kode kehadiran</th>
                    <th data-sort>Clock-in</th>
                    <th data-sort>Clock-out</th>
                    <th data-sort>OT masuk</th>
                    <th data-sort>OT pulang</th>
                    <th data-sort>OT sebelum</th>
                    <th data-sort>OT sesudah</th>
                    <th data-sort>Kode cuti</th>
                    <th data-sort>Jenis cuti</th>
                    <th data-sort>Cabang</th>
                    <th data-sort>Organisasi</th>
                    <th data-sort>Jabatan</th>
                    <th data-sort>Level</th>
                    <th data-sort>Status</th>
                    <th data-sort>Tanggal bergabung</th>
                </tr></thead>
                <tbody>
                    @forelse ($absens as $index => $absen)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $absen->employment_employee_id }}</td>
                            <td>{{ $absen->full_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $absen->shift_name ?? '—' }}</td>
                            <td>{{ $absen->schedule_in ?? '—' }}</td>
                            <td>{{ $absen->schedule_out ?? '—' }}</td>
                            <td>{{ $absen->attendance_code ?? '—' }}</td>
                            <td>{{ $absen->clock_in ?? '—' }}</td>
                            <td>{{ $absen->clock_out ?? '—' }}</td>
                            <td>{{ $absen->ot_check_in ?? '—' }}</td>
                            <td>{{ $absen->ot_check_out ?? '—' }}</td>
                            <td>{{ $absen->ot_before ?? '—' }}</td>
                            <td>{{ $absen->ot_after ?? '—' }}</td>
                            <td>{{ $absen->policy_code ?? '—' }}</td>
                            <td>{{ $absen->request_type ?? '—' }}</td>
                            <td>{{ $absen->branch }}</td>
                            <td>{{ $absen->organization }}</td>
                            <td>{{ $absen->job_position }}</td>
                            <td>{{ $absen->job_level }}</td>
                            <td>{{ $absen->employee_status }}</td>
                            <td>{{ $absen->join_date }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty-cell" colspan="22">Tidak ada data absensi untuk pilihan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
