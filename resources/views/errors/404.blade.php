<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Halaman tidak ditemukan · I-GATE HR</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="error-page">
    <main class="error-card">
        <p class="error-code">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p>Alamat yang Anda buka tidak tersedia atau sudah berubah.</p>
        <a class="button" href="{{ auth()->check() ? route('home') : route('login') }}">Kembali ke aplikasi</a>
    </main>
</body>

</html>
