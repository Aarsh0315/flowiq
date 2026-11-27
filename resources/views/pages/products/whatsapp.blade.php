@extends('layouts.app')

@section('content')
    @php
        $hero = $product['hero'];
        $scenario = $product['demo_scenarios'][0];
        $steps = $product['workflow']['steps'];
        $demoUrl = $hero['primary_cta_url'];
    @endphp

    <div class="wa-page">
        <section class="wa-hero marketing-dots" aria-labelledby="wa-heading">
            <div class="marketing-wrap">
                <nav aria-label="Breadcrumb" class="wa-breadcrumb">
                    <a href="{{ route('products.index') }}">Products</a>
                    <i data-lucide="chevron-right"></i>
                    <span aria-current="page">{{ $product['name'] }}</span>
                </nav>
                <div class="wa-hero-grid">
                    <div class="wa-hero-copy">
                        <p class="marketing-kicker"><span class="marketing-status-dot"></span> WhatsApp Automation <span class="wa-status">· {{ $product['status'] }}</span></p>
                        <h1 id="wa-heading">{{ $hero['headline'] }}</h1>
                        <p class="marketing-lede">{{ $hero['description'] }}</p>
                        <div class="wa-actions">
                            <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
                            <a href="#interactive-demo" class="marketing-button marketing-button--outline">Try the preview</a>
                        </div>
                    </div>
                    <figure class="wa-hero-visual marketing-charcoal marketing-dots">
                        <svg class="wa-hero-path" viewBox="0 0 540 440" fill="none" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 246H96c70 0 62-112 134-112h310M0 326h108c68 0 59 55 132 55h300"/>
                            <circle cx="86" cy="246" r="4"/><circle cx="474" cy="134" r="4"/><circle cx="489" cy="381" r="4"/>
                        </svg>
                        <x-products.whatsapp-phone :scenario="$scenario" />
                        <div class="wa-visual-callout" aria-hidden="true">
                            <i data-lucide="clipboard-check"></i>
                            <div><strong>Visit enquiry</strong><span>Ready for follow-up</span></div>
                        </div>
                        <figcaption>Concept preview · Fictional conversation</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="wa-section wa-capabilities" aria-labelledby="wa-capabilities">
            <div class="marketing-wrap">
                <div class="wa-section-heading">
                    <div><p class="marketing-kicker">Capabilities</p><h2 id="wa-capabilities">Give every chat a next step.</h2></div>
                    <p class="marketing-lede">Handle the first response, keep useful details together, and give your team the context to step in.</p>
                </div>
                <div class="wa-feature-grid">
                    @foreach ($product['features'] as $feature)
                        <article>
                            <i data-lucide="{{ $feature['icon'] }}"></i>
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['description'] }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="wa-benefits">
                    <h3>What this could improve</h3>
                    <ul>
                        <li><i data-lucide="check-circle-2"></i> Less time spent repeating answers</li>
                        <li><i data-lucide="check-circle-2"></i> Fewer enquiry details lost in chat threads</li>
                        <li><i data-lucide="check-circle-2"></i> Clearer handoffs to your team</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="interactive-demo" class="wa-section wa-demo-section" aria-labelledby="wa-demo-heading">
            <div class="marketing-wrap">
                <div class="wa-section-heading">
                    <div><p class="marketing-kicker">How it works</p><h2 id="wa-demo-heading">Follow one enquiry.</h2></div>
                    <p class="marketing-lede">See how a fictional showroom visit request can become a clear follow-up for your team.</p>
                </div>
                <div class="wa-demo marketing-charcoal" data-product-demo-root data-product-demo-compact>
                    <script type="application/json" data-product-demo-config>{!! json_encode($product['demo_scenarios'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
                    <div class="wa-demo-toolbar">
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
                            <div class="wa-actions">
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
            </div>
        </section>

        <section class="wa-final" aria-labelledby="wa-final-heading">
            <div class="marketing-wrap">
                <h2 id="wa-final-heading">What would you automate in your inbox?</h2>
                <p class="marketing-lede">Explore use cases for WhatsApp Automation and preview the demo request form.</p>
                <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
