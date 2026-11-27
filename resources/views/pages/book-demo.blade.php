@extends('layouts.app')

@section('content')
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

            <x-forms.preview-panel title="Book a Demo" id="flowiq-book-demo-preview-form" description="Live demo booking is not yet available. You can explore this form using fictional details.">
                <p class="sales-required-note"><span aria-hidden="true">*</span> Required for preview</p>
                <div class="sales-field-row sales-field-row--identity">
                    <x-forms.preview-field id="demo_first_name" field="first_name" label="First name" autocomplete="given-name" placeholder="Avery" required />
                    <x-forms.preview-field id="demo_last_name" field="last_name" label="Last name" autocomplete="family-name" placeholder="Morgan" required />
                </div>
                <div class="sales-field-row">
                    <x-forms.preview-field id="demo_business_email" field="business_email" label="Business email" type="email" autocomplete="email" placeholder="avery@example.com" required />
                    <x-forms.preview-field id="demo_company_name" field="company_name" label="Company name" autocomplete="organization" placeholder="Example Company" required />
                </div>
                <x-forms.preview-field id="demo_interested_product" field="interested_product" label="Product of interest" type="select" data-consultation-select aria-describedby="demo-product-hint" required>
                    <option value="">Choose a product</option>
                    @foreach ($products as $product)
                        <option value="{{ $product['slug'] }}" @selected(($selectedProduct['slug'] ?? null) === $product['slug']) data-use-case="{{ implode(' · ', array_slice($product['preview_highlights'], 0, 2)) }}">{{ $product['name'] }}</option>
                    @endforeach
                </x-forms.preview-field>
                <p id="demo-product-hint" data-consultation-hint role="status" class="sales-product-hint">
                    <strong>Walkthrough topics</strong> <span>{{ $selectedProduct ? implode(' · ', array_slice($selectedProduct['preview_highlights'], 0, 2)) : 'Select a product to see what you could explore.' }}</span>
                </p>
                <x-forms.preview-field id="demo_business_requirements" field="business_requirements" label="What would you like to automate?" type="textarea" placeholder="For example, route booking enquiries to the right team." required />
                <details class="sales-optional-details">
                    <summary>Optional contact preferences <i data-lucide="chevron-down"></i></summary>
                    <div class="sales-field-row">
                        <x-forms.preview-field id="demo_country_code" field="country_code" label="Dialing code" type="select" autocomplete="tel-country-code">
                            @foreach ($dial_codes as $code)<option value="{{ $code }}">{{ $code }}</option>@endforeach
                        </x-forms.preview-field>
                        <x-forms.preview-field id="demo_phone_number" field="phone_number" label="Phone number" type="tel" autocomplete="tel-national" placeholder="555 0100" />
                        <x-forms.preview-field id="demo_country" field="country" label="Country" type="select" autocomplete="country-name">
                            <option value="">Choose a country</option>
                            @foreach ($countries as $country)<option value="{{ $country }}">{{ $country }}</option>@endforeach
                        </x-forms.preview-field>
                        <x-forms.preview-field id="demo_preferred_language" field="preferred_language" label="Preferred language" type="select">
                            <option value="">Choose a language</option>
                            @foreach ($languages as $language)<option value="{{ $language }}">{{ $language }}</option>@endforeach
                        </x-forms.preview-field>
                    </div>
                </details>
                <x-forms.preview-actions prefix="demo" action="Preview demo request" />
            </x-forms.preview-panel>
        </div>
    </section>
@endsection
