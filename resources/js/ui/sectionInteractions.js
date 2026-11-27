/**
 * Initializes:
 *   - Product Catalogue category filter tabs (/products)
 *   - "Enquire About This Product" pre-selector for the consultation preview form
 *   - Accessible FAQ Accordion
 *   - Non-transmitting Consultation Preview Form handler
 */
export function initSectionInteractions() {
    initProductCategoryFilter();
    initProductEnquiryPreselector();
    initFaqAccordion();
    initConsultationPreviewForm();
}

function initProductCategoryFilter() {
    const filterButtons = Array.from(document.querySelectorAll('[data-product-category-filter]'));
    const productCards = Array.from(document.querySelectorAll('[data-product-card]'));

    if (filterButtons.length === 0 || productCards.length === 0) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.getAttribute('data-product-category-filter') || 'all';

            filterButtons.forEach((b) => {
                const isSelected = b === btn;
                b.setAttribute('aria-selected', String(isSelected));
                b.className = isSelected
                    ? 'rounded-xl px-4 py-2 text-xs font-semibold transition-colors bg-[var(--accent-primary)] text-white'
                    : 'rounded-xl px-4 py-2 text-xs font-semibold transition-colors text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]';
            });

            productCards.forEach((card) => {
                const cardCat = card.getAttribute('data-product-card');
                const visible = category === 'all' || cardCat === category;
                card.classList.toggle('hidden', !visible);
            });
        });
    });
}

function initProductEnquiryPreselector() {
    const triggers = Array.from(document.querySelectorAll('[data-select-product]'));
    const selectEl = document.getElementById('preview_interested_service');
    if (triggers.length === 0 || !selectEl) return;

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetValue = trigger.getAttribute('data-select-product');
            if (!targetValue) return;

            Array.from(selectEl.options).forEach((opt) => {
                if (opt.value === targetValue || opt.text.includes(targetValue.split(' (')[0])) {
                    selectEl.value = opt.value;
                }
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
