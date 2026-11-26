@props([
    'consultation' => [],
])

<section
    id="consultation"
    aria-labelledby="consultation-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            {{-- Left Column: Simple Value Proposition & Development Preview Safeguard --}}
            <div class="lg:col-span-5" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Let's Talk
                </p>
                <h2
                    id="consultation-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Tell us about the workflow or software you want to build.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Share a few details about your current operations. We will review your goals and recommend the simplest, most effective approach.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-sm font-bold text-[var(--text-primary)]">Practical Feasibility Review</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                Honest guidance on what can be automated cleanly and which tools fit your budget.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-sm font-bold text-[var(--text-primary)]">Milestone 2 UI Preview Safeguard</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                This consultation form is currently a <strong>development UI preview</strong>. It is engineered not to collect, persist, or transmit personal information—even if JavaScript is disabled.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Simplified Consultation Form UI Preview --}}
            <div class="lg:col-span-7" data-gsap-reveal>
                <div class="rounded-3xl p-6 sm:p-8 flowiq-card">
                    {{--
                        Non-Transmitting Preview Form:
                        Inputs intentionally omit HTML `name` attributes and the action button uses `type="button"`
                        so the browser cannot serialize or transmit personal data over HTTP even when JavaScript is disabled.
                    --}}
                    <form
                        id="flowiq-consultation-preview-form"
                        data-consultation-preview-form
                        novalidate
                        class="space-y-5"
                    >
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- 1. Name --}}
                            <div>
                                <label for="preview_full_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Name <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="preview_full_name"
                                    data-preview-field="full_name"
                                    autocomplete="off"
                                    placeholder="Your full name"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                >
                            </div>

                            {{-- 2. Business Email --}}
                            <div>
                                <label for="preview_business_email" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Business Email <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="preview_business_email"
                                    data-preview-field="business_email"
                                    autocomplete="off"
                                    placeholder="you@company-example.invalid"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- 3. Company Name --}}
                            <div>
                                <label for="preview_business_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Company Name <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="preview_business_name"
                                    data-preview-field="business_name"
                                    autocomplete="off"
                                    placeholder="Your company name"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                >
                            </div>

                            {{-- 4. Interested Service --}}
                            <div>
                                <label for="preview_interested_service" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Interested Service <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <select
                                    id="preview_interested_service"
                                    data-preview-field="interested_service"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                >
                                    <option value="">Select a service...</option>
                                    @foreach (($consultation['services'] ?? []) as $srv)
                                        <option value="{{ $srv }}">{{ $srv }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- 5. Business Requirements --}}
                        <div>
                            <label for="preview_business_requirements" class="block text-xs font-semibold text-[var(--text-primary)]">
                                Business Requirements <span class="text-[var(--accent-primary)]">*</span>
                            </label>
                            <textarea
                                id="preview_business_requirements"
                                data-preview-field="business_requirements"
                                rows="3"
                                placeholder="Briefly describe what you would like to automate or build..."
                                class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                            ></textarea>
                        </div>

                        {{-- Expandable Optional Fields (Phone, Industry, Budget) --}}
                        <details class="group rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]">
                            <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-xs font-semibold text-[var(--text-secondary)] hover:text-[var(--text-primary)]">
                                <span>Add optional details (Phone number, Industry, Estimated scope)</span>
                                <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open:rotate-180"></i>
                            </summary>

                            <div class="grid grid-cols-1 gap-4 border-t border-[var(--border-subtle)] p-4 sm:grid-cols-3">
                                <div>
                                    <label for="preview_phone_number" class="block text-xs font-medium text-[var(--text-secondary)]">
                                        Phone (Optional)
                                    </label>
                                    <input
                                        type="tel"
                                        id="preview_phone_number"
                                        data-preview-field="phone_number"
                                        autocomplete="off"
                                        placeholder="+91 / International"
                                        class="mt-1 w-full rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3 py-2 text-xs text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label for="preview_industry" class="block text-xs font-medium text-[var(--text-secondary)]">
                                        Industry (Optional)
                                    </label>
                                    <select
                                        id="preview_industry"
                                        data-preview-field="industry"
                                        class="mt-1 w-full rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3 py-2 text-xs text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                        <option value="">Select industry...</option>
                                        @foreach (($consultation['industries'] ?? []) as $ind)
                                            <option value="{{ $ind }}">{{ $ind }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="preview_estimated_budget" class="block text-xs font-medium text-[var(--text-secondary)]">
                                        Project Scope (Optional)
                                    </label>
                                    <select
                                        id="preview_estimated_budget"
                                        data-preview-field="estimated_budget"
                                        class="mt-1 w-full rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3 py-2 text-xs text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                        <option value="">Select scope...</option>
                                        @foreach (($consultation['budget_ranges'] ?? []) as $range)
                                            <option value="{{ $range }}">{{ $range }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </details>

                        {{-- Privacy Consent Acknowledgment --}}
                        <div class="flex items-start gap-2.5">
                            <input
                                type="checkbox"
                                id="preview_privacy_consent"
                                data-preview-field="privacy_consent"
                                class="mt-0.5 h-4 w-4 rounded border-[var(--border-strong)] accent-[#2563EB]"
                            >
                            <label for="preview_privacy_consent" class="text-xs leading-relaxed text-[var(--text-secondary)]">
                                I understand this consultation form is currently a <strong>development UI preview</strong> and does not collect or send personal data.
                            </label>
                        </div>

                        {{-- Non-Fake Preview Status Banner --}}
                        <div
                            data-consultation-preview-feedback
                            role="status"
                            aria-live="polite"
                            class="hidden rounded-2xl border border-[var(--border-accent)] bg-[var(--bg-badge)] p-4 text-xs leading-relaxed text-[var(--text-primary)]"
                        >
                            <p class="font-semibold text-[var(--accent-primary)]">
                                Development Preview Mode — No Data Transmitted
                            </p>
                            <p class="mt-1 text-[var(--text-secondary)]">
                                Your interaction was previewed locally in the browser. No personal information has been collected, stored, or sent over the network. Backend submission will be activated in Phase 7.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <button
                                type="button"
                                data-consultation-submit
                                class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold flowiq-btn-primary"
                            >
                                <span>Preview Consultation Request</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </button>

                            <button
                                type="reset"
                                data-consultation-preview-reset
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-xs font-medium flowiq-btn-secondary"
                            >
                                Clear Fields
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
