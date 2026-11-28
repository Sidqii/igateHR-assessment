const preferenceKey = 'igatehr-theme';
const allowedThemes = ['system', 'light', 'dark'];

function setTheme(preference, shouldSave = false) {
    const selected = allowedThemes.includes(preference) ? preference : 'system';
    document.documentElement.dataset.theme = selected;
    document.querySelectorAll('[data-theme-control]').forEach((control) => {
        control.value = selected;
    });
    if (shouldSave) {
        try {
            localStorage.setItem(preferenceKey, selected);
        } catch {
            // Keep the current selection for this page when browser storage is unavailable.
        }
    }
    document.dispatchEvent(new CustomEvent('app:theme-change', { detail: { theme: selected } }));
}

export function initializeTheme() {
    let savedTheme = 'system';
    try {
        savedTheme = localStorage.getItem(preferenceKey) || 'system';
    } catch {
        // Use system theme when browser storage is unavailable.
    }
    setTheme(savedTheme);

    document.querySelectorAll('[data-theme-control]').forEach((control) => {
        control.addEventListener('change', () => setTheme(control.value, true));
    });

    const systemTheme = window.matchMedia?.('(prefers-color-scheme: dark)');
    systemTheme?.addEventListener('change', () => {
        if ((document.documentElement.dataset.theme || 'system') === 'system') {
            document.dispatchEvent(new CustomEvent('app:theme-change', { detail: { theme: 'system' } }));
        }
    });
}
