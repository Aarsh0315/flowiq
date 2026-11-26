/**
 * Initializes Section 03 (Technology Ecosystem filter),
 * Section 12 (Accessible FAQ Accordion with keyboard support),
 * and Section 13 (Consultation UI Preview non-transmitting handler).
 */
export function initSectionInteractions() {
    initEcosystemFilters();
    initFaqAccordion();
    initConsultationPreviewForm();
}

function initEcosystemFilters() {
    const filterButtons = Array.from(document.querySelectorAll('[data-ecosystem-filter]'));
    const cards = Array.from(document.querySelectorAll('[data-ecosystem-card]'));

    if (filterButtons.length === 0 || cards.length === 0) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-ecosystem-filter') || 'all';

            filterButtons.forEach((b) => {
                const isSelected = b === btn;
                b.setAttribute('aria-selected', String(isSelected));
                b.className = isSelected
                    ? 'rounded-lg bg-[#22D3EE]/15 px-3 py-1.5 text-xs font-semibold text-[var(--accent-cyan)] transition-colors'
                    : 'rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]';
            });

            cards.forEach((card) => {
                const type = card.getAttribute('data-ecosystem-card');
                const visible = filter === 'all' || filter === type;
                card.classList.toggle('hidden', !visible);
            });
        });
    });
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
    const resetBtn = form.querySelector('[data-consultation-preview-reset]');

    form.addEventListener('submit', (event) => {
        // Strictly block network transmission or persistence in Milestone 2 preview mode
        event.preventDefault();

        if (feedbackBanner) {
            feedbackBanner.classList.remove('hidden');
            feedbackBanner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (feedbackBanner) {
                feedbackBanner.classList.add('hidden');
            }
        });
    }
}
