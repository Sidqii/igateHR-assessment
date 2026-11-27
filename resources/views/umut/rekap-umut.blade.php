@extends('layout')
@section('konten')
    <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
        <div
            class="flex flex-col md:flex-row items-start md:items-center justify-between rounded-lg bg-gray-50 px-4 py-3 border border-gray-200 mb-4">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">REKAP UMUT {{ strtoupper($pt) }}</h3>
                <p class="text-sm text-gray-600">Periode: {{ $tahun }} - {{ ucwords($bulan) }}</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4">
            <form action="{{ route('export.umut-excel') }}" method="get" target="_blank">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="pt" value="{{ $pt }}">
                <button
                    class="inline-flex items-center mt-2 mb-4 p-2 text-white text-sm text-center rounded-lg bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300"
                    type="submit">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2" />
                    </svg>
                    Export Excel
                </button>
            </form>

            <!-- Search input -->
            <div class="relative mt-2 md:mt-0">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="text" id="searchInput"
                    class="block w-64 p-2 pl-9 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Cari nama atau NIK...">
            </div>
        </div>
        <div class="relative rounded-sm shadow-sm border bg-white">
            <div class="overflow-x-auto overflow-y-auto max-h-[70vh]">
                <table class="min-w-[1400px] w-full text-xs border-collapse">
                    {{-- Header Baris 1: judul kolom --}}
                    <thead class="text-[11px] bg-gray-200 z-30">
                        <tr class="border-b bg-gray-200">
                            <th class="w-10 px-2 py-2 text-center sticky left-0 top-0 bg-gray-200 z-[60] border-x"
                                rowspan="2">
                                No
                            </th>
                            <th class="w-28 px-2 py-2 text-center sticky left-[40px] top-0 bg-gray-200 z-[60] border-x"
                                rowspan="2">
                                NIK</th>
                            <th class="w-56 px-2 py-2 text-center sticky left-[120px] top-0 bg-gray-200 z-[62] border-r after:content[''] after:absolute after:top-0 after:right-0 after:h-full after:w-[1px] after:bg-gray-300 after:shadow-md after:pointer-events-none"
                                rowspan="2">
                                Nama</th>
                            <th class="px-1 py-2 text-center sticky top-0 bg-gray-200 z-50 border-x"
                                colspan="{{ $totalHari }}">
                                Bulan :
                                {{ ucwords($bulan) }} {{ $tahun }}</th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" colspan="7">ABSEN
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Total
                                Hadir Kerja
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">UM/day
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">UT/day
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Uang
                                Makan</th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Uang
                                Transport
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Total
                                UMUT</th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Denda
                                Telat</th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">Potongan
                                Lainnya
                            </th>
                            <th class="sticky top-0 bg-gray-200 z-50 px-2 py-2 text-center border-x" rowspan="2">UMUT
                                Didapat</th>
                        </tr>
                        <tr class="bg-gray-200 border-b">
                            @foreach ($days as $d)
                                <th
                                    class="sticky top-[31px] bg-gray-200 z-41 px-1 py-2 text-center border-x {{ $headerStyles[$d] ?? 'text-black' }}">
                                    {{ $d }}
                                </th>
                            @endforeach
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">X</th>
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">T</th>
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">Z</th>
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">S</th>
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">C</th>
                            <th class="sticky top-[31px] bg-gray-200 z-40 px-1 py-2 text-center border-x">PC</th>
                            <th class="sticky top-[31px] bg-gray-200 z-42 px-1 py-2 text-center border-x">UC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekap as $no => $r)
                            <tr class="bg-white dark:bg-gray-900 border-b hover:bg-gray-200">
                                <td class="px-2 py-2 text-center border-x sticky left-0 z-40 bg-white">{{ $no + 1 }}
                                </td>
                                <td class="px-2 py-2 text-start border-x sticky left-[40px] z-40 bg-white">
                                    <button data-modal-target="updateModalUmut" data-modal-toggle="updateModalUmut"
                                        class="hover:text-blue-500 hover:underline" data-id="{{ $r['id'] }}"
                                        data-userid="{{ $r['user_id'] }}" data-employeeid="{{ $r['nik'] }}"
                                        data-name="{{ $r['nama'] }}" data-meal="{{ $r['meal'] }}"
                                        data-transport="{{ $r['transport'] }}">{{ $r['nik'] }}</button>
                                </td>
                                <td
                                    class="px-2 py-2 text-start border-x sticky left-[120px] z-40 bg-white after:content-[''] after:absolute after:top-0 after:right-0 after:h-full after:w-[6px] after:shadow-[4px_0_6px_-2px_rgba(0,0,0,0.25)] after:pointer-events-none">
                                    {{ $r['nama'] }}
                                </td>

                                @foreach ($days as $d)
                                    <td class="px-1 py-1 text-center border-x {{ $r['styles'][$d] ?? '' }}">
                                        {{ $r['data'][$d] ?? null }}
                                    </td>
                                @endforeach

                                <td class="px-2 py-2 text-center border-x">{{ $r['totalX'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalT'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalZ'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalS'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalC'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalPC'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalUC'] }}</td>
                                <td class="px-2 py-2 text-center border-x">{{ $r['totalAll'] }}</td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['meal'], 0, '.', ',') }} <!-- UM per hari -->
                                </td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['transport'], 0, '.', ',') }} <!-- UT per hari -->
                                </td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['uang_makan'], 0, '.', ',') }} <!-- Uang Makan -->
                                </td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['uang_transport'], 0, '.', ',') }}
                                    <!-- Uang Transport -->
                                </td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['total_umut'], 0, '.', ',') }}
                                    <!-- Total UMUT -->
                                </td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['denda_telat'], 0, '.', ',') }} <!-- Denda Telat -->
                                </td>
                                <td class="px-2 py-2 text-end border-x"></td>
                                <td class="px-2 py-2 text-end border-x">
                                    {{ number_format($r['umut_didapat'], 0, '.', ',') }}
                                    <!-- UMUT Didapat -->
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="{{ count($days) + 13 }}" class="px-2 py-2 text-start font-semibold border-x">
                                TOTAL</td>
                            <td class="px-2 py-2 text-end border-x">
                                {{ number_format($totalAkhir['uang_makan'], 0, '.', ',') }} <!-- Uang Makan -->
                            </td>
                            <td class="px-2 py-2 text-end border-x">
                                {{ number_format($totalAkhir['uang_transport'], 0, '.', ',') }} <!-- Uang Transport -->
                            </td>
                            <td class="px-2 py-2 text-end border-x">
                                {{ number_format($totalAkhir['total_umut'], 0, '.', ',') }} <!-- Total UMUT -->
                            </td>
                            <td class="px-2 py-2 text-end border-x">
                                {{ number_format($totalAkhir['denda_telat'], 0, '.', ',') }} <!-- Denda Telat -->
                            </td>
                            <td class="px-2 py-2 text-end border-x"></td>
                            <td class="px-2 py-2 text-end border-x">
                                {{ number_format($totalAkhir['umut_didapat'], 0, '.', ',') }} <!-- UMUT Didapat -->
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Umut -->
    <div id="updateModalUmut" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <!-- Modal header -->
                <div
                    class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Update Nominal UMUT
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="updateModalUmut">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <form class="p-4 md:p-5" method="POST" id="updateFormUmut">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2">
                            <label for="nik"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIK</label>
                            <input type="text" name="nik" id="nik"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                disabled>
                        </div>
                        <div class="col-span-2">
                            <label for="name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                            <input type="text" name="name" id="name"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                disabled>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label for="meal"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Uang Makan</label>
                            <input type="number" name="meal" id="meal"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="2000">
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label for="transport"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Uang Transport</label>
                            <input type="number" name="transport" id="transport"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="3000">
                        </div>
                    </div>
                    <button type="submit"
                        class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('searchUmut')
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                // ambil isi kolom NIK dan Nama
                const tds = row.querySelectorAll('td');
                const nik = tds[1]?.textContent.toLowerCase() || '';
                const nama = tds[2]?.textContent.toLowerCase() || '';

                if (nik.includes(searchValue) || nama.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endpush

@section('alertumut')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif
@endsection
