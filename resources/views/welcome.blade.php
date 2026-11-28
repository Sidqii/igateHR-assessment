<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>I-GATE HR · Danpac</title>

    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="error-page">
    <main class="error-card">
        <img
            src="{{ asset('img/danpac-logo-blue.png') }}"
            data-theme-logo
            data-logo-light="{{ asset('img/danpac-logo-blue.png') }}"
            data-logo-dark="{{ asset('img/danpac-logo-light.png') }}"
            alt="Danpac Pharma"
            style="width: 170px; margin-bottom: 25px"
        >

        <p class="eyebrow">People operations</p>

        <h1>I-GATE HR</h1>

        <p>Portal internal untuk informasi kehadiran dan administrasi karyawan.</p>

        <a class="button" href="{{ route('login') }}">Masuk ke aplikasi</a>
    </main>
</body>

</html>
