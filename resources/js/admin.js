import {
    createIcons,
    Activity,
    AlertCircle,
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    Boxes,
    Calendar,
    Check,
    CheckCircle2,
    Clock,
    Copy,
    ExternalLink,
    Eye,
    EyeOff,
    Inbox,
    Layers,
    LayoutDashboard,
    Lock,
    LogOut,
    Mail,
    Menu,
    Moon,
    PanelLeftClose,
    PanelLeftOpen,
    Settings,
    ShieldCheck,
    Sparkles,
    Sun,
    Terminal,
    User,
    UserCheck,
    UserPlus,
    Users,
    X,
    Zap,
} from 'lucide';

const ADMIN_ICONS = {
    Activity,
    AlertCircle,
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    Boxes,
    Calendar,
    Check,
    CheckCircle2,
    Clock,
    Copy,
    ExternalLink,
    Eye,
    EyeOff,
    Inbox,
    Layers,
    LayoutDashboard,
    Lock,
    LogOut,
    Mail,
    Menu,
    Moon,
    PanelLeftClose,
    PanelLeftOpen,
    Settings,
    ShieldCheck,
    Sparkles,
    Sun,
    Terminal,
    User,
    UserCheck,
    UserPlus,
    Users,
    X,
    Zap,
};

const THEME_STORAGE_KEY = 'flowiq-admin-theme';
const SIDEBAR_STORAGE_KEY = 'flowiq-admin-sidebar';

function initAdminIcons() {
    createIcons({
        icons: ADMIN_ICONS,
        attrs: {
            'stroke-width': 1.8,
            'aria-hidden': 'true',
        },
    });
}

function getCurrentTheme() {
    return document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
}

function applyAdminTheme(theme) {
    const root = document.documentElement;
    const isDark = theme === 'dark';
    root.dataset.theme = isDark ? 'dark' : 'light';
    root.classList.toggle('dark', isDark);

    document.querySelectorAll('[data-admin-theme-toggle]').forEach((btn) => {
        btn.setAttribute('aria-pressed', String(isDark));
        btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    });
}

function initAdminThemeToggle() {
    applyAdminTheme(getCurrentTheme());

    document.querySelectorAll('[data-admin-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
            applyAdminTheme(nextTheme);
            try {
                localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
            } catch {
                // Storage unavailable; session state still updates in DOM.
            }
        });
    });
}

function initSidebarControls() {
    const root = document.documentElement;
    const collapseButtons = document.querySelectorAll('[data-sidebar-collapse-toggle]');
    const mobileOpenButtons = document.querySelectorAll('[data-mobile-sidebar-open-btn]');
    const mobileCloseButtons = document.querySelectorAll('[data-mobile-sidebar-close-btn]');
    const backdrop = document.querySelector('[data-mobile-sidebar-backdrop]');

    const syncCollapseAria = () => {
        const isCollapsed = root.dataset.sidebarCollapsed === 'true';
        collapseButtons.forEach((btn) => {
            btn.setAttribute('aria-expanded', String(!isCollapsed));
            btn.setAttribute('title', isCollapsed ? 'Expand sidebar' : 'Collapse sidebar');
        });
    };

    syncCollapseAria();

    collapseButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextCollapsed = root.dataset.sidebarCollapsed !== 'true';
            root.dataset.sidebarCollapsed = String(nextCollapsed);
            syncCollapseAria();
            try {
                localStorage.setItem(SIDEBAR_STORAGE_KEY, nextCollapsed ? 'collapsed' : 'expanded');
            } catch {
                // Ignore storage write errors.
            }
        });
    });

    const closeMobileSidebar = () => {
        delete root.dataset.mobileSidebarOpen;
        document.body.style.overflow = '';
        if (backdrop) {
            backdrop.classList.add('hidden');
        }
        mobileOpenButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
    };

    const openMobileSidebar = () => {
        root.dataset.mobileSidebarOpen = 'true';
        document.body.style.overflow = 'hidden';
        if (backdrop) {
            backdrop.classList.remove('hidden');
        }
        mobileOpenButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));
    };

    mobileOpenButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (root.dataset.mobileSidebarOpen === 'true') {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        });
    });

    mobileCloseButtons.forEach((btn) => btn.addEventListener('click', closeMobileSidebar));
    if (backdrop) {
        backdrop.addEventListener('click', closeMobileSidebar);
    }

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.dataset.mobileSidebarOpen === 'true') {
            closeMobileSidebar();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024 && root.dataset.mobileSidebarOpen === 'true') {
            closeMobileSidebar();
        }
    });
}

function initPasswordVisibilityToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        const targetId = btn.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        btn.addEventListener('click', () => {
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            btn.setAttribute('aria-pressed', String(!showing));

            const showIcon = btn.querySelector('[data-pw-icon="show"]');
            const hideIcon = btn.querySelector('[data-pw-icon="hide"]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', !showing);
                hideIcon.classList.toggle('hidden', showing);
            }
        });
    });
}

function initDashboardInteractions() {
    // Notifications popover
    const notifTrigger = document.querySelector('[data-notifications-toggle]');
    const notifPanel = document.querySelector('[data-notifications-panel]');

    if (notifTrigger && notifPanel) {
        const closeNotif = () => {
            notifPanel.classList.add('hidden');
            notifTrigger.setAttribute('aria-expanded', 'false');
        };

        notifTrigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = notifPanel.classList.contains('hidden');
            notifPanel.classList.toggle('hidden', !isHidden);
            notifTrigger.setAttribute('aria-expanded', String(isHidden));
        });

        document.addEventListener('click', (event) => {
            if (!notifPanel.contains(event.target) && !notifTrigger.contains(event.target)) {
                closeNotif();
            }
        });

        window.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeNotif();
            }
        });
    }

    // Period switcher on zero-state Enquiry Activity Chart
    const periodButtons = document.querySelectorAll('[data-chart-period]');
    const periodCaption = document.querySelector('[data-chart-period-label]');
    if (periodButtons.length > 0) {
        periodButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-chart-period');
                periodButtons.forEach((peer) => {
                    const active = peer === btn;
                    peer.setAttribute('aria-pressed', String(active));
                    peer.classList.toggle('bg-[var(--admin-ink)]', active);
                    peer.classList.toggle('text-[var(--admin-bg)]', active);
                    peer.classList.toggle('text-[var(--admin-muted)]', !active);
                });
                if (periodCaption) {
                    periodCaption.textContent = selected === '30d' ? 'Last 30 days · 0 enquiries' : 'Last 7 days · 0 enquiries';
                }
            });
        });
    }

    // Copy CLI command helper
    document.querySelectorAll('[data-copy-command]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const cmd = btn.getAttribute('data-copy-command') || '';
            const labelEl = btn.querySelector('[data-copy-label]');
            try {
                await navigator.clipboard.writeText(cmd);
                if (labelEl) {
                    const original = labelEl.textContent;
                    labelEl.textContent = 'Copied';
                    setTimeout(() => {
                        labelEl.textContent = original;
                    }, 1800);
                }
            } catch {
                // Clipboard unavailable in restricted contexts; command text remains selectable.
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAdminIcons();
    initAdminThemeToggle();
    initSidebarControls();
    initPasswordVisibilityToggles();
    initDashboardInteractions();
});
