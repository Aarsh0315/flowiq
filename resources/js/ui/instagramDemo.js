const stages = [
    ['Start the preview to follow the enquiry.', -1],
    ['Avery commented on the Arc lamp post.', 0],
    ['The comment asks about a matte finish.', 1],
    ['Preparing a private reply.', 2],
    ['The private reply draft is ready.', 2],
];
const interval = 700;

export function initInstagramDemo() {
    const root = document.querySelector('[data-ig-demo]');
    if (!root) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const start = root.querySelector('[data-ig-start]');
    const pause = root.querySelector('[data-ig-pause]');
    const reset = root.querySelector('[data-ig-reset]');
    const status = root.querySelector('[data-ig-status]');
    const steps = [...root.querySelectorAll('[data-ig-step]')];
    const comment = root.querySelector('[data-ig-comment]');
    const empty = root.querySelector('[data-ig-empty]');
    const typing = root.querySelector('[data-ig-typing]');
    const reply = root.querySelector('[data-ig-reply]');
    const lastPhase = stages.length;
    let phase = 0;
    let timer;
    let remaining = interval;
    let scheduledAt;

    function render(state) {
        const complete = phase === lastPhase;
        const [message, active] = stages[phase] ?? [status.dataset.outcome, steps.length - 1];
        root.dataset.phase = String(phase);
        root.dataset.playback = state;
        status.textContent = message;
        comment.hidden = phase < 1;
        empty.hidden = phase >= 3;
        typing.hidden = phase !== 3;
        reply.hidden = phase < 4;
        steps.forEach((step, index) => {
            step.dataset.state = complete || index < active ? 'complete' : index === active ? 'active' : 'idle';
            if (!complete && index === active) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });
        start.textContent = complete ? 'Replay' : phase ? 'Playing preview' : 'Start';
        start.setAttribute('aria-disabled', String(phase > 0 && !complete));
        pause.setAttribute('aria-disabled', String(phase === 0 || complete));
        pause.textContent = state === 'paused' ? 'Resume' : 'Pause';
    }

    function cancel() {
        window.clearTimeout(timer);
        timer = undefined;
    }

    function advance() {
        if (motion.matches) phase = lastPhase;
        if (phase === lastPhase) {
            render('complete');
            return;
        }
        render('playing');
        scheduledAt = performance.now();
        timer = window.setTimeout(() => {
            timer = undefined;
            phase++;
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
            remaining = Math.max(0, remaining - (performance.now() - scheduledAt));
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
        if (motion.matches && phase > 0 && phase < lastPhase) {
            cancel();
            advance();
        }
    });

    render('idle');
    [start, pause, reset].forEach((button) => { button.disabled = false; });
}
