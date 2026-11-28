@extends('layouts.app')

@section('title', 'Direktori karyawan')

@section('content')
    <x-page-heading
        eyebrow="Direktori"
        title="Data karyawan."
        description="Daftar profil dan status kerja yang tercatat pada sistem."
    />

    <section class="panel panel--plain">
        <div class="table-tools">
            <div>
                <h2 class="section-title">Direktori karyawan</h2>

                <p class="section-intro">{{ count($allEmployees) }} profil</p>
            </div>

            <div class="button-row">
                <input
                    class="field"
                    type="search"
                    placeholder="Cari nama, ID, jabatan…"
                    aria-label="Cari karyawan"
                    data-search-target="employee-directory"
                >

                <a class="button button--line button--small" href="{{ route('karyawan.karyawan-performance') }}">Lihat performa</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table" id="employee-directory">
                <thead>
                    <tr>
                        <th data-sort>No.</th>
                        <th data-sort>ID karyawan</th>
                        <th data-sort>Karyawan</th>
                        <th data-sort>Jabatan</th>
                        <th data-sort>Unit kerja</th>
                        <th data-sort>Status</th>
                        <th data-sort>Bergabung</th>
                        <th data-sort>Berakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allEmployees as $index => $employee)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $employee->employment_employee_id }}</td>
                            <td>
                                <div class="font-medium">
                                    {{ $employee->personal_first_name }} {{ $employee->personal_last_name }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $employee->personal_email }}
                                </div>
                            </td>
                            <td>{{ $employee->employment_job_position }}</td>
                            <td>
                                <div class="font-medium">
                                    {{ $employee->employment_branch }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $employee->employment_organization_name }}
                                </div>
                            </td>
                            <td>
                                <span class="status-tag {{ $employee->employment_status === 'Active' ? 'status-tag--green' : '' }}">{{ $employee->employment_status }}</span>
                            </td>
                            <td>{{ $employee->employment_join_date }}</td>
                            <td>{{ $employee->employment_resign_date ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="11">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
