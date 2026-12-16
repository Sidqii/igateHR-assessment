@extends('layouts.app')

@section('title', 'Kehadiran')

@section('content')
    <x-page-heading
        eyebrow="Analitik personal"
        title="Lihat riwayat kehadiran."
        description="Pilih karyawan dan rentang laporan untuk meninjau jadwal, clock-in, serta cuti."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Parameter laporan</h2>
                <p>Rentang tahunan dihitung berdasarkan tahun kalender.</p>
            </div>

            <span class="status-tag">Laporan absensi</span>
        </div>

        <div class="panel-body">
            <form
                action="{{ route('absensi.list') }}"
                method="POST"
                data-period-form data-has-old-range="{{ old('range') ? 'true' : 'false' }}"
            >
                @csrf

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="karyawan">Karyawan
                            <span class="required-mark">*</span>
                        </label>

                        @php
                            $employees = collect([auth()->user()])
                                ->concat($emp_approval)
                                ->unique('user_talenta_id')
                                ->values();
                            $selectedKaryawan = old('karyawan', auth()->user()->user_talenta_id);
                            $selectedEmployee = $employees->firstWhere('user_talenta_id', $selectedKaryawan);
                        @endphp

                        <div class="employee-combobox" data-employee-combobox>
                            <input
                                type="hidden"
                                name="karyawan"
                                value="{{ $selectedKaryawan }}"
                                data-employee-value
                            >
                            <input
                                class="field employee-combobox__input"
                                id="karyawan"
                                type="text"
                                role="combobox"
                                aria-autocomplete="list"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-controls="karyawan-options"
                                autocomplete="off"
                                required
                                value="{{ $selectedEmployee ? $selectedEmployee->employee_id . ' · ' . $selectedEmployee->first_name . ' ' . $selectedEmployee->last_name : '' }}"
                                data-employee-search
                            >

                            <div class="employee-combobox__dropdown" data-employee-dropdown hidden>
                                <ul
                                    class="employee-combobox__options"
                                    id="karyawan-options"
                                    role="listbox"
                                    data-employee-options
                                >
                                    @foreach ($employees as $emp)
                                        <li
                                            class="employee-combobox__option"
                                            id="karyawan-option-{{ $loop->index }}"
                                            role="option"
                                            aria-selected="{{ $selectedEmployee && $selectedEmployee->user_talenta_id == $emp->user_talenta_id ? 'true' : 'false' }}"
                                            tabindex="-1"
                                            data-value="{{ $emp->user_talenta_id }}"
                                            data-search="{{ $emp->employee_id }} {{ $emp->first_name }} {{ $emp->last_name }}"
                                        >
                                            {{ $emp->employee_id }} · {{ $emp->first_name }} {{ $emp->last_name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="employee-combobox__empty" data-employee-empty role="status" hidden>
                                    Tidak ada karyawan yang cocok.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="field-group">
                            <label class="field-label" for="periode">Periode</label>

                            <select
                                class="select"
                                id="periode"
                                name="periode"
                                required
                            >
                                <option value="monthly" @selected(old('periode', 'monthly') === 'monthly')>Bulanan</option>
                                <option value="quarterly" @selected(old('periode') === 'quarterly')>Kuartalan</option>
                                <option value="semester" @selected(old('periode') === 'semester')>Semester</option>
                                <option value="annual" @selected(old('periode') === 'annual')>Tahunan</option>
                            </select>
                        </div>

                        <div class="field-group">
                            <label class="field-label" for="range">Rentang</label>

                            <select
                                class="select"
                                id="range"
                                name="range"
                                required
                            >
                                <option value="januari" @selected(old('range') === 'januari')>Januari</option>
                                <option value="februari" @selected(old('range') === 'februari')>Februari</option>
                                <option value="maret" @selected(old('range') === 'maret')>Maret</option>
                                <option value="april" @selected(old('range') === 'april')>April</option>
                                <option value="mei" @selected(old('range') === 'mei')>Mei</option>
                                <option value="juni" @selected(old('range') === 'juni')>Juni</option>
                                <option value="juli" @selected(old('range') === 'juli')>Juli</option>
                                <option value="agustus" @selected(old('range') === 'agustus')>Agustus</option>
                                <option value="september" @selected(old('range') === 'september')>September</option>
                                <option value="oktober" @selected(old('range') === 'oktober')>Oktober</option>
                                <option value="november" @selected(old('range') === 'november')>November</option>
                                <option value="desember" @selected(old('range') === 'desember')>Desember</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Tampilkan laporan</button>
                    <a class="button button--line" href="{{ route('absensi.evaluasi') }}">Evaluasi personal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
