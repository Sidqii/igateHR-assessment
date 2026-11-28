@extends('layouts.app')

@section('title', 'Ubah nominal UMUT')

@section('content')
    <x-page-heading
        eyebrow="Administrasi kehadiran"
        title="Ubah nominal UMUT."
        description="Perbarui uang makan dan transport untuk karyawan ini."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>{{ $umut->first_name }} {{ $umut->last_name }}</h2>

                <p>ID karyawan {{ $umut->employee_id }}</p>
            </div>
        </div>

        <div class="panel-body">
            <form action="{{ route('umut.update', $umut->id) }}" method="POST">
                @csrf

                @method('PUT')

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="meal">Uang makan per hari</label>

                        <input
                            class="field"
                            type="number"
                            name="meal"
                            id="meal"
                            min="0"
                            step="1"
                            value="{{ old('meal', $umut->meal) }}"
                        >
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="transport">Uang transport per hari</label>

                        <input
                            class="field"
                            type="number"
                            name="transport"
                            id="transport"
                            min="0" step="1"
                            value="{{ old('transport', $umut->transport) }}"
                        >
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </section>
@endsection