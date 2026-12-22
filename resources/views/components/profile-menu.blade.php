@props(['mobile' => false])

@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user->first_name ?? 'U', 0, 1));
    $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: 'Pengguna';
    $avatar = $user->avatar ?? null;
@endphp

<div class="profile-menu" data-profile-menu>
    <button
        class="profile-trigger"
        type="button"
        aria-label="Buka menu profil"
        aria-expanded="false"
        aria-controls="profile-menu-{{ $mobile ? 'mobile' : 'desktop' }}"
        data-profile-trigger
    >
        <span class="account-avatar" aria-hidden="true">
            @if ($avatar)
                <img
                    src="{{ $avatar }}"
                    alt=""
                    onerror="this.remove()"
                >
            @endif

            <span class="account-initials">{{ $initial }}</span>
        </span>

        <span class="profile-trigger-copy">
            <strong>{{ $name }}</strong>
            <span>{{ $user->role }}</span>
        </span>

        <svg
            class="profile-chevron"
            viewBox="0 0 16 16"
            aria-hidden="true"
        >
            <path d="m4 6 4 4 4-4" />
        </svg>
    </button>

    <div
        class="profile-dropdown"
        id="profile-menu-{{ $mobile ? 'mobile' : 'desktop' }}"
        hidden
        data-profile-dropdown
    >
        <div class="profile-summary">
            <span class="account-avatar" aria-hidden="true">
                @if ($avatar)
                    <img
                        src="{{ $avatar }}"
                        alt=""
                        onerror="this.remove()"
                    >
                @endif

                <span class="account-initials">{{ $initial }}</span>
            </span>

            <span>
                <strong>{{ $name }}</strong>
                <small>{{ $user->role }}</small>
            </span>
        </div>

        <label class="profile-theme-control" for="profile-theme-{{ $mobile ? 'mobile' : 'desktop' }}">
            <span>Tema tampilan</span>
            <select id="profile-theme-{{ $mobile ? 'mobile' : 'desktop' }}" aria-label="Pilih tema tampilan" data-theme-control>
                <option value="system">Sistem</option>
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>
        </label>

        <div class="profile-divider" aria-hidden="true"></div>

        <a
            class="profile-signout"
            href="{{ url('/logout') }}"
            data-confirm-modal
            data-confirm-title="Keluar dari akun?"
            data-confirm-description="Apakah Anda yakin ingin keluar dari akun I-GATE HR?"
            data-confirm-label="Ya, Keluar"
            data-confirm-loading-label="Sedang keluar..."
        >
            Keluar
        </a>
    </div>
</div>
