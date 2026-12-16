@extends('layouts.app')

@section('title', 'Evaluasi divisi')

@section('content')
    <x-page-heading
        eyebrow="Evaluasi organisasi"
        title="Bandingkan kehadiran dalam tim."
        description="Pilih perusahaan, divisi, dan karyawan untuk menyiapkan evaluasi dalam rentang tanggal."
    />

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Atur evaluasi</h2>
                <p>Daftar karyawan menyesuaikan perusahaan dan divisi yang dipilih.</p>
            </div>
        </div>
        <div class="panel-body">
            @php
                $isAdmin = in_array(auth()->user()->role, ['admin', 'superadmin'], true);
                $canChooseCompany = $isAdmin || auth()->user()->job_position === 'GA MANAGER';
            @endphp

            <form
                action="{{ route('absensi.hasil-div') }}"
                method="POST"
                data-division-form data-division-url="{{ url('/evaluasi/divisi') }}"
                data-employee-url="{{ url('/evaluasi/karyawan') }}"
                data-auto-load="{{ $canChooseCompany ? 'false' : 'true' }}">

                @csrf

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="pt">Perusahaan</label>

                        @if ($canChooseCompany)
                            <select
                                class="select"
                                name="pt"
                                id="pt"
                                required
                            >
                                <option value="">Pilih perusahaan</option>
                                <option value="danpac">Danpac</option>
                                <option value="rtp">RTP</option>
                                <option value="smi">SMI</option>
                                <option value="smid">SMID</option>
                            </select>
                        @else
                            <input
                                type="hidden"
                                name="pt"
                                id="pt"
                                value="{{ $pt }}"
                            >

                            <input
                                class="field"
                                type="text"
                                value="{{ strtoupper($pt ?? '') }}"
                                aria-label="Perusahaan"
                                disabled
                            >
                        @endif
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="divisi">Divisi</label>

                        <select
                            class="select"
                            name="divisi"
                            id="divisi"
                            required
                            @disabled(!$canChooseCompany && count($availableDiv) === 0)
                        >
                            <option value="">Pilih divisi</option>

                            @foreach ($availableDiv as $division)
                                <option value="{{ $division['id'] }}">{{ $division['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="eyebrow-rule">Karyawan</div>

                <div class="selection-summary">
                    <label class="checkbox-control">
                        <input type="checkbox" data-select-all> Pilih semua yang tampil
                    </label>

                    <span data-selection-count>0 karyawan dipilih</span>
                </div>

                <div class="check-grid" data-employee-list>
                    <p class="text-muted text-small">Pilih perusahaan dan divisi untuk melihat daftar karyawan.</p>
                </div>

                <p class="alert alert--error" data-form-message hidden></p>

                <input type="hidden" name="periode" value="range_tgl">

                <div class="eyebrow-rule">Rentang tanggal</div>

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

                <div class="form-actions">
                    <button class="button" type="submit">Buat evaluasi tim</button>
                </div>
            </form>
        </div>
    </section>
@endsection
