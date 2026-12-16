@extends('layouts.app')

@section('title', 'Rekap seluruh karyawan')

@section('content')
    <x-page-heading
        eyebrow="Laporan organisasi"
        title="Rekap absensi seluruh karyawan."
        description="Pilih perusahaan dan rentang tanggal untuk membentuk laporan operasional."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Filter laporan</h2>
                <p>Data diambil dari kehadiran, jadwal, dan cuti karyawan aktif.</p>
            </div>
        </div>

        <div class="panel-body">
            <form action="{{ route('absen.rekap-karyawan') }}" method="POST">
                @csrf

                <input type="hidden" name="periode" value="range_tgl">

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="pt">Perusahaan</label>

                        <select class="select" name="pt" id="pt" required>
                            <option value="">Pilih perusahaan</option>
                            <option value="danpac">Danpac</option><option value="rtp">RTP</option>
                            <option value="smi">SMI</option><option value="smid">SMID</option>
                        </select>
                    </div>

                    <div class="date-grid">
                        <div class="field-group">
                            <label class="field-label" for="tgl_awal">Tanggal awal</label>
                            <input class="field" type="date" id="tgl_awal" name="tgl_awal" required>
                        </div>

                        <div class="field-group">
                            <label class="field-label" for="tgl_akhir">Tanggal akhir</label>
                            <input class="field" type="date" id="tgl_akhir" name="tgl_akhir" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Buat rekap</button>
                </div>
            </form>
        </div>
    </section>
@endsection
