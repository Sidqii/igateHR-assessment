@extends('layout')

@section('konten')
    <div>
        <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
            <div class="border-b-2 border-gray-200 mx-2 mb-5">
                <h2 class="text-xl font-semibold uppercase text-gray-800 p-2">UMUT</h2>
            </div>
            <form action="{{ route('umut.rekap') }}" method="POST" class="p-2">
                @csrf
                <div>
                    <label for="pt" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">PT</label>
                    <select name="pt" id="pt"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        required>
                        <option value="">-- Pilih PT --</option>
                        <option value="danpac">Danpac</option>
                        <option value="rtp">RTP</option>
                        <option value="smi">SMI</option>
                        <option value="smid">SMID</option>
                        <option value="all">Danpac Group</option>
                    </select>
                </div>
                <div class="md:grid md:grid-cols-2 md:gap-2">

                    <div>
                        <label for="tahun"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tahun</label>
                        <select name="tahun" id="tahun"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required></select>
                    </div>

                    <div>
                        <label for="bulan"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bulan</label>
                        <select name="bulan" id="bulan"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                            <option value="">-- Pilih Bulan --</option>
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
                            <option value="Desember">Desember</option>
                        </select>
                    </div>
                </div>
                <button type="submit"
                    class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
            </form>
        </div>
    </div>
@endsection
