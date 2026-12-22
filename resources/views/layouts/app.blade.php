<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000b70">
    <title>@yield('title', 'I-GATE HR') · Danpac</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <script>
        try {
            const savedTheme = localStorage.getItem('igatehr-theme');
            document.documentElement.dataset.theme = ['light', 'dark', 'system'].includes(savedTheme) ? savedTheme : 'system';

            const sidebarState = localStorage.getItem('igatehr-sidebar');
            document.documentElement.dataset.sidebar = sidebarState === 'collapsed' ? 'collapsed' : 'expanded';
        } catch {
            document.documentElement.dataset.theme = 'system';
            document.documentElement.dataset.sidebar = 'expanded';
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')
</head>

<body>
    <div class="site-shell">
        <header class="app-header">
            <div class="header-inner">
                <div class="sidebar-brand-control">
                    <a class="brand" href="{{ route('landing') }}" aria-label="I-GATE HR, halaman utama">
                        <span class="brand-mark" aria-hidden="true">IG</span>

                        <span class="brand-copy">
                            <strong>I-GATE HR</strong>
                            <small>People operations</small>
                        </span>
                    </a>

                    <button
                        class="sidebar-toggle"
                        type="button"
                        aria-label="Ciutkan sidebar"
                        aria-expanded="true"
                        title="Ciutkan sidebar"
                        data-sidebar-toggle
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m14 6-6 6 6 6M9 12h8" />
                        </svg>
                    </button>
                </div>

                <x-navigation />

                <div class="account-area">
                    <x-profile-menu mobile />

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

        <div class="desktop-profile-area">
            <x-profile-menu />
        </div>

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

        <x-confirm-modal />
    </div>

    @yield('scripts')
</body>

</html>
