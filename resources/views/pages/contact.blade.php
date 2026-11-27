@extends('layouts.app')

@section('content')
    <section
        id="consultation"
        aria-labelledby="contact-page-heading"
        style="background: var(--hero-surface);"
        class="pt-8 pb-20 sm:pt-10 sm:pb-28"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--accent-primary)]">Home</a></li>
                    <li aria-hidden="true"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">Contact</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                {{-- Left Column (5 Cols): Enquiry Guidance & Book a Demo Option --}}
                <div class="min-w-0 space-y-8 lg:col-span-5" data-gsap-reveal>
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                            <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                            <span>Business &amp; Product Enquiries</span>
                        </div>

                        <h1
                            id="contact-page-heading"
                            class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-[2.75rem] sm:leading-[1.1]"
                        >
                            Let’s discuss what you want to simplify or build.
                        </h1>

                        <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                            Whether you are exploring one of FlowIQ’s 10 product concepts or scoping a bespoke AI, integration, or Laravel software project, share your goals to start the conversation.
                        </p>
                    </div>

                    {{-- Product Consultation vs Custom Engineering Cards --}}
                    <div class="space-y-4">
                        <div class="rounded-2xl p-6 flowiq-card">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-base font-bold text-[var(--text-primary)]">
                                        Looking for a specific product walkthrough?
                                    </h2>
                                    <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                        Select any of our 10 products on the dedicated Book a Demo page to preview tailored walkthrough topics.
                                    </p>
                                </div>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="play" class="h-4 w-4"></i>
                                </span>
                            </div>
                            <a
                                href="{{ route('demo.show') }}"
                                class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--accent-primary)] hover:underline"
                            >
                                <span>Go to Book a Demo</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>

                        <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-6">
                            <h2 class="font-display text-base font-bold text-[var(--text-primary)]">
                                Custom software &amp; integration enquiries
                            </h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                Outline your current tools, manual bottlenecks, and integration goals—we recommend practical architectures without vendor lock-in.
                            </p>
                        </div>
                    </div>

                    <figure class="overflow-hidden rounded-3xl p-3.5 flowiq-card">
                        <img
                            src="/images/company/contact-consultation.svg"
                            alt="Illustration of FlowIQ's structured workflow review, architecture selection, and practical planning process."
                            width="640"
                            height="420"
                            loading="lazy"
                            class="h-auto w-full flowiq-visual-frame"
                        >
                    </figure>
                </div>

                {{-- Right Column (7 Cols): Non-Transmitting Contact Preview Form --}}
                <div class="min-w-0 lg:col-span-7" data-gsap-reveal>
                    <div class="rounded-3xl p-6 shadow-sm sm:p-8 lg:p-10 flowiq-card">
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-4">
                            <div>
                                <h2 class="font-display text-xl font-bold text-[var(--text-primary)]">
                                    Business Enquiry Form
                                </h2>
                                <p class="mt-1 text-xs text-[var(--text-secondary)]">
                                    Development Preview · Non-transmitting UI preview (zero personal data is sent or stored).
                                </p>
                            </div>
                            <span class="rounded-full bg-[var(--bg-badge)] px-3 py-1 text-[11px] font-semibold text-[var(--accent-primary)]">
                                Preview Mode
                            </span>
                        </div>

                        <form
                            id="flowiq-contact-preview-form"
                            data-consultation-preview-form
                            novalidate
                            class="space-y-5"
                        >
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="contact_full_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Full Name <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="contact_full_name"
                                        data-preview-field="full_name"
                                        data-preview-required="true"
                                        autocomplete="off"
                                        placeholder="Your name"
                                        class="mt-1.5 flowiq-input"
                                    >
                                </div>

                                <div>
                                    <label for="contact_business_email" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Business Email <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="contact_business_email"
                                        data-preview-field="business_email"
                                        data-preview-required="true"
                                        autocomplete="off"
                                        placeholder="name@company-example.invalid"
                                        class="mt-1.5 flowiq-input"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="contact_company_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Company / Organization <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="contact_company_name"
                                        data-preview-field="company_name"
                                        data-preview-required="true"
                                        autocomplete="off"
                                        placeholder="Organization name"
                                        class="mt-1.5 flowiq-input"
                                    >
                                </div>

                                <div>
                                    <label for="contact_enquiry_type" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Enquiry Focus <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <select
                                        id="contact_enquiry_type"
                                        data-preview-field="enquiry_type"
                                        data-preview-required="true"
                                        class="mt-1.5 flowiq-input"
                                    >
                                        <option value="">Select enquiry focus...</option>
                                        @foreach ($enquiry_types as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="contact_related_product" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Product of Interest <span class="font-normal text-[var(--text-secondary)]">(Optional)</span>
                                </label>
                                <select
                                    id="contact_related_product"
                                    data-preview-field="related_product"
                                    class="mt-1.5 flowiq-input"
                                >
                                    <option value="">Not product-specific / Custom engineering</option>
                                    @foreach ($products as $prod)
                                        <option value="{{ $prod['slug'] }}">{{ $prod['name'] }} ({{ $prod['status'] }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="contact_message" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Project or Workflow Overview <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <textarea
                                    id="contact_message"
                                    data-preview-field="message"
                                    data-preview-required="true"
                                    rows="4"
                                    placeholder="Describe the business workflow, software integration, or product concept you would like to discuss..."
                                    class="mt-1.5 flowiq-input"
                                ></textarea>
                            </div>

                            <div class="flex items-start gap-2.5">
                                <input
                                    type="checkbox"
                                    id="contact_privacy_consent"
                                    data-preview-field="privacy_consent"
                                    class="mt-0.5 h-4 w-4 rounded border-[var(--border-strong)] accent-[#2563EB]"
                                >
                                <label for="contact_privacy_consent" class="text-xs leading-relaxed text-[var(--text-secondary)]">
                                    I understand this form is a <strong>non-transmitting development UI preview</strong> and does not collect or transmit personal data.
                                </label>
                            </div>

                            <div
                                data-preview-validation-banner
                                role="alert"
                                class="hidden rounded-2xl border border-red-500/35 bg-red-500/10 p-3.5 text-xs text-red-700 dark:text-red-300"
                            >
                                Highlighted required fields are empty in this local preview check.
                            </div>

                            <div
                                data-consultation-preview-feedback
                                role="status"
                                aria-live="polite"
                                class="hidden rounded-2xl border border-[var(--border-accent)] bg-[var(--bg-badge)] p-4 text-xs leading-relaxed text-[var(--text-primary)]"
                            >
                                <p class="font-semibold text-[var(--accent-primary)]">
                                    Development Preview Mode — No Submission Sent
                                </p>
                                <p class="mt-1 text-[var(--text-secondary)]">
                                    Backend enquiry storage and email delivery are intentionally inactive in this milestone so zero personal data leaves your browser.
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <button
                                    type="button"
                                    data-consultation-submit
                                    class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary"
                                >
                                    <span>Preview Enquiry</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </button>

                                <button
                                    type="reset"
                                    data-consultation-preview-reset
                                    class="inline-flex items-center justify-center rounded-xl px-4 py-3 text-xs font-semibold flowiq-btn-secondary"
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
@endsection
