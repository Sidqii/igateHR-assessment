<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sesi berakhir · I-GATE HR</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="error-page">
    <main class="error-card">
        <p class="error-code">419</p>
        <h1>Sesi Anda berakhir</h1>
        <p>Masuk kembali untuk melanjutkan pekerjaan di I-GATE HR.</p>
        <a class="button" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </main>
</body>

</html>
