/**
 * FlowIQ Responsive Navigation, Dropdowns, Mobile Drawer & Interactive Section Preview Dock
 */
export function initNavigation() {
    const header = document.querySelector('[data-navbar]');
    const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileClose = document.querySelector('[data-mobile-menu-close]');
    const mobileDrawer = document.querySelector('[data-mobile-drawer]');
    const mobileBackdrop = document.querySelector('[data-mobile-backdrop]');
    const dropdownTriggers = document.querySelectorAll('[data-dropdown-trigger]');
    const mobileAccordions = document.querySelectorAll('[data-mobile-accordion-trigger]');

    // Sticky header elevation on scroll
    const updateHeaderScroll = () => {
        if (!header) return;
        const scrolled = window.scrollY > 12;
        header.classList.toggle('shadow-lg', scrolled);
    };
    updateHeaderScroll();
    window.addEventListener('scroll', updateHeaderScroll, { passive: true });

    // Desktop accessible dropdown controls
    const closeAllDropdowns = (exceptId = null) => {
        dropdownTriggers.forEach((trigger) => {
            const targetId = trigger.getAttribute('data-dropdown-trigger');
            if (targetId === exceptId) return;
            const panel = document.getElementById(targetId);
            const chevron = trigger.querySelector('[data-dropdown-chevron]');
            trigger.setAttribute('aria-expanded', 'false');
            if (panel) {
                panel.classList.add('hidden');
            }
            if (chevron) {
                chevron.classList.remove('rotate-180');
            }
        });
    };

    dropdownTriggers.forEach((trigger) => {
        const targetId = trigger.getAttribute('data-dropdown-trigger');
        const panel = document.getElementById(targetId);
        const chevron = trigger.querySelector('[data-dropdown-chevron]');

        if (!panel) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            closeAllDropdowns(targetId);
            trigger.setAttribute('aria-expanded', String(!isOpen));
            panel.classList.toggle('hidden', isOpen);
            if (chevron) {
                chevron.classList.toggle('rotate-180', !isOpen);
            }
        });
    });

    // Mobile drawer controls
    const setMobileDrawerOpen = (open) => {
        if (!mobileDrawer || !mobileToggle) return;
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobileDrawer.classList.toggle('hidden', !open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        document.body.classList.toggle('overflow-hidden', open);

        const openIcon = mobileToggle.querySelector('[data-menu-icon="open"]');
        const closeIcon = mobileToggle.querySelector('[data-menu-icon="close"]');
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);
        }
    };

    const desktopViewport = window.matchMedia('(min-width: 768px)');
    desktopViewport.addEventListener('change', ({ matches }) => {
        if (matches) setMobileDrawerOpen(false);
        else closeAllDropdowns();
    });

    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
            setMobileDrawerOpen(!isOpen);
        });
    }

    if (mobileClose) {
        mobileClose.addEventListener('click', () => setMobileDrawerOpen(false));
    }

    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', () => setMobileDrawerOpen(false));
    }

    // Mobile drawer sub-accordions
    mobileAccordions.forEach((btn) => {
        const panelId = btn.getAttribute('data-mobile-accordion-trigger');
        const panel = document.getElementById(panelId);
        const chevron = btn.querySelector('[data-accordion-chevron]');
        if (!panel) return;

        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            panel.classList.toggle('hidden', expanded);
            if (chevron) {
                chevron.classList.toggle('rotate-180', !expanded);
            }
        });
    });

    // Close mobile drawer when clicking any anchor link inside it
    if (mobileDrawer) {
        mobileDrawer.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', () => {
                setMobileDrawerOpen(false);
            });
        });
    }

    // Close dropdowns on outside click or Escape key
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-dropdown-container]')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            const openDropdown = Array.from(dropdownTriggers).find(
                (trigger) => trigger.getAttribute('aria-expanded') === 'true'
            );
            const isDrawerOpen = mobileToggle?.getAttribute('aria-expanded') === 'true';
            closeAllDropdowns();
            setMobileDrawerOpen(false);

            if (isDrawerOpen) mobileToggle.focus();
            else openDropdown?.focus();
        }
    });

    // Optional URL query parameter triggers for deterministic UI testing (?menu=open, ?dropdown=services)
    const params = new URLSearchParams(window.location.search);
    if (params.get('menu') === 'open') {
        setMobileDrawerOpen(true);
    }
    if (params.get('dropdown') === 'services') {
        const servicesBtn = document.querySelector('[data-dropdown-trigger="nav-services-dropdown"]');
        const servicesPanel = document.getElementById('nav-services-dropdown');
        if (servicesBtn && servicesPanel) {
            servicesBtn.setAttribute('aria-expanded', 'true');
            servicesPanel.classList.remove('hidden');
        }
    }

    // Interactive Hero Telemetry / Architecture Tab Switcher
    // Allows navigation links and CTAs in Milestone 1 to highlight live architectural focus states
    const focusTriggers = document.querySelectorAll('[data-architecture-focus]');
    const focusTitleEl = document.querySelector('[data-telemetry-focus-title]');
    const focusDescEl = document.querySelector('[data-telemetry-focus-desc]');
    const focusTagEl = document.querySelector('[data-telemetry-focus-tag]');

    const focusMetadata = {
        solutions: {
            tag: 'Solutions Architecture',
            title: 'Connected Enterprise Workflows & Custom Platforms',
            desc: 'Technology-independent orchestration connecting ERPs, CRMs, internal databases, and AI agents into one resilient digital backbone.',
        },
        services: {
            tag: 'Proposed Service Catalogue (Preview)',
            title: '10 Specialized Engineering & Automation Verticals',
            desc: 'Spanning AI Agents, Process & Workflow Automation, RPA, API Integrations, Custom Software Development, and Cloud Infrastructure.',
        },
        industries: {
            tag: 'Cross-Industry Adaptability',
            title: 'Tailored Digital Transformation for 8 Core Sectors',
            desc: 'Custom operational workflows designed for Healthcare, Real Estate, E-commerce, Education, Retail, Hospitality, Professional Services, and SMBs.',
        },
        about: {
            tag: 'FlowIQ Technologies',
            title: 'Intelligence in Motion · Vendor-Agnostic Engineering',
            desc: 'Built on architectural clarity, responsible AI, and long-term maintainability—never locked into a single automation vendor.',
        },
        resources: {
            tag: 'Technical Blueprints & Demos',
            title: 'Simulated Reference Architectures & System Guides',
            desc: 'Explore internal demonstration workflows and technical integration patterns engineered by FlowIQ Technologies.',
        },
        consultation: {
            tag: 'Discovery & Architecture Review',
            title: 'Schedule a Technical Automation & Software Assessment',
            desc: 'Discuss your operational bottlenecks, integration requirements, and custom software roadmap with FlowIQ architects.',
        },
    };

    focusTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const key = trigger.getAttribute('data-architecture-focus');
            const info = focusMetadata[key];
            closeAllDropdowns();

            if (info && focusTitleEl && focusDescEl && focusTagEl) {
                focusTagEl.textContent = info.tag;
                focusTitleEl.textContent = info.title;
                focusDescEl.textContent = info.desc;
            }

            // Update active pill indicator if matching pill exists
            document.querySelectorAll('[data-telemetry-pill]').forEach((pill) => {
                const isMatch = pill.getAttribute('data-telemetry-pill') === key;
                pill.setAttribute('aria-selected', String(isMatch));
                pill.classList.toggle('border-[#22D3EE]', isMatch);
                pill.classList.toggle('bg-[#22D3EE]/10', isMatch);
            });
        });
    });
}
