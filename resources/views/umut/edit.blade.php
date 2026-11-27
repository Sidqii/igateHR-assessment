@extends('layout')
@section('konten')
    <div>
        <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
            <div class="border-b-2 border-gray-200 mx-2 mb-5">
                <h2 class="text-xl font-semibold uppercase text-gray-800 p-2">Edit Nominal UMUT</h2>
            </div>
            <form action="{{ route('umut.update', $umut->id) }}" method="POST" class="p-2">
                @csrf
                @method('PUT')
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="nik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIK</label>
                        <input type="text" name="nik" id="nik"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            value="{{ $umut->employee_id }}" disabled>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="name"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                        <input type="text" name="name" id="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            value="{{ $umut->first_name }} {{ $umut->last_name }}" disabled>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="meal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Uang
                            Makan</label>
                        <input type="number" name="meal" id="meal"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="2000" value="{{ $umut->meal }}">
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="transport" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Uang
                            Transport</label>
                        <input type="number" name="transport" id="transport"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="3000" value="{{ $umut->transport }}">
                    </div>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
            </form>
        </div>
    </div>
@endsection
