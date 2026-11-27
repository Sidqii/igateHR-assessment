<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IgateHR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <!-- CDN Choices.js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>


</head>

<body>
    <div class="antialiased bg-blue-50 dark:bg-gray-900 min-h-screen">
        <nav
            class="bg-white border-b border-gray-200 px-4 py-2.5 dark:bg-gray-800 dark:border-gray-700 fixed left-0 right-0 top-0 z-50">
            <div class="flex flex-wrap justify-between items-center">
                <div class="flex justify-start items-center">
                    <button data-drawer-target="drawer-navigation" data-drawer-toggle="drawer-navigation"
                        aria-controls="drawer-navigation"
                        class="p-2 mr-2 text-gray-600 rounded-lg cursor-pointer md:hidden hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <svg aria-hidden="true" class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Toggle sidebar</span>
                    </button>
                    <a href="https://www.danpac.co.id" target="_blank"
                        class="hidden md:flex items-center md:justify-between mr-4">
                        <img src="{{ asset('img/danpac-logo-blue.png') }}" class="h-12" alt="Danpac Logo" />
                    </a>

                </div>
                <div class="flex items-center lg:order-2">
                    <div class="hidden md:flex md:mx-2">
                        <span
                            class="block text-sm font-semibold text-gray-900 dark:text-white">{{ auth()->user()->first_name }}
                            {{ auth()->user()->last_name }}</span>
                    </div>

                    <!-- User Menu -->
                    <button type="button"
                        class="flex mx-3 text-sm bg-gray-800 rounded-full md:mr-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="dropdown">
                        <span class="sr-only">Open user menu</span>
                        <img class="w-8 h-8 rounded-full" src="{{ Str::before(auth()->user()->avatar, '?') }}"
                            alt="user photo" />
                    </button>
                    <!-- Dropdown menu -->
                    <div class="hidden z-50 my-4 w-56 text-base list-none bg-white divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600 rounded-xl"
                        id="dropdown">
                        <div class="py-3 px-4">
                            <span
                                class="block text-sm font-semibold text-gray-900 dark:text-white">{{ auth()->user()->first_name }}
                                {{ auth()->user()->last_name }}</span>
                            <span
                                class="block text-sm text-gray-900 truncate dark:text-white">{{ auth()->user()->email }}</span>
                        </div>
                        <ul class="py-1 text-gray-700 dark:text-gray-300" aria-labelledby="dropdown">
                            <li>
                                <a href="#"
                                    class="block py-2 px-4 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-400 dark:hover:text-white">My
                                    profile</a>
                            </li>
                        </ul>
                        <ul class="py-1 text-gray-700 dark:text-gray-300" aria-labelledby="dropdown">
                            <li>
                                <a href="/logout"
                                    class="block py-2 px-4 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                    onclick="return confirm('Anda yakin akan logout?')">Sign
                                    out</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside
            class="fixed top-0 left-0 z-40 w-64 h-screen pt-14 transition-transform -translate-x-full bg-white border-r border-gray-200 md:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
            aria-label="Sidenav" id="drawer-navigation">
            <div class="overflow-y-auto py-5 px-3 h-full bg-white dark:bg-gray-800">
                <div
                    class="flex items-center justify-center my-2 border-b border-gray-200 dark:border-gray-700 md:hidden">
                    <a href="https://danpac.co.id" target="_blank">
                        <img src="{{ asset('img/danpac-logo-blue.png') }}" class="h-12" alt="Danpac Logo" />
                    </a>
                </div>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}"
                            class="flex items-center p-2 text-base font-medium rounded-lg group {{ request()->routeIs('home') ? 'bg-blue-600 text-white dark:bg-blue-700' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            <svg aria-hidden="true"
                                class="w-6 h-6 {{ request()->routeIs('home') ? 'text-white' : 'text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }}"
                                fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                            <span class="ml-3">Overview</span>
                        </a>
                    </li>
                    <li>
                        <button type="button"
                            class="flex items-center p-2 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
                            aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages">
                            <svg aria-hidden="true"
                                class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white"
                                fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="flex-1 ml-3 text-left whitespace-nowrap">Layanan</span>
                            <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        <ul id="dropdown-pages" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('absensi.index') }}"
                                    class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg group {{ request()->routeIs('absensi.*') ? 'bg-blue-600 text-white dark:bg-blue-700' : 'text-gray-900 transition duration-75 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">Absensi</a>
                            </li>
                            @if (
                                    (auth()->user()->organization_name == 'INFORMATION TECHNOLOGY' ||
                                        auth()->user()->organization_name == 'HUMAN RESOURCES' ||
                                        auth()->user()->organization_name == 'HUMAN RESOURCES & INFORMATION TECHNOLOGY' ||
                                        $employee->employment_job_level_id == 70914 ||
                                        $employee->employment_job_level_id == 70915 ||
                                        ($employee->employment_job_level_id == 79413 && $employee->employment_job_level == '1') ||
                                        str_contains($employee->employment_job_position, 'SPV GRAPHIC DESIGN') ||
                                        str_contains($employee->employment_job_position, 'PACKING SPV') ||
                                        str_contains($employee->employment_job_position, 'SPV LOGISTIC SMI') ||
                                        str_contains($employee->employment_job_position, 'SUPERVISOR')) &&
                                    (isset($employee) ? $employee->employment_job_position_id : null) != 1062322
                                )
                                <li>
                                    <a href="/evaluasi-divisi"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Evaluasi
                                        Per Divisi</a>
                                </li>
                            @endif

                            @if (
                                    auth()->user()->organization_name == 'INFORMATION TECHNOLOGY' ||
                                    auth()->user()->organization_name == 'HUMAN RESOURCES' ||
                                    auth()->user()->organization_name == 'HUMAN RESOURCES & INFORMATION TECHNOLOGY'
                                )
                                <li>
                                    <a href="{{ route('umut.index') }}"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">UMUT</a>
                                </li>
                                <li>
                                    <a href="{{ route('absen.pilih-pt') }}"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Absensi
                                        Karyawan</a>
                                </li>
                                <li>
                                    <a href="/evaluasi"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Evaluasi</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Overtime</a>
                                </li>
                                <li>
                                    <a href="/karyawan"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">List
                                        Karyawan</a>
                                </li>
                                <li>
                                    <a href="/karyawan-performance"
                                        class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Employee
                                        Performance</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                </ul>

            </div>
        </aside>

        <main class="p-2 md:ml-64 h-auto pt-20">
            @yield('konten')
        </main>
    </div>

    {{-- Javascript --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>


    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

    <!-- Simple-DataTables Flowbite -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3"></script>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- ApexChart JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Select Absen range annual -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const periodeSelect = document.getElementById("periode");
            const rangeAbsenSelect = document.getElementById("range-absen");

            periodeSelect.addEventListener("change", function () {
                const periode = this.value;
                let options = '<option selected disabled>Pilih Range</option>';

                if (periode === "monthly") {
                    const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
                        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                    ];
                    bulan.forEach(function (b) {
                        options += `<option value="${b.toLowerCase()}">${b}</option>`;
                    });
                } else if (periode === "quarterly") {
                    const quarter = ["Q1", "Q2", "Q3", "Q4"];
                    quarter.forEach(function (q) {
                        options += `<option value="${q.toLowerCase()}">${q}</option>`;
                    });
                } else if (periode === "semester") {
                    options += '<option value="semester1">Semester 1</option>';
                    options += '<option value="semester2">Semester 2</option>';
                } else if (periode === "annual") {
                    const startYear = 2025;
                    const currentYear = new Date().getFullYear();
                    for (let year = startYear; year <= currentYear; year++) {
                        options += `<option value="${year}">${year}</option>`;
                    }
                }

                rangeAbsenSelect.innerHTML = options;
            });
        });
    </script>

    <script>
        const tahunSelect = document.getElementById('tahun');
        const startYear = 2025;
        const currentYear = new Date().getFullYear();
        for (let tahun = startYear; tahun <= currentYear; tahun++) {
            let option = document.createElement("option");
            option.value = tahun;
            option.textContent = tahun;
            tahunSelect.appendChild(option);

            // otomatis pilih tahun sekarang
            if (tahun === currentYear) {
                option.selected = true;
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert untuk login -->
    @if (session('failed'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('failed') }}",
                showConfirmButton: true
            });
        </script>
    @endif

    <!-- SweetAlert untuk Reset Password -->
    @if (session('status'))
        @php
            $status = session('status');
            $pesan = match ($status) {
                'passwords.sent' => 'Tautan reset password sudah dikirim ke email Anda.',
                'passwords.reset' => 'Password Anda berhasil direset. Silakan login kembali.',
                'passwords.user' => 'Email tidak ditemukan.',
                'passwords.token' => 'Token reset password tidak valid atau sudah kadaluarsa.',
                default => 'Terjadi kesalahan, coba lagi.',
            };

            // tentukan icon
            $icon = in_array($status, ['passwords.sent', 'passwords.reset']) ? 'success' : 'error';
        @endphp

        <script>
            Swal.fire({
                icon: '{{ $icon }}',
                title: '{{ $icon === 'success' ? 'Berhasil!' : 'Gagal!' }}',
                text: "{{ $pesan }}",
                timer: {{ $icon === 'success' ? 3000 : 'null' }}, // sukses auto-close, error tidak
                showConfirmButton: {{ $icon === 'success' ? 'false' : 'true' }}
                }).then(() => {
                    // Kalau password berhasil direset → redirect ke login
                    @if ($status === 'passwords.reset')
                        window.location.href = "{{ route('login') }}";
                    @endif
                });
        </script>
    @endif

    @if ($errors->any())
        @php
            $firstError = $errors->first();
            $pesanError = match ($firstError) {
                'validation.min.string' => 'Password minimal 8 karakter.',
                'validation.confirmed' => 'Password dan Confirmation Password harus sama.',
                default => $firstError,
            };
        @endphp

        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ $pesanError }}",
                showConfirmButton: true // user harus klik OK
            });
        </script>
    @endif

    <!-- Javascript Update Modal UMUT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll("[data-modal-target='updateModalUmut']");
            const form = document.getElementById("updateFormUmut");

            // buat URL dasar (tanpa ID)
            let baseUrl = "{{ url('/umut') }}";

            buttons.forEach(btn => {
                btn.addEventListener("click", function () {
                    let id = this.dataset.id;
                    let userid = this.dataset.userid;
                    let nik = this.dataset.employeeid;
                    let name = this.dataset.name;
                    let meal = this.dataset.meal;
                    let transport = this.dataset.transport;

                    document.getElementById("nik").value = nik;
                    document.getElementById("name").value = name;
                    document.getElementById("meal").value = meal;
                    document.getElementById("transport").value = transport;

                    // set action form ke /umut/{id}
                    form.action = `${baseUrl}/${id}`;

                });
            });
        });
    </script>

    @yield('scripts')

    @yield('charts')

    @yield('chartsAbsen')

    @yield('alertumut')

    <!-- Choices.js -->
    <script>
        new Choices('#karyawan', {
            searchPlaceholderValue: 'Cari karyawan...',
            itemSelectText: '', // biar gak ada tulisan "Press to select"
        });
    </script>

    @stack('searchUmut')

    <!-- SheetJS -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    @yield('jsDivKaryawan')

</body>

</html>