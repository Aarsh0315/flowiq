@extends('layouts.app')

@section('content')
    {{-- Book a Demo Page (Dedicated Non-Transmitting Product Walkthrough Preview) --}}
    <section
        id="consultation"
        aria-labelledby="book-demo-heading"
        style="background: radial-gradient(circle at 18% 18%, rgba(37, 99, 235, 0.08), transparent 44%), var(--hero-surface);"
        class="pt-8 pb-20 sm:pt-10 sm:pb-28"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb Navigation --}}
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-[var(--accent-primary)]">Home</a>
                    </li>
                    <li aria-hidden="true">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="transition-colors hover:text-[var(--accent-primary)]">Products</a>
                    </li>
                    @if (! empty($selectedProduct) && ! empty($selectedProduct['has_dedicated_page']))
                        <li aria-hidden="true">
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </li>
                        <li>
                            <a href="{{ route('products.show', $selectedProduct['slug']) }}" class="transition-colors hover:text-[var(--accent-primary)]">
                                {{ $selectedProduct['name'] }}
                            </a>
                        </li>
                    @endif
                    <li aria-hidden="true">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">
                        Book a Demo
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                {{-- Left Column (5 Cols): Expectations, Demo Topics, Benefits & Product Visual --}}
                <div class="min-w-0 space-y-8 lg:col-span-5" data-gsap-reveal>
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                            <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                            <span>
                                {{ !empty($selectedProduct) ? $selectedProduct['name'] . ' · ' . $selectedProduct['status'] : 'Product Demonstration & Consultation' }}
                            </span>
                        </div>

                        <h1
                            id="book-demo-heading"
                            class="mt-5 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl lg:text-[2.65rem] lg:leading-[1.12]"
                        >
                            {{ $headline }}
                        </h1>

                        <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                            {{ $subheadline }}
                        </p>
                    </div>

                    {{-- What to Expect --}}
                    <div class="rounded-3xl p-6 flowiq-card">
                        <h2 class="font-display text-base font-bold text-[var(--text-primary)]">
                            What we cover in a walkthrough
                        </h2>
                        <ul class="mt-4 space-y-3 text-sm text-[var(--text-secondary)]">
                            @foreach (($topics ?? []) as $topic)
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#10B981]"></i>
                                    <span>{{ $topic }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Why Discuss Requirements With FlowIQ --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                <i data-lucide="layers" class="h-4 w-4"></i>
                            </span>
                            <h3 class="mt-3 font-display text-sm font-bold text-[var(--text-primary)]">
                                Vendor-Independent
                            </h3>
                            <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                Practical architecture recommendations tailored around the software you already use.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                            </span>
                            <h3 class="mt-3 font-display text-sm font-bold text-[var(--text-primary)]">
                                Non-Transmitting Preview
                            </h3>
                            <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                During this development phase, form fields are local UI previews only—zero personal data is sent.
                            </p>
                        </div>
                    </div>

                    {{-- Product Concept Visual Preview --}}
                    <figure class="overflow-hidden rounded-3xl p-3.5 flowiq-card">
                        <img
                            src="{{ $visual_image }}"
                            alt="{{ $visual_alt }}"
                            width="640"
                            height="480"
                            loading="lazy"
                            class="h-auto w-full rounded-2xl border border-[var(--border-subtle)]"
                        >
                        <figcaption class="mt-2.5 flex items-center justify-between px-1 text-[11px] text-[var(--text-secondary)]">
                            <span>Concept Interface Preview · Fictional Example Data</span>
                            @if (! empty($selectedProduct) && ! empty($selectedProduct['has_dedicated_page']))
                                <a href="{{ route('products.show', $selectedProduct['slug']) }}" class="font-semibold text-[var(--accent-primary)] hover:underline">
                                    Back to Product Page →
                                </a>
                            @endif
                        </figcaption>
                    </figure>
                </div>

                {{-- Right Column (7 Cols): Clean Non-Transmitting Demo Booking Preview Form --}}
                <div class="min-w-0 lg:col-span-7" data-gsap-reveal>
                    <div class="rounded-3xl p-6 shadow-sm sm:p-8 lg:p-10 flowiq-card">
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-4">
                            <div>
                                <h2 class="font-display text-xl font-bold text-[var(--text-primary)]">
                                    Request a Product Demo
                                </h2>
                                <p class="mt-1 text-xs text-[var(--text-secondary)]">
                                    UI Preview Mode · Fields omit submission names so no personal data leaves your browser.
                                </p>
                            </div>
                            <span class="rounded-full bg-[var(--bg-badge)] px-3 py-1 text-[11px] font-semibold text-[var(--accent-primary)]">
                                Preview Only
                            </span>
                        </div>

                        <form
                            id="flowiq-book-demo-preview-form"
                            data-consultation-preview-form
                            novalidate
                            class="space-y-5"
                        >
                            {{-- Row 1: First Name & Last Name --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="demo_first_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        First Name <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="demo_first_name"
                                        data-preview-field="first_name"
                                        autocomplete="off"
                                        placeholder="First name"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label for="demo_last_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Last Name <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="demo_last_name"
                                        data-preview-field="last_name"
                                        autocomplete="off"
                                        placeholder="Last name"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                </div>
                            </div>

                            {{-- Row 2: Business Email & Phone Number with Country Code --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="demo_business_email" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Business Email <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="demo_business_email"
                                        data-preview-field="business_email"
                                        autocomplete="off"
                                        placeholder="name@company-example.invalid"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label for="demo_phone_number" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Phone Number (with Country Code) <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <div class="mt-1.5 flex gap-2">
                                        <label for="demo_country_code" class="sr-only">Country Dialing Code</label>
                                        <select
                                            id="demo_country_code"
                                            data-preview-field="country_code"
                                            aria-label="Country dialing code"
                                            class="w-[42%] shrink-0 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-2.5 py-2.5 text-xs text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                        >
                                            @foreach (($dial_codes ?? []) as $code)
                                                <option value="{{ $code }}">{{ $code }}</option>
                                            @endforeach
                                        </select>

                                        <input
                                            type="tel"
                                            id="demo_phone_number"
                                            data-preview-field="phone_number"
                                            autocomplete="off"
                                            placeholder="98765 00000"
                                            class="min-w-0 flex-1 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                        >
                                    </div>
                                </div>
                            </div>

                            {{-- Row 3: Company Name & Country --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="demo_company_name" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Company Name <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="demo_company_name"
                                        data-preview-field="company_name"
                                        autocomplete="off"
                                        placeholder="Your organization"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label for="demo_country" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Country <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <select
                                        id="demo_country"
                                        data-preview-field="country"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                        <option value="">Select country...</option>
                                        @foreach (($countries ?? []) as $country)
                                            <option value="{{ $country }}">{{ $country }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Row 4: Interested Product & Preferred Language (Optional) --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="demo_interested_product" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Interested Product <span class="text-[var(--accent-primary)]">*</span>
                                    </label>
                                    <select
                                        id="demo_interested_product"
                                        data-preview-field="interested_product"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                        <option value="">Select a product...</option>
                                        @foreach (($products ?? []) as $prod)
                                            <option
                                                value="{{ $prod['slug'] }}"
                                                @selected(! empty($selectedProduct) && $selectedProduct['slug'] === $prod['slug'])
                                            >
                                                {{ $prod['name'] }} ({{ $prod['status'] }})
                                            </option>
                                        @endforeach
                                        <option value="custom-solution">Custom AI / Automation Solution</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="demo_preferred_language" class="block text-xs font-semibold text-[var(--text-primary)]">
                                        Preferred Language <span class="font-normal text-[var(--text-secondary)]">(Optional)</span>
                                    </label>
                                    <select
                                        id="demo_preferred_language"
                                        data-preview-field="preferred_language"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--accent-primary)] focus:outline-none"
                                    >
                                        <option value="">Select preferred language...</option>
                                        @foreach (($languages ?? []) as $lang)
                                            <option value="{{ $lang }}">{{ $lang }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Row 5: Business Requirements --}}
                            <div>
                                <label for="demo_business_requirements" class="block text-xs font-semibold text-[var(--text-primary)]">
                                    Business Requirements <span class="text-[var(--accent-primary)]">*</span>
                                </label>
                                <textarea
                                    id="demo_business_requirements"
                                    data-preview-field="business_requirements"
                                    rows="4"
                                    placeholder="Share the workflows, customer channels, or business systems you would like to connect..."
                                    class="mt-1.5 w-full rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-primary)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-secondary)]/60 focus:border-[var(--accent-primary)] focus:outline-none"
                                ></textarea>
                            </div>

                            {{-- Row 6: Explicit Privacy & Preview Consent --}}
                            <div class="flex items-start gap-2.5">
                                <input
                                    type="checkbox"
                                    id="demo_privacy_consent"
                                    data-preview-field="privacy_consent"
                                    class="mt-0.5 h-4 w-4 rounded border-[var(--border-strong)] accent-[#2563EB]"
                                >
                                <label for="demo_privacy_consent" class="text-xs leading-relaxed text-[var(--text-secondary)]">
                                    I acknowledge that this form is a <strong>non-transmitting development UI preview</strong> and does not collect, store, or transmit personal data.
                                </label>
                            </div>

                            {{-- Honest Preview Feedback Banner (No Fake Submission Success) --}}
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
                                    Your demo request preview was verified locally in your browser. Backend persistence and email dispatch are intentionally inactive in this milestone so zero personal information is transmitted.
                                </p>
                            </div>

                            {{-- Form Action Buttons --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <button
                                    type="button"
                                    data-consultation-submit
                                    class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary"
                                >
                                    <span>Preview Demo Request</span>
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
