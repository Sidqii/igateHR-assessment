export function setupToasts() {
    const durations = { success: 4000, info: 5000, warning: 8000, error: 8000 };

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeButton = toast.querySelector('[data-toast-dismiss]');
        const isPersistent = toast.hasAttribute('data-toast-persistent');
        const duration = durations[toast.dataset.toastType] || durations.info;
        let timer;
        let remaining = duration;
        let startedAt = 0;

        const dismiss = () => {
            if (toast.dataset.dismissed === 'true') return;
            toast.dataset.dismissed = 'true';
            window.clearTimeout(timer);
            toast.classList.add('is-dismissing');
            window.setTimeout(() => toast.remove(), 180);
        };

        const pause = () => {
            if (isPersistent || !startedAt) return;
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
            startedAt = 0;
            window.clearTimeout(timer);
        };

        const resume = () => {
            if (isPersistent || startedAt || toast.dataset.dismissed === 'true') return;
            startedAt = Date.now();
            timer = window.setTimeout(dismiss, remaining);
        };

        closeButton?.addEventListener('click', dismiss);
        toast.addEventListener('pointerenter', pause);
        toast.addEventListener('pointerleave', resume);
        toast.addEventListener('focusin', pause);
        toast.addEventListener('focusout', (event) => {
            if (!toast.contains(event.relatedTarget)) resume();
        });
        resume();
    });
}