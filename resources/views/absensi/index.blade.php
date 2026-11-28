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

                        <select
                            class="select"
                            id="karyawan"
                            name="karyawan"
                            required
                        >
                            <option
                                value="{{ auth()->user()->user_talenta_id }}"
                                @selected(old('karyawan', auth()->user()->user_talenta_id) == auth()->user()->user_talenta_id)
                            >
                                {{ auth()->user()->employee_id }} · {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                            </option>

                            @foreach ($emp_approval as $emp)
                                <option
                                    value="{{ $emp->user_talenta_id }}"
                                    @selected(old('karyawan') == $emp->user_talenta_id)
                                >
                                    {{ $emp->employee_id }} · {{ $emp->first_name }} {{ $emp->last_name }}
                                </option>
                            @endforeach
                        </select>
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
