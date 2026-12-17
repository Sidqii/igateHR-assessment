<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000b70">
    <title>@yield('title', 'Akun') · I-GATE HR</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <script>
        try {
            const savedTheme = localStorage.getItem('igatehr-theme');
            document.documentElement.dataset.theme = ['light', 'dark', 'system'].includes(savedTheme) ? savedTheme : 'system';
        } catch {
            document.documentElement.dataset.theme = 'system';
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <main class="auth-shell">
        <section class="auth-story" aria-label="Tentang I-GATE HR">
            <div></div>

            {{-- <a class="brand-logo" href="{{ route('login') }}">
                <img
                    src="{{ asset('img/danpac-logo-blue.png') }}"
                    data-theme-logo
                    data-logo-light="{{ asset('img/RGB Danpac Logo 3D Positive.svg') }}"
                    data-logo-dark="{{ asset('img/RGB Danpac Logo 3D Negative.svg') }}"
                    alt="Danpac Pharma"
                >
            </a> --}}

            {{-- <div class="auth-story-copy">
                <p class="eyebrow">Danpac · People operations</p>

                <h1>Kerja tim yang baik dimulai dari informasi yang jelas.</h1>

                <p>I-GATE HR menyatukan informasi kehadiran dan operasional karyawan dalam satu ruang kerja.</p>
            </div> --}}

            <div class="auth-story-foot">Internal workforce platform · {{ date('Y') }}</div>
        </section>

        <section class="auth-panel">
            <label class="theme-control auth-theme-control">
                <span>Tema</span>
                <select aria-label="Pilih tema tampilan" data-theme-control>
                    <option value="system">Sistem</option>
                    <option value="light">Light</option>
                    <option value="dark">Dark</option>
                </select>
            </label>

            <div class="auth-form-wrap">
                <a class="auth-mobile-brand" href="{{ route('login') }}">
                    <img
                        class="brand-logo"
                        src="{{ asset('img/danpac-logo-blue.png') }}"
                        data-theme-logo
                        data-logo-light="{{ asset('img/danpac-logo-blue.png') }}"
                        data-logo-dark="{{ asset('img/danpac-logo-light.png') }}"
                        alt="Danpac Pharma"
                    >
                </a>

                <x-flash-messages />

                @yield('content')
            </div>
        </section>
    </main>
</body>

</html>
