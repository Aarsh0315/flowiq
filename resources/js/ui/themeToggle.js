const preferenceKey = 'flowiq-theme';

export function getActiveTheme() {
    return document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
}

export function applyTheme(theme) {
    const root = document.documentElement;
    const dark = theme === 'dark';
    const changed = root.dataset.theme !== theme;
    root.dataset.theme = theme;
    root.classList.toggle('dark', dark);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(dark));
    });

    if (changed) {
        window.dispatchEvent(new CustomEvent('flowiq:theme-changed', { detail: { theme } }));
    }
}

export function initThemeToggle() {
    applyTheme(getActiveTheme());
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const theme = getActiveTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(theme);
            try {
                localStorage.setItem(preferenceKey, theme);
            } catch {
                // The current page can still switch themes with storage disabled.
            }
        });
    });
}
