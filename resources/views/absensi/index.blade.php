@extends('layout')

@section('konten')
    <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
        <div class="border-b-2 border-gray-200 mx-2 mb-5">
            <h2 class="text-xl font-semibold uppercase text-gray-800 p-2">Absensi</h2>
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
                        @foreach ($emp_approval as $emp)
                            <option value={{ $emp->user_talenta_id }}>
                                {{ $emp->employee_id }} - {{ $emp->first_name }} {{ $emp->last_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="md:grid md:grid-cols-2 md:gap-2">
                    <div>
                        <label for="periode"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Periode</label>
                        <select id="periode" name="periode"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                            <option selected disabled>Pilih Periode</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="semester">Semester</option>
                            <option value="annual">Annual</option>
                        </select>
                    </div>
                    <div>
                        <label for="range-absen"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Range</label>
                        <select id="range-absen" name="range"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit"
                class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
        </form>
    </div>
@endsection
