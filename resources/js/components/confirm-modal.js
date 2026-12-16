export function setupConfirmationModal() {
    const dialog = document.querySelector('[data-confirm-dialog]');
    if (!dialog) return;

    const title = dialog.querySelector('[data-confirm-title]');
    const description = dialog.querySelector('[data-confirm-description]');
    const cancelButton = dialog.querySelector('[data-confirm-cancel]');
    const acceptButton = dialog.querySelector('[data-confirm-accept]');
    const acceptLabel = dialog.querySelector('[data-confirm-label]');
    let trigger;
    let isSubmitting = false;

    const closeDialog = () => {
        if (isSubmitting || !dialog.open) return;
        dialog.close();
    };

    const resetDialog = () => {
        isSubmitting = false;
        acceptButton.disabled = false;
        cancelButton.disabled = false;
        acceptButton.classList.remove('is-loading');
    };

    document.querySelectorAll('[data-confirm-modal]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            trigger = link;
            title.textContent = link.dataset.confirmTitle || 'Konfirmasi tindakan';
            description.textContent = link.dataset.confirmDescription || '';
            acceptLabel.textContent = link.dataset.confirmLabel || 'Konfirmasi';
            resetDialog();
            dialog.showModal();
            cancelButton.focus();
        });
    });

    cancelButton.addEventListener('click', closeDialog);
    dialog.addEventListener('cancel', (event) => {
        if (isSubmitting) event.preventDefault();
    });
    dialog.addEventListener('close', () => {
        if (!isSubmitting) trigger?.focus();
    });
    acceptButton.addEventListener('click', () => {
        if (isSubmitting || !trigger) return;
        isSubmitting = true;
        acceptButton.disabled = true;
        cancelButton.disabled = true;
        acceptButton.classList.add('is-loading');
        acceptLabel.textContent = trigger.dataset.confirmLoadingLabel || 'Memproses...';
        window.location.assign(trigger.href);
    });
}