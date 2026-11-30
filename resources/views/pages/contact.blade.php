@extends('layouts.app')

@section('content')
    <section class="product-hero contact-hero marketing-dots" aria-labelledby="contact-heading">
        <div class="marketing-wrap">
            <x-layout.breadcrumb current="Contact" />
            <div class="sales-layout">
                <div class="product-hero-copy">
                    <p class="marketing-kicker"><span class="marketing-status-dot"></span> Business enquiries</p>
                    <h1 id="contact-heading">Tell us how you work.</h1>
                    <p class="marketing-lede">{{ $website['contact_intro'] }}</p>
                    @php
                        $contact = array_filter([
                            'Email' => $website['business_email'],
                            'Phone' => $website['phone_number'],
                            'WhatsApp' => $website['whatsapp_number'],
                            'Address' => $website['business_address'],
                            'Business hours' => $website['business_hours'],
                        ]);
                    @endphp
                    @if ($contact)
                        <div class="sales-expectations">
                            <h2>Contact information</h2>
                            <dl class="grid gap-2 text-sm">
                                @foreach ($contact as $label => $value)
                                    @php
                                        $href = match ($label) {
                                            'Email' => 'mailto:'.str_replace('%40', '@', rawurlencode($value)),
                                            'Phone' => 'tel:'.preg_replace('/[^+0-9]/', '', $value),
                                            'WhatsApp' => 'https://wa.me/'.ltrim($value, '+'),
                                            default => null,
                                        };
                                    @endphp
                                    <div class="break-words">
                                        <dt class="font-semibold">{{ $label }}</dt>
                                        <dd class="whitespace-pre-line">@if ($href)<a class="underline" href="{{ $href }}">{{ $value }}</a>@else{{ $value }}@endif</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif
                    <div class="sales-expectations">
                        <h2>Exploring a specific product?</h2>
                        <p>Choose a product to see suggested topics and use cases for a walkthrough.</p>
                        <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">{{ $website['cta_text'] }}</a>
                    </div>
                </div>

                <div class="sales-panel">
                    <div class="sales-panel-heading">
                        <h2 id="flowiq-contact-form-title">Business enquiry</h2>
                        <p>Share your requirements and our team will review your enquiry.</p>
                    </div>

                    @if (session('contact_submitted'))
                        @php $submitted = session('contact_submitted'); @endphp
                        <div role="status" aria-live="polite" class="sales-feedback" style="margin-top: 14px;">
                            <strong style="display: block; font-weight: 640;">Thank you, {{ $submitted['full_name'] ?? 'there' }} — your enquiry has been received.</strong>
                            <span style="display: block; margin-top: 4px;">
                                Reference <code>{{ $submitted['reference'] ?? '' }}</code> has been logged for our team to review.
                            </span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="sales-feedback sales-feedback--error" style="margin-top: 14px;">
                            <strong style="display: block; font-weight: 640;">Please review your submission:</strong>
                            <ul style="margin-top: 4px; padding-left: 18px; list-style: disc;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        id="flowiq-contact-form"
                        method="POST"
                        action="{{ route('contact.store') }}"
                        aria-labelledby="flowiq-contact-form-title"
                        data-live-contact-form
                        style="scroll-margin-top: 210px;"
                        novalidate
                    >
                        @csrf

                        {{-- Honeypot spam protection trap --}}
                        <div class="sr-only" aria-hidden="true">
                            <label for="contact_website_url">Website</label>
                            <input
                                type="text"
                                id="contact_website_url"
                                name="website_url"
                                value=""
                                tabindex="-1"
                                autocomplete="off"
                            >
                        </div>

                        <p class="sales-required-note"><span aria-hidden="true">*</span> Required fields</p>

                        <div class="sales-field-row">
                            <div class="sales-field">
                                <label for="contact_full_name">Full name <span aria-hidden="true">*</span></label>
                                <input
                                    type="text"
                                    id="contact_full_name"
                                    name="full_name"
                                    value="{{ old('full_name') }}"
                                    autocomplete="name"
                                    placeholder="Avery Morgan"
                                    required
                                    aria-required="true"
                                    @if ($errors->has('full_name')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                            </div>

                            <div class="sales-field">
                                <label for="contact_business_email">Business email <span aria-hidden="true">*</span></label>
                                <input
                                    type="email"
                                    id="contact_business_email"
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
                                <label for="contact_company_name">Company name <span aria-hidden="true">*</span></label>
                                <input
                                    type="text"
                                    id="contact_company_name"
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

                            <div class="sales-field">
                                <label for="contact_enquiry_type">Enquiry focus <span aria-hidden="true">*</span></label>
                                <select
                                    id="contact_enquiry_type"
                                    name="enquiry_type"
                                    required
                                    aria-required="true"
                                    @if ($errors->has('enquiry_type')) aria-invalid="true" @endif
                                    class="sales-input"
                                >
                                    <option value="">Choose a topic</option>
                                    @foreach ($enquiry_types as $type)
                                        <option value="{{ $type }}" @selected(old('enquiry_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="sales-field">
                            <label for="contact_related_product">Product of interest <small>Optional</small></label>
                            <select
                                id="contact_related_product"
                                name="related_product"
                                @if ($errors->has('related_product')) aria-invalid="true" @endif
                                class="sales-input"
                            >
                                <option value="">Choose a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product['slug'] }}" @selected(old('related_product') === $product['slug'])>{{ $product['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sales-field">
                            <label for="contact_message">Project or workflow overview <span aria-hidden="true">*</span></label>
                            <textarea
                                id="contact_message"
                                name="message"
                                rows="3"
                                placeholder="Describe the task or customer interaction you’d like to improve."
                                required
                                aria-required="true"
                                @if ($errors->has('message')) aria-invalid="true" @endif
                                class="sales-input"
                            >{{ old('message') }}</textarea>
                        </div>

                        <div class="sales-consent">
                            <input
                                type="checkbox"
                                id="contact_privacy_consent"
                                name="privacy_consent"
                                value="1"
                                @checked(old('privacy_consent'))
                                required
                                aria-required="true"
                                @if ($errors->has('privacy_consent')) aria-invalid="true" @endif
                            >
                            <label for="contact_privacy_consent">
                                I agree to share these details so FlowIQ can review and respond to my business enquiry. <span aria-hidden="true">*</span>
                            </label>
                        </div>

                        <div class="sales-form-actions">
                            <button type="submit" data-contact-submit class="marketing-button marketing-button--pink">
                                Send enquiry
                            </button>
                            <button type="reset" class="marketing-button marketing-button--outline">
                                Clear fields
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
