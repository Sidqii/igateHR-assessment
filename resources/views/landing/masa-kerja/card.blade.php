<section class="employment-card" aria-labelledby="employment-card-title">
    <div class="employment-card__content">
        <header class="employment-card__header">
            <span class="employment-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3.5" y="5" width="17" height="16" rx="2.5" />
                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h.01M12 13h.01M16 13h.01M8 17h.01M12 17h.01" />
                </svg>
            </span>

            <h2 id="employment-card-title" style="font-size: 20px;">Masa Kerja</h2>
        </header>

        <p class="employment-card__intro">
            Kamu telah bersama <span class="employment-card__org-name">DANPAC</span> selama
        </p>

        <p class="employment-card__duration">{{ $profile['employment_duration'] }}</p>
    </div>
</section>
