@extends('layouts.auth')

@section('title', 'Lupa kata sandi')

@section('content')
    <p class="eyebrow">Pemulihan akun</p>

    <h2>Atur ulang kata sandi.</h2>

    <p class="auth-subtitle">Kami akan mengirimkan tautan pemulihan ke email kantor Anda.</p>

    <form
        class="auth-form"
        method="POST"
        action="{{ route('password.email') }}"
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
                autocomplete="email"
                placeholder="nama@danpac.com" required autofocus
            >

            @error('email')

            <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <button class="button button--wide" type="submit">Kirim tautan pemulihan</button>
    </form>
    <p class="auth-footer">
        <a class="auth-inline-link" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </p>
@endsection