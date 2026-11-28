@if (session('success') || session('failed') || session('status') || $errors->any())
    <div class="alert-stack" role="status" aria-live="polite">
        @if (session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif

        @if (session('failed'))
            <div class="alert alert--error">{{ session('failed') }}</div>
        @endif

        @if (session('status'))
            <div class="alert alert--success">
                {{ match (session('status')) {
                    'passwords.sent' => 'Tautan reset password sudah dikirim ke email Anda.',
                    'passwords.reset' => 'Password berhasil direset. Silakan masuk kembali.',
                    default => session('status'),
                } }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert--error">
                <strong>Periksa kembali data yang dimasukkan.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
