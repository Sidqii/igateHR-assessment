<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#252a28">
    <title>@yield('title', 'I-GATE HR') · Danpac</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <script>
        try {
            const savedTheme = localStorage.getItem('igatehr-theme');
            document.documentElement.dataset.theme = ['light', 'dark', 'system'].includes(savedTheme) ? savedTheme : 'system';
        } catch {
            document.documentElement.dataset.theme = 'system';
        }
    </script>
    @vite('resources/js/app.js')
    @yield('head')
</head>

<body>
    <div class="site-shell">
        <header class="app-header">
            <div class="header-inner">
                <a class="brand" href="{{ route('home') }}" aria-label="I-GATE HR, halaman utama">
                    <span class="brand-mark" aria-hidden="true">IG</span>

                    <span class="brand-copy">
                        <strong>I-GATE HR</strong>
                        <small>People operations</small>
                    </span>
                </a>

                <x-navigation />

                <div class="account-area">
                    <label class="theme-control">
                        <span>Tema</span>
                        <select aria-label="Pilih tema tampilan" data-theme-control>
                            <option value="system">Sistem</option>
                            <option value="light">Light</option>
                            <option value="dark">Dark</option>
                        </select>
                    </label>

                    <span class="account-initials" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr(auth()->user()->first_name ?? 'U', 0, 1)) }}
                    </span>

                    <span class="account-copy">
                        <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong>
                        <span>{{ auth()->user()->role }}</span>
                    </span>

                    <a
                        class="signout-link"
                        href="{{ url('/logout') }}"
                        data-confirm="Keluar dari akun I-GATE HR?">
                        Keluar
                    </a>

                    <button
                        class="mobile-nav-toggle"
                        type="button"
                        aria-label="Buka navigasi"
                        aria-controls="mobile-navigation"
                        aria-expanded="false"
                        data-mobile-nav-toggle
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="mobile-nav" id="mobile-navigation" data-mobile-nav>
                <x-navigation mobile />
            </div>
        </header>

        <main class="workspace">
            <div class="workspace-meta">
                <span>Danpac · Human resources</span>

                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            <x-flash-messages />

            @yield('content')
        </main>

        <footer class="site-footer">
            <span>© {{ date('Y') }} PT. Danpac Pharma</span>

            <span>I-GATE HR · Internal people operations</span>
        </footer>
    </div>

    @yield('scripts')
</body>

</html>
