@extends('layouts.app')

@section('title', 'Evaluasi personal')

@section('content')
    <x-page-heading
        eyebrow="Evaluasi personal"
        title="Tinjau catatan satu karyawan."
        description="Tentukan karyawan dan rentang tanggal untuk melihat evaluasi kehadiran."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Rentang evaluasi</h2>
                <p>Periode menggunakan tanggal awal dan akhir.</p>
            </div>
        </div>

        <div class="panel-body">
            <form action="{{ route('absensi.list') }}" method="POST">

                @csrf

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="karyawan">Karyawan</label>
                        <select
                            class="select"
                            id="karyawan"
                            name="karyawan"
                            required
                        >
                            <option value="{{ auth()->user()->user_talenta_id }}">
                                {{ auth()->user()->employee_id }} · {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                            </option>

                            @foreach ($users as $emp)
                                <option value="{{ $emp->user_talenta_id }}">{{ $emp->employee_id }} · {{ $emp->first_name }} {{ $emp->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="periode" value="range_tgl">

                    <div class="date-grid">
                        <div class="field-group">
                            <label class="field-label" for="tgl_awal">Tanggal awal</label>

                            <input
                                class="field"
                                type="date"
                                id="tgl_awal"
                                name="tgl_awal"
                                value="{{ old('tgl_awal') }}"
                                required
                            >
                        </div>

                        <div class="field-group">
                            <label class="field-label" for="tgl_akhir">Tanggal akhir</label>

                            <input
                                class="field"
                                type="date"
                                id="tgl_akhir"
                                name="tgl_akhir"
                                value="{{ old('tgl_akhir') }}"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Buat evaluasi</button>

                    <a class="button button--line" href="{{ route('absensi.index') }}">Kembali ke kehadiran</a>
                </div>
            </form>
        </div>
    </section>
@endsection
