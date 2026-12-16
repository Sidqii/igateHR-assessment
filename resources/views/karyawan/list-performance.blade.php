@extends('layouts.app')

@section('title', 'Performa kehadiran karyawan')

@section('content')
    <x-page-heading
        eyebrow="Performa organisasi"
        title="Kehadiran karyawan."
        description="Ringkasan jadwal dan waktu masuk dari awal tahun sampai hari ini."
    />

    <section class="panel panel--plain">
        <div class="table-tools">
            <div>
                <h2 class="section-title">Ringkasan performa</h2>
                <p class="section-intro">{{ count($employee) }} karyawan aktif yang sudah bergabung sebelum tahun berjalan.</p>
            </div>

            <div class="button-row">
                <input
                    class="field"
                    type="search"
                    placeholder="Cari nama, cabang, jabatan…"
                    aria-label="Cari performa karyawan"
                    data-search-target="employee-performance"
                >

                <a class="button button--line button--small" href="{{ route('karyawan.index') }}">Direktori karyawan</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table" id="employee-performance">
                <thead>
                    <tr>
                        <th data-sort>No.</th>
                        <th data-sort>Karyawan</th>
                        <th data-sort>Jabatan</th>
                        <th data-sort>Unit kerja</th>
                        <th data-sort>Bergabung</th>
                        <th data-sort>Hari kerja</th>
                        <th data-sort>Hadir</th>
                        <th data-sort>Tidak hadir</th>
                        <th data-sort>Sakit</th>
                        <th data-sort>Tepat waktu</th>
                        <th data-sort>Terlambat</th>
                        <th data-sort>Clock-in</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employee as $index => $person)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="font-medium">
                                    {{ $person->employment_employee_id }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $person->personal_first_name }} {{ $person->personal_last_name }}
                                </div>
                            </td>
                            <td>{{ $person->employment_job_position }}</td>
                            <td>
                                <div class="font-medium">
                                    {{ $person->employment_branch }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $person->employment_organization_name }}
                                </div>
                            </td>
                            <td>{{ $person->employment_join_date }}</td>
                            <td>{{ $person->totalHariKerja }}</td>
                            <td>{{ $person->totalMasuk }}</td>
                            <td>{{ $person->tidakHadir }}</td>
                            <td>{{ $person->sakit }}</td>
                            <td>{{ $person->ontime }}</td>
                            <td>{{ $person->telat }}</td>
                            <td>{{ $person->avg_clockin }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="14">Belum ada data performa untuk tahun ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
