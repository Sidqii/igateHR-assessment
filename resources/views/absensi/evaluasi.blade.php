@extends('layout')

@section('konten')
    <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
        <div class="border-b-2 border-gray-200 mx-2 mb-5">
            <h2 class="text-xl font-semibold uppercase text-gray-800 p-2">Evaluasi Karyawan</h2>
        </div>
        <form action="{{ route('absensi.list') }}" method="POST" class="p-2">
            @csrf
            <div class="grid gap-6 mb-2 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="karyawan"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Karyawan</label>
                    <select id="karyawan" name="karyawan"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        required>
                        <option disabled>Pilih Karyawan</option>
                        <option value="{{ auth()->user()->user_talenta_id }}" selected>
                            {{ auth()->user()->employee_id }} - {{ auth()->user()->first_name }}
                            {{ auth()->user()->last_name }}
                        </option>
                        @foreach ($users as $emp)
                            <option value={{ $emp->user_talenta_id }}>
                                {{ $emp->employee_id }} - {{ $emp->first_name }} {{ $emp->last_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="periode" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Periode
                    </label>
                    <input type="hidden" name="periode" value="range_tgl">
                    <div id="date-range-picker" date-rangepicker class="flex items-center">
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input id="datepicker-range-start" name="tgl_awal" type="text"
                                class="block w-full ps-9 pe-3 py-2.5 bg-gray-50 border border-gray-300 text-heading text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 shadow-xs placeholder:text-body"
                                placeholder="Tanggal awal">
                        </div>
                        <span class="mx-4 text-body">to</span>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input id="datepicker-range-end" name="tgl_akhir" type="text"
                                class="block w-full ps-9 pe-3 py-2.5 bg-gray-50 border border-gray-300 text-heading text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 shadow-xs placeholder:text-body"
                                placeholder="Tanggal akhir">
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit"
                class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
        </form>
    </div>
@endsection
