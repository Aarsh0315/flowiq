const STORAGE_KEY = 'flowiq-theme';
const DARK_THEME = 'dark';
const LIGHT_THEME = 'light';

/**
 * Resolves the active theme ('dark' by default per FlowIQ brand identity,
 * unless the user explicitly persisted 'light' or 'dark').
 */
export function getActiveTheme() {
    const htmlTheme = document.documentElement.getAttribute('data-theme');
    if (htmlTheme === LIGHT_THEME || htmlTheme === DARK_THEME) {
        return htmlTheme;
    }

    try {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored === LIGHT_THEME || stored === DARK_THEME) {
            return stored;
        }
    } catch {
        // Ignore storage errors in restricted environments
    }

    return DARK_THEME;
}

/**
 * Applies the selected theme to <html>, updates all toggle buttons' ARIA states,
 * persists to localStorage, and dispatches a custom event for Three.js / canvas listeners.
 */
export function applyTheme(theme, persist = true) {
    const normalized = theme === LIGHT_THEME ? LIGHT_THEME : DARK_THEME;
    const root = document.documentElement;

    root.setAttribute('data-theme', normalized);
    root.classList.toggle('dark', normalized === DARK_THEME);
    root.classList.toggle('light', normalized === LIGHT_THEME);

    if (persist) {
        try {
            localStorage.setItem(STORAGE_KEY, normalized);
        } catch {
            // Ignore storage restrictions
        }
    }

    const toggles = document.querySelectorAll('[data-theme-toggle]');
    toggles.forEach((btn) => {
        const isLight = normalized === LIGHT_THEME;
        btn.setAttribute('aria-pressed', String(isLight));
        btn.setAttribute(
            'aria-label',
            isLight ? 'Switch to dark theme' : 'Switch to light theme'
        );

        const darkIcon = btn.querySelector('[data-theme-icon="dark"]');
        const lightIcon = btn.querySelector('[data-theme-icon="light"]');
        const labelEl = btn.querySelector('[data-theme-label]');

        if (darkIcon && lightIcon) {
            // In dark theme, show Sun icon to switch to light; in light theme, show Moon icon to switch to dark
            darkIcon.classList.toggle('hidden', !isLight);
            lightIcon.classList.toggle('hidden', isLight);
        }

        if (labelEl) {
            labelEl.textContent = isLight ? 'Light' : 'Dark';
        }
    });

    window.dispatchEvent(
        new CustomEvent('flowiq:theme-changed', {
            detail: { theme: normalized },
        })
    );
}

/**
 * Initializes all theme toggle controls on the page.
 */
export function initThemeToggle() {
    const currentTheme = getActiveTheme();
    applyTheme(currentTheme, false);

    const toggles = document.querySelectorAll('[data-theme-toggle]');
    toggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = getActiveTheme() === DARK_THEME ? LIGHT_THEME : DARK_THEME;
            applyTheme(nextTheme, true);
        });
    });
}
