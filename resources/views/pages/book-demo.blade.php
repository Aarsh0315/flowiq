@extends('layouts.app')

@section('content')
    @php
        $activeProductSlug = old('interested_product', $selectedProduct['slug'] ?? '');
        $activeProduct = null;
        foreach ($products as $item) {
            if ($item['slug'] === $activeProductSlug) {
                $activeProduct = $item;
                break;
            }
        }
        $openOptional = old('preferred_contact_method')
            || old('phone_number')
            || old('country')
            || old('preferred_language')
            || $errors->has('preferred_contact_method')
            || $errors->has('phone_number')
            || $errors->has('country_code')
            || $errors->has('country')
            || $errors->has('preferred_language');
    @endphp

    <section id="consultation" class="sales-section" aria-labelledby="book-demo-heading" data-sales-consultation>
        <div class="marketing-wrap sales-layout">
            <div class="sales-copy">
                <p class="marketing-kicker"><span class="marketing-status-dot"></span> Product consultation</p>
                <h1 id="book-demo-heading">Let's automate your business.</h1>
                <p class="marketing-lede">Explore how automation could simplify customer conversations and everyday work.</p>

                <div class="sales-expectations">
                    <h2>What a consultation could cover</h2>
                    <ul>
                        <li><i data-lucide="workflow"></i> Map a recurring task from enquiry to next step.</li>
                        <li><i data-lucide="layers"></i> Explore ways to reduce manual follow-up.</li>
                        <li><i data-lucide="network"></i> See how the tools you use could work together.</li>
                        <li><i data-lucide="user-check"></i> Decide where your team should review or take over.</li>
                    </ul>
                </div>
            </div>

            <div class="sales-panel">
                <div class="sales-panel-heading">
                    <h2 id="flowiq-book-demo-form-title">Book a Demo</h2>
                    <p>Request a tailored product walkthrough. Submitting a request does not confirm an appointment — our team will review your requirements and follow up to coordinate a time.</p>
                </div>

                @if (session('demo_submitted'))
                    @php $submitted = session('demo_submitted'); @endphp
                    <div role="status" aria-live="polite" class="sales-feedback" style="margin-top: 14px;">
                        <strong style="display: block; font-weight: 640;">
                            Thank you, {{ $submitted['first_name'] ?? 'there' }} — your {{ $submitted['product_name'] ?? 'product' }} demo request has been received.
                        </strong>
                        <span style="display: block; margin-top: 4px;">
                            Reference <code>{{ $submitted['reference'] ?? '' }}</code> has been logged. Submitting a request does not confirm an appointment — our team will review availability and contact you to schedule your walkthrough.
                        </span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="sales-feedback sales-feedback--error" style="margin-top: 14px;">
                        <strong style="display: block; font-weight: 640;">Please review your demo request:</strong>
                        <ul style="margin-top: 4px; padding-left: 18px; list-style: disc;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! $products)
                    <p class="sales-feedback" id="flowiq-book-demo-form">Demo requests are currently unavailable. <a href="{{ route('contact.index') }}">Contact our team</a> to discuss your needs.</p>
                @else
                <form
                    id="flowiq-book-demo-form"
                    method="POST"
                    action="{{ route('demo.store') }}"
                    aria-labelledby="flowiq-book-demo-form-title"
                    data-live-contact-form
                    style="scroll-margin-top: 210px;"
                    novalidate
                >
                    @csrf

                    {{-- Honeypot spam protection trap --}}
                    <div class="sr-only" aria-hidden="true">
                        <label for="demo_website_url">Website</label>
                        <input
                            type="text"
                            id="demo_website_url"
                            name="website_url"
                            value=""
                            tabindex="-1"
                            autocomplete="off"
                        >
                    </div>

                    <p class="sales-required-note"><span aria-hidden="true">*</span> Required fields</p>

                    <div class="sales-field-row sales-field-row--identity">
                        <div class="sales-field">
                            <label for="demo_first_name">First name <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="demo_first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                autocomplete="given-name"
                                placeholder="Avery"
                                required
                                aria-required="true"
                                @if ($errors->has('first_name')) aria-invalid="true" @endif
                                class="sales-input"
                            >
                        </div>

                        <div class="sales-field">
                            <label for="demo_last_name">Last name <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="demo_last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                autocomplete="family-name"
                                placeholder="Morgan"
                                required
                                aria-required="true"
                                @if ($errors->has('last_name')) aria-invalid="true" @endif
                                class="sales-input"
                            >
                        </div>
                    </div>

                    <div class="sales-field-row">
                        <div class="sales-field">
                            <label for="demo_business_email">Business email <span aria-hidden="true">*</span></label>
                            <input
                                type="email"
                                id="demo_business_email"
                                name="business_email"
                                value="{{ old('business_email') }}"
                                autocomplete="email"
                                placeholder="avery@example.com"
                                required
                                aria-required="true"
                                @if ($errors->has('business_email')) aria-invalid="true" @endif
                                class="sales-input"
                            >
                        </div>

                        <div class="sales-field">
                            <label for="demo_company_name">Company name <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="demo_company_name"
                                name="company_name"
                                value="{{ old('company_name') }}"
                                autocomplete="organization"
                                placeholder="Example Company"
                                required
                                aria-required="true"
                                @if ($errors->has('company_name')) aria-invalid="true" @endif
                                class="sales-input"
                            >
                        </div>
                    </div>

                    <div class="sales-field">
                        <label for="demo_interested_product">Product of interest <span aria-hidden="true">*</span></label>
                        <select
                            id="demo_interested_product"
                            name="interested_product"
                            data-consultation-select
                            aria-describedby="demo-product-hint"
                            required
                            aria-required="true"
                            @if ($errors->has('interested_product')) aria-invalid="true" @endif
                            class="sales-input"
                        >
                            <option value="">Choose a product</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product['slug'] }}"
                                    @selected($activeProductSlug === $product['slug'])
                                    data-use-case="{{ implode(' · ', array_slice($product['preview_highlights'], 0, 2)) }}"
                                >{{ $product['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p id="demo-product-hint" data-consultation-hint role="status" class="sales-product-hint">
                        <strong>Walkthrough topics</strong>
                        <span>{{ $activeProduct ? implode(' · ', array_slice($activeProduct['preview_highlights'], 0, 2)) : 'Select a product to see what you could explore.' }}</span>
                    </p>

                    <div class="sales-field">
                        <label for="demo_business_requirements">What would you like to automate? <span aria-hidden="true">*</span></label>
                        <textarea
                            id="demo_business_requirements"
                            name="business_requirements"
                            rows="3"
                            placeholder="For example, route booking enquiries to the right team."
                            required
                            aria-required="true"
                            @if ($errors->has('business_requirements')) aria-invalid="true" @endif
                            class="sales-input"
                        >{{ old('business_requirements') }}</textarea>
                    </div>

                    <details class="sales-optional-details" @if ($openOptional) open @endif>
                        <summary>Optional contact preferences <i data-lucide="chevron-down"></i></summary>
                        <div class="sales-field-row">
                            <div class="sales-field">
                                <label for="demo_preferred_contact_method">Preferred contact method</label>
                                <select
                                    id="demo_preferred_contact_method"
                                    name="preferred_contact_method"
                                    @if ($errors->has('preferred_contact_method')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                                    @foreach (($contact_methods ?? ['email' => 'Business Email']) as $methodKey => $methodLabel)
                                        <option value="{{ $methodKey }}" @selected(old('preferred_contact_method', 'email') === $methodKey)>{{ $methodLabel }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sales-field">
                                <label for="demo_preferred_language">Preferred language</label>
                                <select
                                    id="demo_preferred_language"
                                    name="preferred_language"
                                    @if ($errors->has('preferred_language')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                                    <option value="">Choose a language</option>
                                    @foreach ($languages as $language)
                                        <option value="{{ $language }}" @selected(old('preferred_language') === $language)>{{ $language }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sales-field">
                                <label for="demo_country_code">Dialing code</label>
                                <select
                                    id="demo_country_code"
                                    name="country_code"
                                    autocomplete="tel-country-code"
                                    @if ($errors->has('country_code')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                                    @foreach ($dial_codes as $code)
                                        <option value="{{ $code }}" @selected(old('country_code') === $code)>{{ $code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sales-field">
                                <label for="demo_phone_number">Phone number</label>
                                <input
                                    type="tel"
                                    id="demo_phone_number"
                                    name="phone_number"
                                    value="{{ old('phone_number') }}"
                                    autocomplete="tel-national"
                                    placeholder="555 0100"
                                    @if ($errors->has('phone_number')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                            </div>

                            <div class="sales-field">
                                <label for="demo_country">Country</label>
                                <select
                                    id="demo_country"
                                    name="country"
                                    autocomplete="country-name"
                                    @if ($errors->has('country')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                                    <option value="">Choose a country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country }}" @selected(old('country') === $country)>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </details>

                    <div class="sales-consent">
                        <input
                            type="checkbox"
                            id="demo_privacy_consent"
                            name="privacy_consent"
                            value="1"
                            @checked(old('privacy_consent'))
                            required
                            aria-required="true"
                            @if ($errors->has('privacy_consent')) aria-invalid="true" @endif
                        >
                        <label for="demo_privacy_consent">
                            I agree to share these details so FlowIQ can review my demo request (submitting does not confirm an appointment). <span aria-hidden="true">*</span>
                        </label>
                    </div>

                    <div class="sales-form-actions">
                        <button type="submit" data-contact-submit class="marketing-button marketing-button--pink">
                            Request a demo
                        </button>
                        <button type="reset" class="marketing-button marketing-button--outline">
                            Clear fields
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </section>
@endsection
