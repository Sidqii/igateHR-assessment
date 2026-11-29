export function setupLoginForms() {
    document.querySelectorAll('[data-login-form]').forEach((form) => {
        const submitButton = form.querySelector('[data-login-submit]');
        const label = form.querySelector('[data-login-label]');
        if (!submitButton || !label) return;

        const resetSubmittingState = () => {
            form.dataset.submitting = 'false';
            form.removeAttribute('aria-busy');
            submitButton.disabled = false;
            submitButton.classList.remove('is-loading');
            label.textContent = 'Masuk ke I-GATE HR';
        };

        form.addEventListener('submit', (event) => {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');
            submitButton.disabled = true;
            submitButton.classList.add('is-loading');
            label.textContent = 'Sedang masuk...';
        });

        window.addEventListener('pageshow', resetSubmittingState);
    });
}