@extends('layouts.auth')

@section('title', 'Atur ulang kata sandi')

@section('content')
    <p class="eyebrow">Pemulihan akun</p>

    <h2>Buat kata sandi baru.</h2>

    <p class="auth-subtitle">Gunakan kata sandi minimal 8 karakter untuk akun Anda.</p>

    <form class="auth-form" method="POST" action="{{ route('password.update') }}">
        @csrf

        <div class="field-group">
            <label class="field-label" for="email">Email kantor</label>

            <input
                class="field"
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required autofocus
            >
            @error('email')

            <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field-group">
            <label class="field-label" for="password">Kata sandi baru</label>

            <input
                class="field"
                type="password"
                name="password"
                id="password"
                autocomplete="new-password"
                minlength="8"
                required
            >
            @error('password')

            <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field-group">
            <label class="field-label" for="password_confirmation">Ulangi kata sandi baru</label>

            <input
                class="field"
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>

        <input type="hidden" name="token" value="{{ $token }}">

        <button class="button button--wide" type="submit">Simpan kata sandi</button>
    </form>

    <p class="auth-footer"><a class="auth-inline-link" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
@endsection