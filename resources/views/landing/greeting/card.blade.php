<section class="welcome-panel" aria-label="Sapaan dan informasi profil">
    <p class="eyebrow">I-GATE HR · Ruang personal</p>

    <br>

    <h2>Selamat datang,</h2>
    <h2 class="welcome-name-title">{{ $profile['first_name'] }} {{ $profile['last_name'] }}</h2>

    <p>
        {{ $profile['job_position'] ?? 'Selamat datang kembali' }}
        @if (!empty($profile['organization_name']))
            · {{ $profile['organization_name'] }}
        @endif
    </p>
</section>
