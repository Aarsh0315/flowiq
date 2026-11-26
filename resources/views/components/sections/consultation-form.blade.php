@props([
    'consultation' => [],
])

<section
    id="consultation"
    aria-labelledby="consultation-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Consultation Scope & Architecture Review Overview (5 Cols) --}}
            <div class="lg:col-span-5" data-gsap-reveal>
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                    <span>Section 13 · Book a Consultation</span>
                </div>

                <h2
                    id="consultation-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Discuss Your Automation &amp; Software Architecture.
                </h2>

                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Share your operational bottlenecks, integration goals, or custom software requirements. We evaluate every enquiry from an engineering and feasibility perspective.
                </p>

                {{-- Consultation Process Highlights --}}
                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3.5 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/75 p-4">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#22D3EE]/10 text-[var(--accent-cyan)]">
                            <i data-lucide="terminal" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-sm font-bold text-[var(--text-primary)]">1. Technical Discovery Review</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                We assess your existing tools, API capabilities, and manual workflows to identify practical automation opportunities.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/75 p-4">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#818CF8]/15 text-[var(--accent-violet)]">
                            <i data-lucide="git-branch" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-sm font-bold text-[var(--text-primary)]">2. Vendor-Agnostic Blueprint</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                We outline whether custom Laravel code, direct API middleware, or a workflow tool is the cleanest fit—with transparent licensing guidance.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Explicit Development Preview Notice --}}
                <div class="mt-6 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4">
                    <div class="flex items-start gap-3">
                        <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-amber-300"></i>
                        <div class="text-xs leading-relaxed text-amber-200/90">
                            <p class="font-semibold text-amber-300">Milestone 2 UI Preview Notice</p>
                            <p class="mt-1">
                                This consultation interface is currently in <strong>Development Preview Mode</strong>. It does not collect, store, or transmit personal information until Phase 7 backend persistence is activated.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Responsive Consultation Enquiry Form UI Preview (7 Cols) --}}
            <div class="lg:col-span-7" data-gsap-reveal>
                <div class="rounded-3xl p-6 sm:p-8 flowiq-glass-panel">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-4">
                        <div>
                            <h3 class="font-display text-lg font-bold text-[var(--text-primary)]">
                                Technical Consultation Request
                            </h3>
                            <p class="text-xs text-[var(--text-secondary)]">
                                Preview Interface · No Personal Data Transmitted
                            </p>
                        </div>
                        <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 font-mono text-[11px] font-semibold text-amber-300">
                            UI Preview Mode
                        </span>
                    </div>

                    <form
                        id="flowiq-consultation-preview-form"
                        data-consultation-preview-form
                        action="#consultation"
                        method="get"
                        novalidate
                        class="space-y-5"
                    >
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- Full Name --}}
                            <div>
                                <label for="preview_full_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Full Name <span class="text-[var(--accent-cyan)]">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="preview_full_name"
                                    name="full_name"
                                    autocomplete="off"
                                    placeholder="e.g. Rohan Sharma (Preview)"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/50 focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                            </div>

                            {{-- Business Name --}}
                            <div>
                                <label for="preview_business_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Business Name <span class="text-[var(--accent-cyan)]">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="preview_business_name"
                                    name="business_name"
                                    autocomplete="off"
                                    placeholder="e.g. Acme Systems Pvt. Ltd."
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/50 focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- Business Email --}}
                            <div>
                                <label for="preview_business_email" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Business Email <span class="text-[var(--accent-cyan)]">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="preview_business_email"
                                    name="business_email"
                                    autocomplete="off"
                                    placeholder="name@company-example.invalid"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/50 focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                            </div>

                            {{-- Optional Phone Number --}}
                            <div>
                                <label for="preview_phone_number" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Phone Number <span class="text-[11px] font-normal text-[var(--text-secondary)]">(Optional)</span>
                                </label>
                                <input
                                    type="tel"
                                    id="preview_phone_number"
                                    name="phone_number"
                                    autocomplete="off"
                                    placeholder="+91 / International (Optional)"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/50 focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- Industry --}}
                            <div>
                                <label for="preview_industry" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Industry Sector <span class="text-[var(--accent-cyan)]">*</span>
                                </label>
                                <select
                                    id="preview_industry"
                                    name="industry"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                                    <option value="">Select your industry...</option>
                                    @foreach (($consultation['industries'] ?? []) as $ind)
                                        <option value="{{ $ind }}">{{ $ind }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Optional Estimated Budget / Scope --}}
                            <div>
                                <label for="preview_estimated_budget" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Estimated Project Scope <span class="text-[11px] font-normal text-[var(--text-secondary)]">(Optional)</span>
                                </label>
                                <select
                                    id="preview_estimated_budget"
                                    name="estimated_budget"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-cyan)] focus:outline-none"
                                >
                                    <option value="">Select engagement tier (Optional)...</option>
                                    @foreach (($consultation['budget_ranges'] ?? []) as $range)
                                        <option value="{{ $range }}">{{ $range }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Interested Services Multi-Select Checkboxes --}}
                        <fieldset>
                            <legend class="block text-xs font-semibold text-[var(--text-primary)]">
                                Interested Service Categories <span class="text-[11px] font-normal text-[var(--text-secondary)]">(Select one or more)</span>
                            </legend>
                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach (($consultation['services'] ?? []) as $idx => $srvName)
                                    <label
                                        for="preview_srv_{{ $idx }}"
                                        class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/70 px-3 py-2 text-xs text-[var(--text-secondary)] transition-colors hover:border-[var(--border-accent)] hover:text-[var(--text-primary)]"
                                    >
                                        <input
                                            type="checkbox"
                                            id="preview_srv_{{ $idx }}"
                                            name="interested_services[]"
                                            value="{{ $srvName }}"
                                            class="h-3.5 w-3.5 rounded border-[var(--border-strong)] accent-[#22D3EE]"
                                        >
                                        <span class="truncate">{{ $srvName }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        {{-- Business Requirements --}}
                        <div>
                            <label for="preview_business_requirements" class="block text-xs font-semibold text-[var(--text-primary)]">
                                Business &amp; Technical Requirements <span class="text-[var(--accent-cyan)]">*</span>
                            </label>
                            <textarea
                                id="preview_business_requirements"
                                name="business_requirements"
                                rows="3"
                                required
                                placeholder="Describe the workflow bottleneck, applications to connect, or custom software you want to build..."
                                class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/50 focus:border-[var(--accent-cyan)] focus:outline-none"
                            ></textarea>
                        </div>

                        {{-- Privacy Consent --}}
                        <div class="flex items-start gap-2.5">
                            <input
                                type="checkbox"
                                id="preview_privacy_consent"
                                name="privacy_consent"
                                required
                                class="mt-0.5 h-4 w-4 rounded border-[var(--border-strong)] accent-[#22D3EE]"
                            >
                            <label for="preview_privacy_consent" class="text-xs leading-relaxed text-[var(--text-secondary)]">
                                I understand that this form is currently a <strong>development UI preview</strong> and does not store or transmit personal data.
                            </label>
                        </div>

                        {{-- Non-Fake Preview Status Banner (Hidden until interaction) --}}
                        <div
                            data-consultation-preview-feedback
                            role="status"
                            aria-live="polite"
                            class="hidden rounded-2xl border border-[#22D3EE]/40 bg-[#22D3EE]/10 p-4 text-xs leading-relaxed text-[var(--text-primary)]"
                        >
                            <p class="font-semibold text-[var(--accent-cyan)]">
                                Development Preview Mode — No Submission Sent
                            </p>
                            <p class="mt-1 text-[var(--text-secondary)]">
                                Form interaction verified locally. Per Milestone 2 privacy and security requirements, no personal data has been collected, persisted to SQLite/MySQL, or transmitted over the network. Backend submission will be enabled in Phase 7.
                            </p>
                        </div>

                        {{-- Submit & Reset Actions --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-xs font-semibold flowiq-btn-primary"
                            >
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                                <span>Test Consultation UI Preview</span>
                            </button>

                            <button
                                type="reset"
                                data-consultation-preview-reset
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-medium flowiq-btn-secondary"
                            >
                                <span>Clear Form Fields</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
