@extends('layout')

@section('konten')
    <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
        <div class="border-b-2 border-gray-200 mx-2 mb-5">
            <h2 class="text-xl font-semibold uppercase text-gray-800 p-2">Evaluasi Divisi Karyawan</h2>
        </div>
        <form action="{{ route('absensi.hasil-div') }}" method="POST" class="p-2">
            @csrf
            <div class="mb-2">
                <div class="md:grid md:grid-cols-2 md:gap-2">
                    @php
                        $user = auth()->user();
                        $isUser = $user->role === 'user';
                        $isGA = $user->job_position === 'GENERAL AFFAIRS MANAGER';
                        $isAdmin = in_array($user->role, ['superadmin', 'admin']);
                        $isPtDisabled = $isUser && !$isGA; // kunci PT jika user biasa dan GA Manager

                        $divCount = isset($availableDiv) ? count($availableDiv) : 0;

                        $isDivDisabled = $isUser && !$isGA && $divCount <= 1;

                    @endphp
                    <div>
                        <label for="pt" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">PT</label>
                        <select name="pt" id="pt"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            {{ $isPtDisabled ? 'disabled' : '' }}>
                            <option value="">-- Pilih PT --</option>
                            @if (!$isPtDisabled || $pt == 'danpac' || $isGA)
                                <option value="danpac" {{ $pt == 'danpac' ? 'selected' : '' }}>Danpac</option>
                            @endif

                            @if (!$isPtDisabled || $isGA || $pt == 'smi')
                                <option value="smi" {{ $pt == 'smi' ? 'selected' : '' }}>SMI</option>
                            @endif

                            @if (!$isGA)
                                @if (!$isPtDisabled || $pt == 'rtp')
                                    <option value="rtp" {{ $pt == 'rtp' ? 'selected' : '' }}>RTP</option>
                                @endif
                                @if (!$isPtDisabled || $pt == 'smid')
                                    <option value="smid" {{ $pt == 'smid' ? 'selected' : '' }}>SMID</option>
                                @endif
                            @endif
                        </select>

                        @if ($isPtDisabled)
                            <input type="hidden" name="pt" id="pt_hidden" value="{{ $pt }}">
                        @endif
                    </div>
                    <div>
                        <label for="divisi"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Divisi</label>

                        <select name="divisi" id="divisi"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg mb-4 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            {{ $isDivDisabled ? 'disabled' : '' }}>
                            @if (!$isDivDisabled || $isGA)
                                <option value="">-- Pilih Divisi --</option>
                            @endif

                            @if (isset($availableDiv))
                                @foreach ($availableDiv as $div)
                                    <option value="{{ $div['id'] }}">{{ $div['name'] }}</option>
                                @endforeach
                            @endif
                        </select>
                        {{-- Jika hanya cuma 1 divisi tambahkan input hidden agar nilai tetap terkirim --}}
                        @if ($isDivDisabled && $divCount > 0)
                            <input type="hidden" name="divisi" value="{{ $availableDiv[0]['id'] ?? '' }}">
                        @endif

                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="karyawan"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Karyawan</label>
                    <div class="border border-gray-200 p-2 rounded-lg mb-2">
                        <div id="karyawan-list" class="grid grid-cols-3 gap-1">
                        </div>
                    </div>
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
            <button id="btnSubmitEvDivisi" type="submit"
                class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
        </form>
    </div>
@endsection

@section('jsDivKaryawan')
    <script>
        const ptSelect = document.getElementById('pt');
        const divisiSelect = document.getElementById('divisi');
        const karyawanList = document.getElementById('karyawan-list');
        const csrfToken = "{{ csrf_token() }}";

        const USER_ROLE = "{{ auth()->user()->role }}";
        const JOB_POSITION = "{{ auth()->user()->job_position }}";

        // Ambil nilai PT awal (bisa dari select disabled atau hidden input)
        // Jika user biasa, ambil dari value PHP yang di-pass
        const INITIAL_PT = "{{ $pt ?? '' }}";

        // Fungsi fetch Karyawan (Reusable)
        async function fetchKaryawan(ptValue, divisiValue) {
            if (!ptValue || !divisiValue) return;

            karyawanList.innerHTML = '<span class="text-sm text-gray-500 p-2">Loading data karyawan...</span>';

            try {
                const res = await fetch('/evaluasi/karyawan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        pt: ptValue,
                        divisi: divisiValue
                    })
                });
                const data = await res.json();
                renderKaryawan(data);
            } catch (error) {
                karyawanList.innerHTML = '<span class="text-error text-red-500">Gagal memuat data.</span>';
                console.error(error);
            }
        }

        // Fungsi Render HTML
        function renderKaryawan(data) {
            karyawanList.innerHTML = '';
            if (!data || data.length === 0) {
                karyawanList.innerHTML =
                    '<span class="text-sm text-gray-500 col-span-3">Tidak ada karyawan aktif di divisi ini</span>';
                return;
            }

            data.forEach(k => {
                karyawanList.innerHTML += `
                <label class="flex items-center gap-2 text-sm mb-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                    <input type="checkbox" name="karyawan[]"
                        value="${k.user_id}"
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                    <span class="text-gray-900">${k.personal_first_name} ${k.personal_last_name || ''}</span>
                </label>
            `;
            });
        }

        // ==========================================
        // EVENT LISTENERS
        // ==========================================

        // 1. Ganti PT (Hanya untuk Admin/HR yg select PT-nya aktif)
        if (!ptSelect.disabled) {
            ptSelect.addEventListener('change', async function() {
                divisiSelect.innerHTML = '<option value="">Loading...</option>';
                karyawanList.innerHTML = '';

                if (!this.value) return;

                const res = await fetch('/evaluasi/divisi', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        pt: this.value
                    })
                });

                const data = await res.json();
                divisiSelect.innerHTML = '<option value="">-- Pilih Divisi --</option>';
                data.forEach(d => {
                    divisiSelect.innerHTML +=
                        `<option value="${d.employment_organization_id}">${d.employment_organization_name}</option>`;
                });
            });
        }

        // 2. Ganti Divisi (BERLAKU UNTUK SEMUA, termasuk Manager Logistik)
        // Kita tidak membungkus ini dengan 'if not user', karena Manager Logistik perlu trigger ini
        divisiSelect.addEventListener('change', function() {
            // Ambil PT. Jika disabled, ambil valuenya langsung. Jika user biasa, pakai INITIAL_PT
            let currentPt = ptSelect.disabled ? INITIAL_PT : ptSelect.value;
            fetchKaryawan(currentPt, this.value);
        });

        // 3. Auto Load saat halaman dimuat (Untuk User Biasa & Manager Logistik)
        document.addEventListener('DOMContentLoaded', function() {
            // Jika Role User, otomatis load berdasarkan divisi yang terpilih default
            if (USER_ROLE === 'user' && JOB_POSITION !== 'GA MANAGER') {
                const defaultDivisi = divisiSelect.value;
                if (defaultDivisi && INITIAL_PT) {
                    fetchKaryawan(INITIAL_PT, defaultDivisi);
                }
            }
        });

        // Validasi Submit (Sama seperti sebelumnya)
        document.querySelector('form').addEventListener('submit', function(e) {
            const checked = document.querySelectorAll('input[name="karyawan[]"]:checked');
            if (checked.length === 0) {
                e.preventDefault();
                // Pastikan library Swal sudah di-load
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Silakan pilih minimal 1 karyawan',
                        confirmButtonColor: '#2563eb'
                    });
                } else {
                    alert('Silakan pilih minimal 1 karyawan');
                }
            }
        });
    </script>
@endsection
