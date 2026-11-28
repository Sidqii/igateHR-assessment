@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <p class="eyebrow">Akses karyawan</p>

    <h2>Selamat datang kembali.</h2>

    <p class="auth-subtitle">Masuk untuk melanjutkan ke ruang kerja I-GATE HR.</p>

    <form
        class="auth-form"
        method="POST"
        action="{{ url('/login') }}"
        data-login-form
    >
        @csrf

        <div class="field-group">
            <label class="field-label" for="email">Email kantor</label>

            <input
                class="field"
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                autocomplete="username"
                placeholder="nama@danpac.com"
                required
                autofocus
            >
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field-group">
            <label class="field-label" for="password">Kata sandi</label>

            <input
                class="field"
                type="password"
                name="password"
                id="password"
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                require
                >
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="auth-options">
            <label class="checkbox-control" for="remember">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    @checked(old('remember'))
                >
                Ingat saya
            </label>

            <a class="auth-inline-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>

        <button class="button button--wide" type="submit" data-login-submit>
            <span class="button-spinner" aria-hidden="true"></span>
            <span data-login-label>Masuk ke I-GATE HR</span>
        </button>
    </form>

    <p class="auth-footer">Gunakan akun perusahaan yang terdaftar.</p>
@endsection
