@props(['mobile' => false])

@php
    $isAdmin = in_array(auth()->user()->role, ['admin', 'superadmin'], true);

    $links = [
        ['route' => 'home', 'label' => 'Ringkasan', 'active' => 'home'],
        ['route' => 'absensi.index', 'label' => 'Kehadiran', 'active' => 'absensi.index|absensi.list'],
        ['route' => 'absensi.evaluasi-divisi', 'label' => 'Evaluasi divisi', 'active' => 'absensi.evaluasi-divisi|absensi.hasil-div'],
    ];

    if ($isAdmin) {
        $links[] = ['route' => 'absen.pilih-pt', 'label' => 'Rekap seluruh karyawan', 'active' => 'absen.pilih-pt|absen.rekap-karyawan'];
        $links[] = ['route' => 'karyawan.index', 'label' => 'Karyawan', 'active' => 'karyawan.index|karyawan.karyawan-performance'];
        $links[] = ['route' => 'absensi.evaluasi', 'label' => 'Evaluasi personal', 'active' => 'absensi.evaluasi'];
        $links[] = ['route' => 'umut.index', 'label' => 'UMUT', 'active' => 'umut.index|umut.rekap'];
    }
@endphp

<nav class="primary-nav" aria-label="{{ $mobile ? 'Navigasi seluler' : 'Navigasi utama' }}">
    @foreach ($links as $link)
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
        <a href="{{ route($link['route']) }}" @class(['is-active' => $isActive]) @if ($isActive) aria-current="page" @endif>
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
