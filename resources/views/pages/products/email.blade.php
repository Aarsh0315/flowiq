@extends('layouts.app')

@section('content')
    @php
        $scenario = $product['scenario'];
    @endphp
    <div class="product-landing">
        <x-products.landing-hero :product="$product">
            <x-slot:visual>
                <x-products.email-workspace :scenario="$scenario" />
            </x-slot:visual>
            <x-slot:caption>{{ $product['status'] }} · Fictional inbox and reply draft</x-slot:caption>
        </x-products.landing-hero>

        <x-products.landing-capabilities :features="$product['features']" heading="Give incoming email a clear next step.">
            <p><strong>What this could improve</strong> Less repetitive sorting, more consistent replies, and clearer follow-ups with a person still in control.</p>
        </x-products.landing-capabilities>

        <x-products.landing-section id="interactive-demo" heading-id="product-preview" label="How it works"
            heading="Follow a quote request." intro="Watch a fictional enquiry arrive, get classified, and become a draft ready for review.">
            <div class="product-demo marketing-charcoal em-demo" data-em-demo data-playback="idle">
                <div class="product-demo-toolbar">
                    <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span>
                    <div class="product-actions">
                        <button type="button" class="marketing-button marketing-button--small marketing-button--pink" data-em-start disabled>Start</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-em-pause disabled>Pause</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-em-reset disabled>Reset</button>
                    </div>
                </div>
                <ol class="em-workflow" aria-label="Email workflow">
                    @foreach ($product['steps'] as [$icon, $title, $description])
                        <li data-em-step>
                            <i data-lucide="{{ $icon }}"></i><div><strong>{{ $title }}</strong><small>{{ $description }}</small></div>
                            @unless ($loop->last)
                                <svg class="em-wire" viewBox="0 0 50 20" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0 2C25 2 25 18 50 18"/><path class="em-pulse" pathLength="100" d="M0 2C25 2 25 18 50 18"/>
                                </svg>
                            @endunless
                        </li>
                    @endforeach
                </ol>
                <div class="em-demo-visual"><x-products.email-workspace :scenario="$scenario" interactive /></div>
                <p class="em-outcome" role="status" aria-atomic="true" data-em-status>Start the preview to follow the quote request.</p>
            </div>
        </x-products.landing-section>

        <x-products.landing-details :product="$product"
            integration-heading="Connect inbox work to your team’s tools."
            integration-note="These are proposed connections for future development." />

        <x-products.landing-cta :product="$product" heading="Make your inbox work smarter.">
            Explore where a draft or clearer routing could help your team handle everyday messages.
        </x-products.landing-cta>
    </div>
@endsection
