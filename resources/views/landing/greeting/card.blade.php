<section class="welcome-panel" aria-label="Sapaan dan informasi profil">
    <p class="eyebrow">I-GATE HR · Ruang personal</p>

    <h2>Selamat Datang,</h2>

    <h2>{{ $profile['first_name'] }} {{ $profile['last_name'] }}</h2>

    <p>
        {{ $profile['job_position'] ?? 'Selamat datang kembali' }}
        @if (!empty($profile['organization_name']))
            · {{ $profile['organization_name'] }}
        @endif
    </p>

    <span class="welcome-date">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
</section>
