@extends('layouts.app')

@section('title', 'Rekap UMUT')

@section('content')
    <x-page-heading
        eyebrow="Administrasi kehadiran"
        title="Rekap UMUT {{ strtoupper($pt) }}."
        description="Periode {{ ucwords($bulan) }} {{ $tahun }} · {{ count($rekap) }} karyawan."
    />

    <section class="panel panel--plain">
        <div class="table-tools">
            <div>
                <h2 class="section-title">Ringkasan uang makan &amp; transport</h2>
                <p class="section-intro">Simbol harian: X hadir · T terlambat · S sakit · C cuti.</p>
            </div>

            <div class="button-row">
                <input
                    class="field"
                    id="searchInput"
                    type="search"
                    placeholder="Cari NIK atau nama…"
                    aria-label="Cari karyawan"
                    data-search-target="umut-table"
                >

                <form action="{{ route('export.umut-excel') }}" method="GET" target="_blank">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="pt" value="{{ $pt }}">
                    <button class="button button--green button--small" type="submit">Unduh Excel</button>
                </form>

                <button
                    class="button button--line button--small"
                    type="button"
                    data-export-table="umut-table"
                    data-export-filename="rekap-umut-{{ $pt }}-{{ $tahun }}-{{ $bulan }}.xlsx"
                >
                Ekspor tabel
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table" id="umut-table">
                <thead>
                    <tr>
                        <th rowspan="2" data-sort>No.</th>
                        <th rowspan="2" data-sort>NIK</th>
                        <th rowspan="2" data-sort>Nama</th>
                        <th colspan="{{ $totalHari }}">{{ ucwords($bulan) }} {{ $tahun }}</th>
                        <th colspan="7">Kehadiran</th>
                        <th rowspan="2">Total hadir</th>
                        <th rowspan="2">UM/hari</th>
                        <th rowspan="2">UT/hari</th>
                        <th rowspan="2">Uang makan</th>
                        <th rowspan="2">Uang transport</th>
                        <th rowspan="2">Total UMUT</th>
                        <th rowspan="2">Denda telat</th>
                        <th rowspan="2">Potongan lain</th>
                        <th rowspan="2">UMUT diterima</th>
                        <th rowspan="2">Ubah nilai</th>
                    </tr>
                    <tr>
                        @foreach ($days as $day)
                        <th>{{ $day }}</th>@endforeach
                        <th>X</th>
                        <th>T</th>
                        <th>Z</th>
                        <th>S</th>
                        <th>C</th>
                        <th>PC</th>
                        <th>UC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row['nik'] }}</td>
                            <td>{{ $row['nama'] }}</td>
                            @foreach ($days as $day)
                                @php
                                    $symbol = $row['data'][$day] ?? '';
                                    $dayStyle = $row['styles'][$day] ?? '';
                                    $isHoliday = str_contains($dayStyle, 'bg-red-500');
                                @endphp
                                <td @class(['status-tag--red' => $isHoliday])>{{ $symbol }}</td>
                            @endforeach
                            <td>{{ $row['totalX'] }}</td>
                            <td>{{ $row['totalT'] }}</td>
                            <td>{{ $row['totalZ'] }}</td>
                            <td>{{ $row['totalS'] }}</td>
                            <td>{{ $row['totalC'] }}</td>
                            <td>{{ $row['totalPC'] }}</td>
                            <td>{{ $row['totalUC'] }}</td>
                            <td>{{ $row['totalAll'] }}</td>
                            <td>{{ number_format($row['meal'], 0, '.', ',') }}</td>
                            <td>{{ number_format($row['transport'], 0, '.', ',') }}</td>
                            <td>{{ number_format($row['uang_makan'], 0, '.', ',') }}</td>
                            <td>{{ number_format($row['uang_transport'], 0, '.', ',') }}</td>
                            <td>{{ number_format($row['total_umut'], 0, '.', ',') }}</td>
                            <td>{{ number_format($row['denda_telat'], 0, '.', ',') }}</td>
                            <td>—</td>
                            <td>{{ number_format($row['umut_didapat'], 0, '.', ',') }}</td>
                            <td>
                                <button
                                    class="button button--line button--small"
                                    type="button"
                                    data-umut-edit
                                    data-id="{{ $row['id'] }}"
                                    data-employee-code="{{ $row['nik'] }}"
                                    data-employee-name="{{ $row['nama'] }}"
                                    data-meal="{{ $row['meal'] }}"
                                    data-transport="{{ $row['transport'] }}"
                                >
                                Ubah
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="{{ count($days) + 25 }}">Tidak ada data untuk periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($rekap) > 0)
                    <tfoot>
                        <tr>
                            <td colspan="{{ count($days) + 13 }}">TOTAL</td>
                            <td>{{ number_format($totalAkhir['uang_makan'], 0, '.', ',') }}</td>
                            <td>{{ number_format($totalAkhir['uang_transport'], 0, '.', ',') }}</td>
                            <td>{{ number_format($totalAkhir['total_umut'], 0, '.', ',') }}</td>
                            <td>{{ number_format($totalAkhir['denda_telat'], 0, '.', ',') }}</td>
                            <td>—</td>
                            <td>{{ number_format($totalAkhir['umut_didapat'], 0, '.', ',') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <p class="table-footnote">Nilai UM/hari dan UT/hari dapat diubah untuk karyawan melalui kolom paling kanan.</p>
    </section>

    <dialog class="panel umut-dialog" data-umut-dialog>
        <div class="panel-header">
            <div>
                <p class="eyebrow">Pengaturan nominal</p>
                <h2>Ubah nilai UMUT</h2>
                <p><span data-employee-code></span> · <span data-employee-name></span></p>
            </div>

            <button
                class="button button--line button--small"
                type="button"
                data-dialog-close
                aria-label="Tutup"
            >
            Tutup
            </button>
        </div>

        <div class="panel-body">
            <form method="POST" data-update-base="{{ url('/umut') }}">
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
                        >
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="transport">Uang transport per hari</label>

                        <input
                            class="field"
                            type="number"
                            name="transport"
                            id="transport"
                            min="0"
                            step="1"
                        >
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Simpan nominal</button>

                    <button class="button button--line" type="button" data-dialog-close>Batal</button>
                </div>
            </form>
        </div>
    </dialog>
@endsection