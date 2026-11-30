/**
 * Initializes:
 *   - Product Catalogue category filter tabs (/products)
 *   - "Enquire About This Product" pre-selector for the consultation preview form
 *   - Accessible FAQ Accordion
 *   - Non-transmitting Consultation / Contact / Demo Preview Form handler with client-side validation preview
 */
export function initSectionInteractions() {
    initProductCategoryFilter();
    initProductEnquiryPreselector();
    initFaqAccordion();
    initConsultationPreviewForms();
    initLiveContactForm();
}

function initLiveContactForm() {
    document.querySelectorAll('[data-live-contact-form]').forEach((form) => {
        const submitBtn = form.querySelector('[data-contact-submit]');
        form.addEventListener('submit', () => {
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending...';
            }
        });
    });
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

function initConsultationPreviewForms() {
    const forms = Array.from(document.querySelectorAll('[data-consultation-preview-form]'));
    if (forms.length === 0) return;

    forms.forEach((form) => {
        const feedbackBanner = form.querySelector('[data-consultation-preview-feedback]');
        const validationBanner = form.querySelector('[data-preview-validation-banner]');
        const submitBtn = form.querySelector('[data-consultation-submit]');
        const enablingPreview = submitBtn?.hasAttribute('data-enable-preview');
        const requiredFields = Array.from(form.querySelectorAll('[data-preview-required="true"]'));

        requiredFields.forEach((field) => {
            const clearInvalid = () => {
                field.classList.remove('flowiq-input-invalid');
                field.removeAttribute('aria-invalid');
                if (validationBanner && !requiredFields.some((f) => f.classList.contains('flowiq-input-invalid'))) {
                    validationBanner.classList.add('hidden');
                }
            };
            field.addEventListener('input', clearInvalid);
            field.addEventListener('change', clearInvalid);
        });

        const handlePreviewSubmit = (event) => {
            if (event) event.preventDefault();

            if (requiredFields.length > 0) {
                let firstInvalid = null;
                requiredFields.forEach((field) => {
                    const isEmpty =
                        field.type === 'checkbox' ? !field.checked : String(field.value || '').trim() === '';
                    if (isEmpty || !field.validity.valid) {
                        field.classList.add('flowiq-input-invalid');
                        field.setAttribute('aria-invalid', 'true');
                        if (!firstInvalid) firstInvalid = field;
                    } else {
                        field.classList.remove('flowiq-input-invalid');
                        field.removeAttribute('aria-invalid');
                    }
                });

                if (firstInvalid) {
                    if (validationBanner) {
                        validationBanner.classList.remove('hidden');
                    }
                    if (feedbackBanner) feedbackBanner.classList.add('hidden');
                    firstInvalid.focus();
                    return;
                }
            }

            if (validationBanner) {
                validationBanner.classList.add('hidden');
            }
            if (feedbackBanner) {
                feedbackBanner.classList.remove('hidden');
                feedbackBanner.scrollIntoView({ block: 'nearest' });
            }
        };

        form.addEventListener('submit', handlePreviewSubmit);
        if (submitBtn) {
            submitBtn.addEventListener('click', handlePreviewSubmit);
            if (enablingPreview) submitBtn.disabled = false;
        }

        form.addEventListener('reset', () => {
            requiredFields.forEach((field) => {
                field.classList.remove('flowiq-input-invalid');
                field.removeAttribute('aria-invalid');
            });
            if (validationBanner) validationBanner.classList.add('hidden');
            if (feedbackBanner) feedbackBanner.classList.add('hidden');
        });
    });

    const consultation = document.querySelector('[data-sales-consultation]');
    if (!consultation) return;
    const select = consultation.querySelector('[data-consultation-select]');
    const hint = consultation.querySelector('[data-consultation-hint] span');

    function updateConsultation() {
        const message = select.selectedOptions[0]?.dataset.useCase ?? 'Select a product to see what you could explore.';
        if (hint.textContent !== message) hint.textContent = message;
    }

    select.addEventListener('change', updateConsultation);
    select.form.addEventListener('reset', () => window.setTimeout(updateConsultation, 0));
    updateConsultation();
}
