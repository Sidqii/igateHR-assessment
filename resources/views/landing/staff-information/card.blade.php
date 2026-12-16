<section class="staff-information-card" aria-label="Informasi karyawan">
    <dl class="staff-information-card__list">
        <div class="staff-information-card__item">
            <span class="staff-information-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="7" width="18" height="13" rx="2" />
                    <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2" />
                </svg>
            </span>
            <div class="staff-information-card__content">
                <dt>Jabatan</dt>
                <dd>{{ filled($profile['job_position'] ?? null) ? $profile['job_position'] : 'Belum tersedia' }}</dd>
            </div>
        </div>

        <div class="staff-information-card__item">
            <span class="staff-information-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M11 21v-3h2v3" />
                </svg>
            </span>
            <div class="staff-information-card__content">
                <dt>Organisasi</dt>
                <dd>{{ filled($profile['organization_name'] ?? null) ? $profile['organization_name'] : 'Belum tersedia' }}</dd>
            </div>
        </div>

        <div class="staff-information-card__item">
            <span class="staff-information-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="m3 7 9 6 9-6" />
                </svg>
            </span>
            <div class="staff-information-card__content">
                <dt>Email</dt>
                <dd>{{ filled($profile['email'] ?? null) ? $profile['email'] : 'Belum tersedia' }}</dd>
            </div>
        </div>
    </dl>
</section>
