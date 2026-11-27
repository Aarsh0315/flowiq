const stepDuration = 1050;

export function initHeroWorkflow(workflow) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const toggle = workflow.querySelector('[data-workflow-play]');
    const toggleLabel = toggle.querySelector('[data-workflow-play-label]');
    let panel;
    let steps;
    let index = 0;
    let timer;
    let started = 0;
    let remaining = stepDuration;
    let inView = !('IntersectionObserver' in window);
    let paused = false;

    function selectNode(node) {
        panel.querySelectorAll('[data-workflow-node]').forEach((button) => {
            const expanded = node === button;
            button.setAttribute('aria-expanded', String(expanded));
            document.getElementById(button.getAttribute('aria-controls')).hidden = !expanded;
        });
        panel.querySelector('[data-workflow-summary]').hidden = Boolean(node);
    }

    function stopTimer() {
        if (timer === undefined) return;
        window.clearTimeout(timer);
        remaining = Math.max(0, remaining - (performance.now() - started));
        timer = undefined;
    }

    function updatePlayback() {
        const finished = index === steps.length;
        const running = !paused && inView && !document.hidden && !finished && !reducedMotion.matches;

        workflow.dataset.playback = finished ? 'complete' : running ? 'playing' : 'paused';
        toggle.setAttribute('aria-disabled', String(finished || reducedMotion.matches));
        toggleLabel.textContent = finished ? 'Workflow complete' : paused ? 'Resume workflow' : 'Pause workflow';

        if (!running) {
            stopTimer();
            return;
        }
        if (timer !== undefined) return;

        const step = steps[index];
        step.dataset.state = 'active';
        step.setAttribute('aria-current', 'step');
        started = performance.now();
        timer = window.setTimeout(() => {
            timer = undefined;
            step.dataset.state = 'complete';
            step.removeAttribute('aria-current');
            index += 1;
            remaining = stepDuration;
            updatePlayback();
        }, remaining);
    }

    function reset() {
        stopTimer();
        panel = workflow.querySelector('[role="tabpanel"]:not([hidden])');
        steps = [...panel.querySelectorAll('[data-workflow-step]')];
        index = reducedMotion.matches ? steps.length : 0;
        remaining = stepDuration;
        steps.forEach((step) => {
            if (reducedMotion.matches) step.dataset.state = 'complete';
            else delete step.dataset.state;
            step.removeAttribute('aria-current');
        });
        selectNode(null);
        updatePlayback();
    }

    workflow.addEventListener('flowiq:tab-change', reset);
    workflow.querySelector('[data-workflow-replay]').addEventListener('click', () => {
        paused = false;
        reset();
    });
    toggle.addEventListener('click', () => {
        if (toggle.getAttribute('aria-disabled') === 'true') return;
        paused = !paused;
        updatePlayback();
    });
    workflow.addEventListener('click', (event) => {
        const node = event.target.closest('[data-workflow-node]');
        if (node) selectNode(node.getAttribute('aria-expanded') === 'true' ? null : node);
    });
    workflow.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') selectNode(null);
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            updatePlayback();
        }, { threshold: 0.25 });
        observer.observe(workflow);
    }
    document.addEventListener('visibilitychange', updatePlayback);
    reducedMotion.addEventListener('change', reset);
    reset();
}
