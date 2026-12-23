
@props(['mobile' => false])

@php
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Navigation Groups
    |--------------------------------------------------------------------------
    */
    $groups = [
        [
            'grouped' => false,
            'links' => [
                [
                    'route' => 'home',
                    'label' => 'Ringkasan',
                    'active' => 'home',
                    'icon' => 'home',
                ],
            ],
        ],
        [
            'grouped' => true,
            'label' => 'AKTIVITAS',
            'links' => [
                [
                    'route' => 'absensi.index',
                    'label' => 'Kehadiran',
                    'active' => 'absensi.index|absensi.list',
                    'icon' => 'calendar',
                ],
                [
                    'route' => 'cuti.index',
                    'label' => 'Cuti',
                    'active' => 'cuti.index',
                    'icon' => 'calendar',
                ],
                [
                    'route' => 'sakit.index',
                    'label' => 'Sakit',
                    'active' => 'sakit.index',
                    'icon' => 'calendar',
                ],
                [
                    'route' => 'unpaid-leave.index',
                    'label' => 'Unpaid Leave',
                    'active' => 'unpaid-leave.index',
                    'icon' => 'calendar',
                ],
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Evaluasi
    |--------------------------------------------------------------------------
    */
    $evaluationLinks = [];

    if ($user->canAccessOrganizationAdminPages()) {
        $evaluationLinks[] = [
            'route' => 'absensi.evaluasi',
            'label' => 'Evaluasi personal',
            'active' => 'absensi.evaluasi',
            'icon' => 'person',
        ];
    }

    if ($user->canAccessDivisionEvaluation()) {
        $evaluationLinks[] = [
            'route' => 'absensi.evaluasi-divisi',
            'label' => 'Evaluasi divisi',
            'active' => 'absensi.evaluasi-divisi|absensi.hasil-div',
            'icon' => 'chart',
        ];
    }

    if (!empty($evaluationLinks)) {
        $groups[] = [
            'grouped' => true,
            'label' => 'EVALUASI',
            'links' => $evaluationLinks,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Manajemen Karyawan
    |--------------------------------------------------------------------------
    */
    if ($user->canAccessOrganizationAdminPages()) {
        $groups[] = [
            'grouped' => true,
            'label' => 'MANAJEMEN',
            'links' => [
                [
                    'route' => 'absen.pilih-pt',
                    'label' => 'Rekap seluruh karyawan',
                    'active' => 'absen.pilih-pt|absen.rekap-karyawan',
                    'icon' => 'document',
                ],
                [
                    'route' => 'karyawan.index',
                    'label' => 'Karyawan',
                    'active' => 'karyawan.index|karyawan.karyawan-performance',
                    'icon' => 'users',
                ],
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Administrasi
        |--------------------------------------------------------------------------
        */
        $groups[] = [
            'grouped' => true,
            'label' => 'ADMINISTRASI',
            'links' => [
                [
                    'route' => 'umut.index',
                    'label' => 'UMUT',
                    'active' => 'umut.index|umut.rekap',
                    'icon' => 'clipboard',
                ],
            ],
        ];
    }
@endphp

<nav
    class="primary-nav"
    aria-label="{{ $mobile ? 'Navigasi seluler' : 'Navigasi utama' }}"
>
    @foreach ($groups as $group)
        {{-- Wrapper tetap digunakan oleh semua menu --}}
        <div class="primary-nav__group">

            {{-- Group Label --}}
            @if ($group['grouped'] ?? false)
                <span class="primary-nav__group-label">
                    {{ $group['label'] }}
                </span>
            @endif

            {{-- Group Links --}}
            @foreach ($group['links'] as $link)
                @php
                    $activeRoutes = explode('|', $link['active']);
                    $isActive = false;

                    foreach ($activeRoutes as $activeRoute) {
                        if (request()->routeIs($activeRoute)) {
                            $isActive = true;
                            break;
                        }
                    }
                @endphp

                <a
                    href="{{ route($link['route']) }}"
                    title="{{ $link['label'] }}"
                    @class(['is-active' => $isActive])
                    @if ($isActive)
                        aria-current="page"
                    @endif
                >
                    <span class="navigation-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            @switch($link['icon'])
                                @case('home')
                                    <path d="m4 10 8-6 8 6v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1zM9 20v-6h6v6" />
                                    @break

                                @case('calendar')
                                    <rect x="4" y="5" width="16" height="15" rx="2" />
                                    <path d="M8 3v4m8-4v4M4 10h16" />
                                    @break

                                @case('chart')
                                    <path d="M4 19V5m0 14h16M8 16v-4m4 4V8m4 8v-7" />
                                    @break

                                @case('document')
                                    <path d="M7 3h7l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6" />
                                    @break

                                @case('users')
                                    <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm7 3a3 3 0 0 1 3 3v1m-3-11a3 3 0 0 1 0 6" />
                                    @break

                                @case('person')
                                    <circle cx="12" cy="8" r="3.5" />
                                    <path d="M5 20a7 7 0 0 1 14 0" />
                                    @break

                                @default
                                    <rect x="5" y="4" width="14" height="17" rx="2" />
                                    <path d="M9 4v-1m6 1v-1M8 10h8m-8 4h8m-8 4h5" />
                            @endswitch
                        </svg>
                    </span>

                    <span class="navigation-label">
                        {{ $link['label'] }}
                    </span>
                </a>
            @endforeach
        </div>
    @endforeach
</nav>