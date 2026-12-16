<section class="quote-card" aria-label="Kutipan motivasi">
    <div class="quote-card__content">
        <span class="quote-card__mark" aria-hidden="true">“</span>

        <blockquote class="quote-card__text">{{ $quote['quote'] ?? 'Belum ada judul' }}</blockquote>

        <div class="quote-card__author">
            <span class="quote-card__rule" aria-hidden="true"></span>

            <p>{{ $quote['author'] ?? '' }}</p>
        </div>
    </div>
</section>