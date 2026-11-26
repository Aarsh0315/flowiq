/**
 * Initializes the Accessible FAQ Accordion and the Non-Transmitting Consultation Preview Form.
 */
export function initSectionInteractions() {
    initFaqAccordion();
    initConsultationPreviewForm();
}

function initFaqAccordion() {
    const accordion = document.querySelector('[data-faq-accordion]');
    if (!accordion) return;

    const triggers = Array.from(accordion.querySelectorAll('[data-faq-trigger]'));

    triggers.forEach((trigger, index) => {
        trigger.addEventListener('click', () => {
            const panelId = trigger.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            const chevron = trigger.querySelector('[data-faq-chevron]');
            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

            trigger.setAttribute('aria-expanded', String(!isExpanded));
            if (panel) {
                panel.classList.toggle('hidden', isExpanded);
            }
            if (chevron) {
                chevron.classList.toggle('rotate-180', !isExpanded);
            }
        });

        trigger.addEventListener('keydown', (event) => {
            let nextIdx = null;
            if (event.key === 'ArrowDown') {
                nextIdx = (index + 1) % triggers.length;
            } else if (event.key === 'ArrowUp') {
                nextIdx = (index - 1 + triggers.length) % triggers.length;
            } else if (event.key === 'Home') {
                nextIdx = 0;
            } else if (event.key === 'End') {
                nextIdx = triggers.length - 1;
            }

            if (nextIdx !== null) {
                event.preventDefault();
                triggers[nextIdx].focus();
            }
        });
    });
}

function initConsultationPreviewForm() {
    const form = document.querySelector('[data-consultation-preview-form]');
    if (!form) return;

    const feedbackBanner = form.querySelector('[data-consultation-preview-feedback]');
    const submitBtn = form.querySelector('[data-consultation-submit]');
    const resetBtn = form.querySelector('[data-consultation-preview-reset]');

    const showPreviewNotice = (event) => {
        if (event) event.preventDefault();
        if (feedbackBanner) {
            feedbackBanner.classList.remove('hidden');
            feedbackBanner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    };

    form.addEventListener('submit', showPreviewNotice);
    if (submitBtn) {
        submitBtn.addEventListener('click', showPreviewNotice);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (feedbackBanner) {
                feedbackBanner.classList.add('hidden');
            }
        });
    }
}
