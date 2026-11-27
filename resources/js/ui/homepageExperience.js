import { initHeroWorkflow } from './heroWorkflow';

function initTabs(group) {
    const tablist = group.querySelector('[role="tablist"]');
    const tabs = [...tablist.querySelectorAll('[role="tab"]')];

    const next = group.querySelector('[data-workflow-next]');
    const announcement = group.querySelector('[data-workflow-announcement]');

    function activate(selected) {
        tabs.forEach((tab) => {
            const panel = document.getElementById(tab.getAttribute('aria-controls'));
            const active = tab === selected;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            panel.hidden = !active;
        });
        group.dispatchEvent(new Event('flowiq:tab-change'));
        if (announcement) announcement.textContent = `${selected.textContent.trim()} workflow`;
    }

    if (next) {
        next.hidden = false;
        next.addEventListener('click', () => {
            const index = tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true');
            activate(tabs[(index + 1) % tabs.length]);
        });
    }

    tablist.addEventListener('click', (event) => {
        const tab = event.target.closest('[role="tab"]');
        if (tab) activate(tab);
    });

    tablist.addEventListener('keydown', (event) => {
        const tab = event.target.closest('[role="tab"]');
        if (!tab) return;

        const index = tabs.indexOf(tab);
        const nextIndex = {
            ArrowLeft: (index + tabs.length - 1) % tabs.length,
            ArrowRight: (index + 1) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        }[event.key];
        if (nextIndex === undefined) return;

        event.preventDefault();
        activate(tabs[nextIndex]);
        tabs[nextIndex].focus();
    });
}

export function initHomepageExperience() {
    document.querySelectorAll('[data-tab-group]').forEach(initTabs);
    document.querySelectorAll('[data-workflow]').forEach(initHeroWorkflow);

    const strip = document.querySelector('[data-use-case-strip]');
    if (strip) {
        const button = document.querySelector('[data-use-case-motion]');
        button.hidden = false;
        strip.classList.add('is-ready');
        button.addEventListener('click', () => {
            const paused = strip.classList.toggle('is-paused');
            button.textContent = paused ? 'Resume animation' : 'Pause animation';
        });
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(([entry]) => {
                strip.classList.toggle('is-offscreen', !entry.isIntersecting);
            });
            observer.observe(strip);
        }
    }

    const animated = document.querySelectorAll('[data-viewport-motion]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(({ target, isIntersecting }) => {
                if (isIntersecting) target.dataset.entered = '';
                target.classList.toggle('motion-in-view', isIntersecting);
            });
        }, { threshold: 0.08 });
        animated.forEach((element) => observer.observe(element));
    }

    const ecosystem = document.querySelector('.marketing-ecosystem');
    if (!ecosystem) return;

    const apps = [...ecosystem.querySelectorAll('[data-ecosystem-app]')];
    const canParallax = window.matchMedia('(min-width: 768px) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
    ecosystem.addEventListener('pointermove', (event) => {
        if (!canParallax.matches) return;
        const { left, top, width, height } = ecosystem.getBoundingClientRect();
        ecosystem.style.setProperty('--ecosystem-x', `${((event.clientX - left) / width - 0.5) * 10}px`);
        ecosystem.style.setProperty('--ecosystem-y', `${((event.clientY - top) / height - 0.5) * 10}px`);
    }, { passive: true });
    ecosystem.addEventListener('pointerleave', () => {
        ecosystem.style.removeProperty('--ecosystem-x');
        ecosystem.style.removeProperty('--ecosystem-y');
    });

    apps.forEach((app) => {
        app.addEventListener('click', () => {
            const selected = app.getAttribute('aria-pressed') === 'true';
            apps.forEach((item) => item.setAttribute('aria-pressed', String(item === app && !selected)));
        });
        app.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') app.setAttribute('aria-pressed', 'false');
        });
    });
}
