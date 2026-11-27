const messages = [
    'Start the preview to follow the quote request.',
    'A quote request arrived in the sample inbox.',
    'The request is for 24 desk lamps in matte sand.',
    'Classified as a sales enquiry.',
    'Preparing a suggested reply.',
    'The reply draft is ready to review.',
    'Routed to the sales team for human approval. No email was sent.',
];
const interval = 720;

export function initEmailDemo() {
    const root = document.querySelector('[data-em-demo]');
    if (!root) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const start = root.querySelector('[data-em-start]');
    const pause = root.querySelector('[data-em-pause]');
    const reset = root.querySelector('[data-em-reset]');
    const status = root.querySelector('[data-em-status]');
    const steps = [...root.querySelectorAll('[data-em-step]')];
    const parts = [
        ['incoming', phase => phase >= 1],
        ['empty', phase => phase === 0],
        ['message', phase => phase >= 1],
        ['classification', phase => phase >= 3],
        ['drafting', phase => phase === 4],
        ['draft', phase => phase >= 5],
        ['review', phase => phase >= 6],
    ].map(([part, visible]) => [root.querySelector(`[data-em-${part}]`), visible]);

    const last = messages.length - 1;
    let phase = 0;
    let timer;
    let remaining = interval;
    let started;

    function render(state) {
        const complete = phase === last;
        const active = phase >= 5 ? 3 : phase - 1;
        root.dataset.playback = state;
        root.dataset.phase = String(phase);
        status.textContent = messages[phase];
        parts.forEach(([part, visible]) => { part.hidden = !visible(phase); });
        steps.forEach((step, index) => {
            step.dataset.state = complete || index < active ? 'complete' : index === active ? 'active' : 'idle';
            if (!complete && index === active) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });
        start.textContent = complete ? 'Replay' : phase ? 'Playing' : 'Start';
        start.setAttribute('aria-disabled', String(phase > 0 && !complete));
        pause.setAttribute('aria-disabled', String(phase === 0 || complete));
        pause.textContent = state === 'paused' ? 'Resume' : 'Pause';
    }

    function cancel() {
        window.clearTimeout(timer);
        timer = undefined;
    }

    function advance() {
        if (motion.matches) phase = last;
        if (phase === last) {
            render('complete');
            return;
        }

        render('playing');
        started = performance.now();
        timer = window.setTimeout(() => {
            timer = undefined;
            phase += 1;
            remaining = interval;
            advance();
        }, remaining);
    }

    start.addEventListener('click', () => {
        if (start.getAttribute('aria-disabled') === 'true') return;
        phase = 1;
        remaining = interval;
        advance();
    });
    pause.addEventListener('click', () => {
        if (pause.getAttribute('aria-disabled') === 'true') return;
        if (timer === undefined) {
            advance();
        } else {
            remaining = Math.max(0, remaining - (performance.now() - started));
            cancel();
            render('paused');
        }
    });
    reset.addEventListener('click', () => {
        cancel();
        phase = 0;
        remaining = interval;
        render('idle');
    });
    motion.addEventListener('change', () => {
        if (motion.matches && phase > 0 && phase < last) {
            cancel();
            advance();
        }
    });

    render('idle');
    [start, pause, reset].forEach((button) => { button.disabled = false; });
}
