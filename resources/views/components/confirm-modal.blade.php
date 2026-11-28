<dialog
    class="confirm-dialog"
    aria-modal="true"
    aria-labelledby="confirm-dialog-title"
    aria-describedby="confirm-dialog-description"
    data-confirm-dialog
>
    <div class="confirm-dialog-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M4 12h11M20 4v16" />
        </svg>
    </div>

    <div class="confirm-dialog-copy">
        <h2 id="confirm-dialog-title" data-confirm-title>Keluar dari akun?</h2>
        <p id="confirm-dialog-description" data-confirm-description>Apakah Anda yakin ingin keluar dari akun I-GATE HR?</p>
    </div>

    <div class="confirm-dialog-actions">
        <button class="button button--line" type="button" data-confirm-cancel>Batal</button>
        <button class="button button--danger" type="button" data-confirm-accept>
            <span class="button-spinner" aria-hidden="true"></span>
            <span data-confirm-label>Ya, Keluar</span>
        </button>
    </div>
</dialog>
