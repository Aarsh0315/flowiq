import {
    createIcons,
    Activity,
    AlertCircle,
    Archive,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    Boxes,
    Building2,
    Calendar,
    Check,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Clock,
    Copy,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    FileText,
    Inbox,
    Layers,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MailOpen,
    Menu,
    Moon,
    MoreHorizontal,
    PanelLeftClose,
    PanelLeftOpen,
    RotateCcw,
    Search,
    Settings,
    ShieldCheck,
    SlidersHorizontal,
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
    Archive,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    Boxes,
    Building2,
    Calendar,
    Check,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Clock,
    Copy,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    FileText,
    Inbox,
    Layers,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MailOpen,
    Menu,
    Moon,
    MoreHorizontal,
    PanelLeftClose,
    PanelLeftOpen,
    RotateCcw,
    Search,
    Settings,
    ShieldCheck,
    SlidersHorizontal,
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

    const sidebar = document.querySelector('.admin-sidebar');
    const workspace = document.querySelector('.admin-main-wrapper');
    const desktop = window.matchMedia('(min-width: 1024px)');
    let lastMobileTrigger = null;

    const closeMobileSidebar = () => {
        delete root.dataset.mobileSidebarOpen;
        document.body.style.overflow = '';
        backdrop?.classList.add('hidden');
        mobileOpenButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
        if (workspace) workspace.inert = false;
        if (sidebar) sidebar.inert = !desktop.matches;
        if (!desktop.matches) lastMobileTrigger?.focus();
        lastMobileTrigger = null;
    };

    const openMobileSidebar = (trigger) => {
        lastMobileTrigger = trigger;
        root.dataset.mobileSidebarOpen = 'true';
        document.body.style.overflow = 'hidden';
        backdrop?.classList.remove('hidden');
        mobileOpenButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));
        if (sidebar) sidebar.inert = false;
        if (workspace) workspace.inert = true;
        mobileCloseButtons[0]?.focus();
    };

    mobileOpenButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (root.dataset.mobileSidebarOpen === 'true') {
                closeMobileSidebar();
            } else {
                openMobileSidebar(btn);
            }
        });
    });

    mobileCloseButtons.forEach((btn) => btn.addEventListener('click', closeMobileSidebar));
    backdrop?.addEventListener('click', closeMobileSidebar);

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.dataset.mobileSidebarOpen === 'true') {
            closeMobileSidebar();
        }
    });

    desktop.addEventListener('change', closeMobileSidebar);
    closeMobileSidebar();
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

    // Period switcher on Enquiry Activity Chart (7D vs 30D)
    const periodButtons = document.querySelectorAll('[data-chart-period]');
    const periodCaption = document.querySelector('[data-chart-period-label]');
    const legendCount = document.querySelector('[data-chart-legend-count]');
    const legendDemoCount = document.querySelector('[data-chart-legend-demos]');
    const chartPanels = document.querySelectorAll('[data-chart-panel]');

    if (periodButtons.length > 0) {
        periodButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-chart-period') || '7d';
                const total = btn.getAttribute('data-period-total') || '0';
                const demosTotal = btn.getAttribute('data-period-demos') || '0';

                periodButtons.forEach((peer) => {
                    const active = peer === btn;
                    peer.setAttribute('aria-pressed', String(active));
                    peer.classList.toggle('bg-[var(--admin-ink)]', active);
                    peer.classList.toggle('text-[var(--admin-bg)]', active);
                    peer.classList.toggle('text-[var(--admin-muted)]', !active);
                });

                chartPanels.forEach((panel) => {
                    const match = panel.getAttribute('data-chart-panel') === selected;
                    panel.classList.toggle('hidden', !match);
                });

                if (periodCaption) {
                    const noun = Number(total) === 1 ? 'enquiry' : 'enquiries';
                    periodCaption.textContent = selected === '30d'
                        ? `Last 30 days · ${total} ${noun}`
                        : `Last 7 days · ${total} ${noun}`;
                }

                if (legendCount) {
                    legendCount.textContent = `Enquiries (${total})`;
                }

                if (legendDemoCount) {
                    legendDemoCount.textContent = `Demo Requests (${demosTotal})`;
                }
            });
        });
    }

    // Copy CLI / text helper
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
                // Clipboard unavailable in restricted contexts.
            }
        });
    });
}

function initActionMenusAndConfirmDialog() {
    // Responsive row action dropdown menus
    const menuTriggers = Array.from(document.querySelectorAll('[data-action-menu-toggle]'));

    const closeAllMenus = () => {
        document.querySelectorAll('[data-action-menu]').forEach((menu) => menu.classList.add('hidden'));
        menuTriggers.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
    };

    menuTriggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const targetId = trigger.getAttribute('data-action-menu-toggle');
            const menu = targetId ? document.getElementById(targetId) : null;
            if (!menu) return;

            const wasHidden = menu.classList.contains('hidden');
            closeAllMenus();
            if (wasHidden) {
                menu.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-action-menu]')) {
            closeAllMenus();
        }
    });

    // Confirmation dialog for Archive / Restore actions
    const modal = document.querySelector('[data-admin-confirm-modal]');
    if (!modal) return;

    const titleEl = modal.querySelector('[data-confirm-modal-title]');
    const messageEl = modal.querySelector('[data-confirm-modal-message]');
    const cancelBtn = modal.querySelector('[data-confirm-modal-cancel]');
    const acceptBtn = modal.querySelector('[data-confirm-modal-accept]');
    const backdrop = modal.querySelector('[data-admin-confirm-backdrop]');
    const shell = document.querySelector('.admin-shell');

    let pendingForm = null;
    let lastTrigger = null;

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (shell) shell.inert = false;
        pendingForm = null;
        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    };

    document.querySelectorAll('[data-confirm-form]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            closeAllMenus();

            const formId = trigger.getAttribute('data-confirm-form');
            const targetForm = formId ? document.getElementById(formId) : null;
            if (!targetForm || !targetForm.reportValidity()) return;

            pendingForm = targetForm;
            lastTrigger = trigger.closest('[data-action-menu]')?.querySelector('[data-action-menu-trigger]') ?? trigger;

            if (titleEl) {
                titleEl.textContent = trigger.getAttribute('data-confirm-title') || 'Confirm action';
            }
            if (messageEl) {
                messageEl.textContent = trigger.getAttribute('data-confirm-message') || 'Are you sure you want to proceed?';
            }
            if (acceptBtn) {
                acceptBtn.textContent = trigger.getAttribute('data-confirm-action') || 'Confirm';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (shell) shell.inert = true;
            acceptBtn?.focus();
        });
    });

    cancelBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);

    acceptBtn?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.submit();
        }
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Tab' && !modal.classList.contains('hidden')) {
            event.preventDefault();
            (document.activeElement === acceptBtn ? cancelBtn : acceptBtn)?.focus();
        }
        if (event.key === 'Escape') {
            closeAllMenus();
            if (!modal.classList.contains('hidden')) {
                closeModal();
            }
        }
    });
}

function initLeadStageForms() {
    document.querySelectorAll('[data-lead-stage-form]').forEach((form) => {
        const stage = form.querySelector('[data-lead-stage-select]');
        const reason = form.querySelector('[data-lead-lost-reason]');
        const field = reason.querySelector('textarea');

        function updateReason() {
            const lost = stage.value === 'lost';
            reason.hidden = !lost;
            field.required = lost;
        }

        stage.addEventListener('change', updateReason);
        updateReason();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAdminIcons();
    initLeadStageForms();
    initAdminThemeToggle();
    initSidebarControls();
    initPasswordVisibilityToggles();
    initDashboardInteractions();
    initActionMenusAndConfirmDialog();
});
