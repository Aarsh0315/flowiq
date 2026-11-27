const DARK_THEME = 'dark';

/**
 * FlowIQ uses a refined Dark-Only design system (#10101C / #FF6D5A).
 * Reusable theme helpers remain available internally for Three.js scene modules.
 */
export function getActiveTheme() {
    return DARK_THEME;
}

export function applyTheme() {
    const root = document.documentElement;
    root.setAttribute('data-theme', DARK_THEME);
    root.classList.add('dark');
    root.classList.remove('light');

    try {
        localStorage.removeItem('flowiq-theme');
    } catch {
        // Ignore storage restrictions
    }
}

export function initThemeToggle() {
    applyTheme();
}
