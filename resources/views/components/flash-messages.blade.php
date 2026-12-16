@if (session('success') || session('failed') || session('status') || $errors->any())
    <div class="alert-stack" role="region" aria-label="Notifikasi" aria-live="polite" data-toast-stack>
        @if (session('success'))
            <div class="alert alert--success" role="status" data-toast data-toast-type="success">
                <span>{{ session('success') }}</span>
                <button class="toast-dismiss" type="button" aria-label="Tutup notifikasi" data-toast-dismiss>×</button>
            </div>
        @endif

        @if (session('failed'))
            <div class="alert alert--error" role="alert" data-toast data-toast-type="error" data-toast-persistent>
                <span>{{ session('failed') }}</span>
                <button class="toast-dismiss" type="button" aria-label="Tutup notifikasi" data-toast-dismiss>×</button>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert--success" role="status" data-toast data-toast-type="success">
                {{ match (session('status')) {
                    'passwords.sent' => 'Tautan reset password sudah dikirim ke email Anda.',
                    'passwords.reset' => 'Password berhasil direset. Silakan masuk kembali.',
                    default => session('status'),
                } }}
                <button class="toast-dismiss" type="button" aria-label="Tutup notifikasi" data-toast-dismiss>×</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert--error" role="alert" data-toast data-toast-type="error" data-toast-persistent>
                <strong>Periksa kembali data yang dimasukkan.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button class="toast-dismiss" type="button" aria-label="Tutup notifikasi" data-toast-dismiss>×</button>
            </div>
        @endif
    </div>
@endif
