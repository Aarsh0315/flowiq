const STORAGE_KEY = 'flowiq-theme';
const LIGHT_THEME = 'light';
const DARK_THEME = 'dark';

/**
 * Resolves the active theme.
 * Light theme (#FFFFFF / #F8FAFC) is the default unless the user explicitly persisted 'dark'.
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
        // Ignore storage errors
    }

    return LIGHT_THEME;
}

/**
 * Applies the selected theme to <html>, updates toggle button ARIA states,
 * persists to localStorage, and notifies the Three.js hero scene.
 */
export function applyTheme(theme, persist = true) {
    const normalized = theme === DARK_THEME ? DARK_THEME : LIGHT_THEME;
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
        const isDark = normalized === DARK_THEME;
        btn.setAttribute('aria-pressed', String(isDark));
        btn.setAttribute(
            'aria-label',
            isDark ? 'Switch to light theme' : 'Switch to dark theme'
        );

        const darkIcon = btn.querySelector('[data-theme-icon="dark"]');
        const lightIcon = btn.querySelector('[data-theme-icon="light"]');
        const labelEl = btn.querySelector('[data-theme-label]');

        if (darkIcon && lightIcon) {
            // Show Moon icon when in Light mode (to switch to Dark), Sun icon when in Dark mode
            darkIcon.classList.toggle('hidden', isDark);
            lightIcon.classList.toggle('hidden', !isDark);
        }

        if (labelEl) {
            labelEl.textContent = isDark ? 'Dark' : 'Light';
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
            const nextTheme = getActiveTheme() === LIGHT_THEME ? DARK_THEME : LIGHT_THEME;
            applyTheme(nextTheme, true);
        });
    });
}
