@extends('layouts.app')

@section('content')
    <section class="product-hero contact-hero marketing-dots" aria-labelledby="contact-heading">
        <div class="marketing-wrap">
            <x-layout.breadcrumb current="Contact" />
            <div class="sales-layout">
                <div class="product-hero-copy">
                    <p class="marketing-kicker"><span class="marketing-status-dot"></span> Business enquiries</p>
                    <h1 id="contact-heading">Tell us how you work.</h1>
                    <p class="marketing-lede">Start with the kind of customer request or everyday task you’d like to make easier.</p>
                    <div class="sales-expectations">
                        <h2>Exploring a specific product?</h2>
                        <p>Choose one of the five products to see suggested topics and use cases for a walkthrough.</p>
                        <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">Book a Demo</a>
                    </div>
                </div>

                <x-forms.preview-panel title="Business enquiry" id="flowiq-contact-preview-form" description="Live enquiries are not yet available. You can explore this form using fictional details.">
                    <p class="sales-required-note"><span aria-hidden="true">*</span> Required for preview</p>
                    <div class="sales-field-row">
                        <x-forms.preview-field id="contact_full_name" field="full_name" label="Full name" autocomplete="name" placeholder="Avery Morgan" required />
                        <x-forms.preview-field id="contact_business_email" field="business_email" label="Business email" type="email" autocomplete="email" placeholder="avery@example.com" required />
                        <x-forms.preview-field id="contact_company_name" field="company_name" label="Company name" autocomplete="organization" placeholder="Example Company" required />
                        <x-forms.preview-field id="contact_enquiry_type" field="enquiry_type" label="Enquiry focus" type="select" required>
                            <option value="">Choose a topic</option>
                            @foreach ($enquiry_types as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach
                        </x-forms.preview-field>
                    </div>
                    <x-forms.preview-field id="contact_related_product" field="related_product" label="Product of interest" type="select" optional>
                        <option value="">Choose a product</option>
                        @foreach ($products as $product)<option value="{{ $product['slug'] }}">{{ $product['name'] }}</option>@endforeach
                    </x-forms.preview-field>
                    <x-forms.preview-field id="contact_message" field="message" label="Project or workflow overview" type="textarea" placeholder="Describe the task or customer interaction you’d like to improve." required />
                    <x-forms.preview-actions prefix="contact" action="Preview enquiry" />
                </x-forms.preview-panel>
            </div>
        </div>
    </section>
@endsection
