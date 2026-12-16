@extends('layouts.app')

@section('title', 'Rekap UMUT')

@section('content')
    <x-page-heading
        eyebrow="Administrasi kehadiran"
        title="Rekap uang makan & transport."
        description="Pilih perusahaan dan periode untuk menghitung UMUT dari catatan kehadiran."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Periode perhitungan</h2>

                <p>Nilai dihitung dari hari hadir dan aturan UMUT yang berlaku.</p>
            </div>
        </div>

        <div class="panel-body">
            <form action="{{ route('umut.rekap') }}" method="POST">
                @csrf

                <div class="form-grid form-grid--three">
                    <div class="field-group">
                        <label class="field-label" for="pt">Perusahaan</label>

                        <select class="select" name="pt" id="pt" required>
                            <option value="">Pilih perusahaan</option>
                            <option value="danpac">Danpac</option>
                            <option value="rtp">RTP</option>
                            <option value="smi">SMI</option>
                            <option value="smid">SMID</option>
                            <option value="all">Danpac Group</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="tahun">Tahun</label>

                        <select
                            class="select"
                            name="tahun"
                            id="tahun"
                            data-year-select
                            required
                        >
                            <option value="{{ now()->year }}">{{ now()->year }}</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="bulan">Bulan</label>

                        <select class="select" name="bulan" id="bulan" required>
                            <option value="">Pilih bulan</option>
                            <option value="januari">Januari</option>
                            <option value="februari">Februari</option>
                            <option value="maret">Maret</option>
                            <option value="april">April</option>
                            <option value="mei">Mei</option>
                            <option value="juni">Juni</option>
                            <option value="juli">Juli</option>
                            <option value="agustus">Agustus</option>
                            <option value="september">September</option>
                            <option value="oktober">Oktober</option>
                            <option value="november">November</option>
                            <option value="desember">Desember</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Hitung rekap UMUT</button>
                </div>
            </form>
        </div>
    </section>
@endsection