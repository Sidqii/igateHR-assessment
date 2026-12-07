@php
    $user = auth()->user();

    $links = [
        [
            'route' => 'home',
            'label' => 'Ringkasan',
            'description' => 'Lihat ringkasan kehadiran dan cuti',
            'icon' => 'home',
            'tone' => 'cyan',
        ],
        [
            'route' => 'absensi.index',
            'label' => 'Kehadiran',
            'description' => 'Catat kehadiran hari ini',
            'icon' => 'calendar',
            'tone' => 'purple',
        ],
    ];

    if ($user->canAccessDivisionEvaluation()) {
        $links[] = [
            'route' => 'absensi.evaluasi-divisi',
            'label' => 'Evaluasi divisi',
            'description' => 'Lihat hasil evaluasi divisi',
            'icon' => 'chart',
            'tone' => 'green',
        ];
    }

    if ($user->canAccessOrganizationAdminPages()) {
        $links[] = [
            'route' => 'umut.index',
            'label' => 'UMUT',
            'description' => 'Akses informasi UMUT',
            'icon' => 'clipboard',
            'tone' => 'blue',
        ];
    }
@endphp

<section class="quick-access-card" aria-labelledby="quick-access-title">
    <header class="quick-access-card__header">
        <div class="quick-access-card__heading">
            <span class="quick-access-card__heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" />
                </svg>
            </span>
            <h2 id="quick-access-title">Akses Cepat</h2>
        </div>

        <span class="quick-access-card__all" title="Halaman daftar semua fitur belum tersedia">
            Lihat semua fitur
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h12m-5-5 5 5-5 5" />
            </svg>
        </span>
    </header>

    <nav class="quick-access-card__links" aria-label="Akses cepat">
        @foreach ($links as $link)
            <a class="quick-access-card__link" href="{{ route('landing.quick-access', ['route' => $link['route']]) }}">
                <span class="quick-access-card__icon quick-access-card__icon--{{ $link['tone'] }}" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        @switch($link['icon'])
                            @case('home')
                                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z" />
                                @break
                            @case('calendar')
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M7 3v4m10-4v4M3 10h18m-13 4h.01M12 14h.01M16 14h.01M7 17h.01M12 17h.01" />
                                @break
                            @case('document')
                                <path d="M6 3h8l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm8 0v5h5M8 13h8m-8 4h8" />
                                @break
                            @case('users')
                                <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm7 3a3 3 0 0 1 3 3v1m-3-11a3 3 0 0 1 0 6" />
                                @break
                            @case('person')
                                <circle cx="12" cy="8" r="3.5" />
                                <path d="M5 20a7 7 0 0 1 14 0" />
                                @break
                            @case('chart')
                                <path d="M4 19V5m0 14h16M8 16v-4m4 4V8m4 8v-7" />
                                @break
                            @default
                                <rect x="5" y="4" width="14" height="17" rx="2" />
                                <path d="M9 4V3m6 1V3M8 10h8m-8 4h8m-8 4h5" />
                        @endswitch
                    </svg>
                </span>

                <span class="quick-access-card__link-copy">
                    <span class="quick-access-card__link-title">{{ $link['label'] }}</span>
                    <span class="quick-access-card__link-description">{{ $link['description'] }}</span>
                </span>

                <svg class="quick-access-card__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M4 10h12m-5-5 5 5-5 5" />
                </svg>
            </a>
        @endforeach
    </nav>
</section>
