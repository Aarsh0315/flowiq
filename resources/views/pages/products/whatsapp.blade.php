@extends('layouts.app')

@section('content')
    @php
        $scenario = $product['demo_scenarios'][0];
        $steps = $product['workflow']['steps'];
        $features = array_map(fn ($feature) => [$feature['icon'], $feature['title'], $feature['description']], $product['features']);
    @endphp

    <div class="product-landing">
        <x-products.landing-hero :product="$product">
            <x-slot:visual class="wa-hero-visual">
                <svg class="wa-hero-path" viewBox="0 0 540 440" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 246H96c70 0 62-112 134-112h310M0 326h108c68 0 59 55 132 55h300"/>
                    <circle cx="86" cy="246" r="4"/><circle cx="474" cy="134" r="4"/><circle cx="489" cy="381" r="4"/>
                </svg>
                <x-products.whatsapp-phone :scenario="$scenario" />
                <div class="wa-visual-callout" aria-hidden="true">
                    <i data-lucide="clipboard-check"></i>
                    <div><strong>Visit enquiry</strong><span>Ready for follow-up</span></div>
                </div>
            </x-slot:visual>
            <x-slot:caption>Concept preview · Fictional conversation</x-slot:caption>
        </x-products.landing-hero>

        <x-products.landing-capabilities :features="$features" heading="Give every chat a next step." intro="Handle the first response, keep useful details together, and give your team the context to step in.">
            <h3>What this could improve</h3>
            <ul>
                <li><i data-lucide="check-circle-2"></i> Less time spent repeating answers</li>
                <li><i data-lucide="check-circle-2"></i> Fewer enquiry details lost in chat threads</li>
                <li><i data-lucide="check-circle-2"></i> Clearer handoffs to your team</li>
            </ul>
        </x-products.landing-capabilities>

        <x-products.landing-section id="interactive-demo" heading-id="product-preview" label="How it works"
            heading="Follow one enquiry." intro="See how a fictional showroom visit request can become a clear follow-up for your team.">
            <div class="product-demo marketing-charcoal wa-demo" data-product-demo-root data-product-demo-compact>
                <script type="application/json" data-product-demo-config>{!! json_encode($product['demo_scenarios'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
                <div class="product-demo-toolbar">
                    <strong><i data-lucide="message-circle"></i> Showroom visit</strong>
                    <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span>
                </div>
                <div class="wa-demo-grid">
                    <div class="wa-demo-instructions">
                        <ol class="wa-steps">
                            @foreach ($steps as $step)
                                <li data-wf-step="{{ $step['step'] }}">
                                    <span class="wa-step-icon"><i data-lucide="{{ $step['icon'] }}"></i></span>
                                    <div><h3>{{ $step['title'] }}</h3><p>{{ $step['subtitle'] }}</p></div>
                                </li>
                            @endforeach
                        </ol>
                        <div class="product-actions">
                            <button type="button" class="marketing-button marketing-button--pink" data-demo-start disabled>
                                <i data-lucide="play"></i><span data-demo-start-label>Start preview</span>
                            </button>
                            <button type="button" class="marketing-button marketing-button--outline" data-demo-reset disabled>Reset</button>
                        </div>
                    </div>
                    <div class="wa-demo-visual marketing-dots">
                        <x-products.whatsapp-phone :scenario="$scenario" interactive />
                    </div>
                </div>
                <div class="wa-demo-outcome" role="status" aria-atomic="true">
                    <p data-chat-ready-hint>Start the preview to see the reply and follow-up details.</p>
                    <p data-chat-sync class="hidden"><i data-lucide="check-circle-2"></i><span><strong>Enquiry captured.</strong> {{ $scenario['final_outcome'] }}</span></p>
                </div>
            </div>
        </x-products.landing-section>

        <x-products.landing-cta :product="$product" heading="What would you automate in your inbox?">
            Explore use cases for WhatsApp Automation and preview the demo request form.
        </x-products.landing-cta>
    </div>
@endsection
