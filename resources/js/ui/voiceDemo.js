const frames = [
    { label: 'Ready for a sample call', step: -1 },
    { label: 'Incoming call', step: 0 },
    { label: 'Assistant speaking', step: 0, line: 0 },
    { label: 'Customer speaking', step: 1, line: 1 },
    { label: 'Assistant speaking', step: 2, line: 2 },
    { label: 'Customer speaking', step: 2, line: 3 },
    { label: 'Assistant speaking', step: 3, line: 4 },
    { label: 'Awaiting human confirmation', step: 4, summary: true },
    { label: 'Sample call complete', step: 4, summary: true },
];
const interval = 1000;

export function initVoiceDemo() {
    const hero = document.querySelector('[data-voice-hero]');
    if (hero && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            hero.classList.toggle('voice-in-view', entry.isIntersecting);
        }, { threshold: 0.1 });
        observer.observe(hero);
    }

    const root = document.querySelector('[data-voice-demo]');
    if (!root) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const start = root.querySelector('[data-voice-start]');
    const pause = root.querySelector('[data-voice-pause]');
    const reset = root.querySelector('[data-voice-reset]');
    const steps = [...root.querySelectorAll('[data-voice-step]')];
    const lines = [...root.querySelectorAll('[data-voice-line]')];
    const duration = root.querySelector('[data-voice-duration]');
    const speaker = root.querySelector('[data-voice-speaker]');
    const empty = root.querySelector('[data-voice-empty]');
    const summary = root.querySelector('[data-voice-summary]');
    const status = root.querySelector('[data-voice-status]');
    const last = frames.length - 1;
    let phase = 0;
    let timer;
    let remaining = interval;
    let started;

    function render(state) {
        const frame = frames[phase];
        const talking = typeof frame.line === 'number';
        const complete = phase === last;
        const lineIndex = frame.line ?? (frame.summary ? lines.length - 1 : -1);
        const elapsed = Math.max(0, phase - 2);
        root.dataset.playback = state;
        root.dataset.phase = String(phase);
        root.dataset.speaker = talking ? lines[lineIndex].dataset.speaker : '';
        duration.textContent = `00:${String(elapsed).padStart(2, '0')}`;
        duration.dateTime = `PT${elapsed}S`;
        speaker.textContent = frame.label;
        empty.hidden = lineIndex >= 0;
        summary.hidden = !frame.summary;

        lines.forEach((line, index) => {
            line.hidden = index > lineIndex;
            line.classList.toggle('voice-current-line', talking && index === lineIndex);
        });
        steps.forEach((step, index) => {
            step.dataset.state = complete || index < frame.step ? 'complete' : index === frame.step ? 'active' : 'idle';
            if (!complete && index === frame.step) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });

        if (state === 'paused') status.textContent = 'Preview paused.';
        else if (talking) status.textContent = lines[lineIndex].textContent.trim();
        else if (complete) status.textContent = 'Call complete. The appointment enquiry is ready for human confirmation.';
        else if (phase === 0) status.textContent = 'Start the preview to follow the request.';
        else status.textContent = frame.label;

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
