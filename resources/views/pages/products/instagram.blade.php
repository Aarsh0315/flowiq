@extends('layouts.app')

@section('content')
    @php
        $scenario = $product['scenario'];
    @endphp

    <div class="product-landing">
        <x-products.landing-hero :product="$product">
            <x-slot:visual>
                <div class="ig-visual-grid">
                    <x-products.instagram-post :scenario="$scenario" />
                    <x-products.instagram-inbox :scenario="$scenario" />
                </div>
            </x-slot:visual>
            <x-slot:caption>{{ $product['status'] }} · Fictional conversation</x-slot:caption>
        </x-products.landing-hero>

        <x-products.landing-capabilities :features="$product['features']" heading="From public interest to personal follow-up." />

        <x-products.landing-section id="interactive-demo" heading-id="product-preview" label="How it works"
            heading="Follow a comment into the inbox." intro="A shopper asks about a new lamp. See how the comment could become a draft reply and an enquiry for your team.">
            <div class="product-demo marketing-charcoal ig-demo" data-ig-demo data-phase="0">
                <div class="product-demo-toolbar">
                    <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span>
                    <div class="product-actions">
                        <button type="button" class="marketing-button marketing-button--small marketing-button--pink" data-ig-start disabled>Start</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-ig-pause disabled>Pause</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-ig-reset disabled>Reset</button>
                    </div>
                </div>

                <ol class="ig-workflow" aria-label="Comment-to-DM workflow">
                    @foreach ($product['steps'] as [$icon, $title, $description])
                        <li data-ig-step>
                            <i data-lucide="{{ $icon }}"></i>
                            <div><strong>{{ $title }}</strong><small>{{ $description }}</small></div>
                            @unless ($loop->last)
                                <svg class="ig-wire" viewBox="0 0 50 20" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path d="M0 2C25 2 25 18 50 18"/><path class="ig-pulse" pathLength="100" d="M0 2C25 2 25 18 50 18"/>
                                </svg>
                            @endunless
                        </li>
                    @endforeach
                </ol>

                <div class="ig-demo-visual ig-visual-grid">
                    <x-products.instagram-post :scenario="$scenario" interactive />
                    <x-products.instagram-inbox :scenario="$scenario" interactive />
                </div>
                <p class="ig-demo-status" role="status" aria-atomic="true" data-ig-status data-outcome="{{ $scenario['outcome'] }}">Start the preview to follow the enquiry.</p>
            </div>
        </x-products.landing-section>

        <x-products.landing-details :product="$product"
            integration-heading="Connect conversations to the next action."
            integration-note="These integrations are proposed. Any live Instagram workflow would depend on Meta’s permissions and applicable messaging rules." />

        <x-products.landing-cta :product="$product" heading="Make every interaction matter.">
            Explore a walkthrough focused on the enquiries your team handles every day.
        </x-products.landing-cta>
    </div>
@endsection
