function initTabs(group) {
    const tablist = group.querySelector('[role="tablist"]');
    const tabs = [...tablist.querySelectorAll('[role="tab"]')];

    function activate(selected) {
        tabs.forEach((tab) => {
            const panel = document.getElementById(tab.getAttribute('aria-controls'));
            const active = tab === selected;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            panel.hidden = !active;
        });
        group.dispatchEvent(new Event('flowiq:tab-change'));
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

function initWorkflow(workflow) {
    let timer;
    const status = workflow.querySelector('[data-workflow-status]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function reset() {
        window.clearTimeout(timer);
        workflow.querySelectorAll('[data-workflow-step]').forEach((step) => {
            delete step.dataset.state;
            step.removeAttribute('aria-current');
        });
        workflow.querySelectorAll('[data-workflow-play]').forEach((button) => {
            button.removeAttribute('aria-disabled');
            button.querySelector('span').textContent = 'Play workflow';
        });
        status.textContent = '';
    }

    workflow.addEventListener('flowiq:tab-change', reset);
    workflow.addEventListener('click', (event) => {
        const button = event.target.closest('[data-workflow-play]');
        if (!button || button.getAttribute('aria-disabled') === 'true') return;

        reset();
        const steps = [...button.closest('[role="tabpanel"]').querySelectorAll('[data-workflow-step]')];
        const label = button.querySelector('span');
        button.setAttribute('aria-disabled', 'true');
        label.textContent = 'Playing workflow';

        function finish() {
            steps.forEach((step) => {
                step.dataset.state = 'complete';
                step.removeAttribute('aria-current');
            });
            button.removeAttribute('aria-disabled');
            label.textContent = 'Replay workflow';
            status.textContent = button.dataset.outcome;
        }

        function advance(index) {
            if (index === steps.length || reducedMotion.matches) {
                finish();
                return;
            }

            const previous = steps[index - 1];
            if (previous) {
                previous.dataset.state = 'complete';
                previous.removeAttribute('aria-current');
            }

            const step = steps[index];
            step.dataset.state = 'active';
            step.setAttribute('aria-current', 'step');
            status.textContent = step.querySelector('strong').textContent;
            timer = window.setTimeout(() => advance(index + 1), 620);
        }

        advance(0);
    });
}

export function initHomepageExperience() {
    document.querySelectorAll('[data-tab-group]').forEach(initTabs);
    document.querySelectorAll('[data-workflow]').forEach(initWorkflow);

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
