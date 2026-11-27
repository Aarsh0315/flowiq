export function initChatbotDemo() {
    const root = document.querySelector('[data-bot-demo]');
    if (!root) return;

    const prompts = JSON.parse(root.querySelector('[data-bot-prompts]').textContent);
    const choices = [...root.querySelectorAll('[data-bot-prompt]')];
    const steps = [...root.querySelectorAll('[data-bot-step]')];
    const question = root.querySelector('[data-bot-question]');
    const typing = root.querySelector('[data-bot-typing]');
    const response = root.querySelector('[data-bot-response]');
    const answer = root.querySelector('[data-bot-answer]');
    const source = root.querySelector('[data-bot-source]');
    const outcome = root.querySelector('[data-bot-status]');
    const announcement = root.querySelector('[data-bot-announcement]');
    const replay = root.querySelector('[data-bot-replay]');
    const reset = root.querySelector('[data-bot-reset]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const initialMessage = outcome.textContent;
    let current = null;
    let timer;

    function render(phase) {
        root.dataset.phase = phase;
        question.hidden = phase === 'idle';
        typing.hidden = phase !== 'typing';
        response.hidden = phase !== 'answered';
        replay.setAttribute('aria-disabled', String(phase !== 'answered'));
        reset.setAttribute('aria-disabled', String(phase === 'idle'));
        choices.forEach((button, index) => button.setAttribute('aria-pressed', String(index === current)));

        const stepIndex = ['question', 'typing', 'answered'].indexOf(phase);
        steps.forEach((step, index) => {
            step.dataset.state = phase === 'answered' || index < stepIndex ? 'complete' : index === stepIndex ? 'active' : 'idle';
            if (step.dataset.state === 'active') step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });
    }

    function finish() {
        const prompt = prompts[current];
        answer.textContent = prompt.answer;
        source.textContent = prompt.source;
        outcome.textContent = prompt.outcome;
        render('answered');
        announcement.textContent = `${prompt.answer} ${prompt.source}. ${prompt.outcome}`;
    }

    function play(index) {
        window.clearTimeout(timer);
        current = index;
        question.textContent = prompts[index].question;
        announcement.textContent = '';
        if (motion.matches) {
            finish();
            return;
        }

        outcome.textContent = 'Reviewing the fictional store guidance.';
        render('question');
        timer = window.setTimeout(() => {
            render('typing');
            timer = window.setTimeout(finish, 850);
        }, 320);
    }

    choices.forEach((button, index) => button.addEventListener('click', () => play(index)));
    replay.addEventListener('click', () => {
        if (replay.getAttribute('aria-disabled') !== 'true') play(current);
    });
    reset.addEventListener('click', () => {
        if (current === null) return;
        window.clearTimeout(timer);
        current = null;
        outcome.textContent = initialMessage;
        announcement.textContent = initialMessage;
        render('idle');
    });
    motion.addEventListener('change', () => {
        if (motion.matches && current !== null && root.dataset.phase !== 'answered') {
            window.clearTimeout(timer);
            finish();
        }
    });

    render('idle');
    [...choices, replay, reset].forEach((button) => { button.disabled = false; });
}
