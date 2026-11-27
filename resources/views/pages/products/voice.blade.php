@extends('layouts.app')

@section('content')
    <div class="product-landing">
        <x-products.landing-hero :product="$product">
            <x-slot:visual data-voice-hero>
                <div class="voice-call-top"><span><i data-lucide="phone-call"></i> Incoming call</span><span class="voice-badge">Sample call · 00:04</span></div>
                <div class="voice-hero-wave marketing-dots">
                    <x-products.voice-waveform />
                    <span>Voice assistant speaking</span>
                </div>
                <div class="voice-hero-transcript">
                    @foreach (array_slice($product['transcript'], 1, 2) as [$speaker, $line])
                        <p><strong>{{ ucfirst($speaker) }}</strong> {{ $line }}</p>
                    @endforeach
                </div>
                <div class="voice-hero-action"><i data-lucide="calendar"></i><div><strong>Appointment enquiry</strong><small>Ready for the team to confirm</small></div></div>
            </x-slot:visual>
            <x-slot:caption>{{ $product['status'] }} · Fictional call · Silent preview</x-slot:caption>
        </x-products.landing-hero>

        <x-products.landing-capabilities :features="$product['features']" heading="Give routine calls a clear next step.">
            <p><strong>What this could improve</strong> Less repetitive call handling, clearer appointment and enquiry details, and more organized follow-ups with your team in control.</p>
        </x-products.landing-capabilities>

        <x-products.landing-section id="interactive-demo" heading-id="product-preview" label="How it works"
            heading="Follow a sample appointment call." intro="Watch a fictional caller request a consultation and share a preferred time. The team keeps the final decision.">
            <div class="product-demo marketing-charcoal voice-demo" data-voice-demo data-playback="idle">
                <div class="product-demo-toolbar">
                    <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation · Silent</span>
                    <div class="product-actions">
                        <button type="button" class="marketing-button marketing-button--small marketing-button--pink" data-voice-start disabled>Start</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-voice-pause disabled>Pause</button>
                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-voice-reset disabled>Reset</button>
                    </div>
                </div>
                <ol class="voice-steps" aria-label="Voice assistant workflow">
                    @foreach ($product['steps'] as [$icon, $title, $description])
                        <li data-voice-step>
                            <i data-lucide="{{ $icon }}"></i><div><strong>{{ $title }}</strong><small>{{ $description }}</small></div>
                            @unless ($loop->last)
                                <svg class="voice-wire" viewBox="0 0 50 20" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0 2C25 2 25 18 50 18"/><path class="voice-pulse" pathLength="100" d="M0 2C25 2 25 18 50 18"/>
                                </svg>
                            @endunless
                        </li>
                    @endforeach
                </ol>
                <div class="voice-call-grid">
                    <div class="voice-console marketing-dots">
                        <div class="voice-call-top"><span><i data-lucide="phone-call"></i> Cedar Lane Studio</span><time data-voice-duration aria-label="Simulated call duration">00:00</time></div>
                        <x-products.voice-waveform />
                        <p class="voice-speaker" data-voice-speaker>Ready for a sample call</p>
                    </div>
                    <div class="voice-transcript">
                        <h3>Simulated transcript</h3>
                        <p data-voice-empty>The conversation will appear here.</p>
                        <ol>
                            @foreach ($product['transcript'] as [$speaker, $line])
                                <li data-voice-line data-speaker="{{ $speaker }}" hidden><strong>{{ ucfirst($speaker) }}</strong> <span>{{ $line }}</span></li>
                            @endforeach
                        </ol>
                    </div>
                </div>
                <div class="voice-summary" data-voice-summary hidden>
                    <i data-lucide="clipboard-check"></i>
                    <div><strong>Design consultation requested</strong><p>Thursday after 2 pm · Awaiting human confirmation</p></div>
                </div>
                <p class="voice-outcome" role="status" aria-atomic="true" data-voice-status>Start the preview to follow the request.</p>
            </div>
        </x-products.landing-section>

        <x-products.landing-details :product="$product"
            integration-heading="Carry call details into the next step."
            integration-note="These are proposed connections. Live voice services would require appropriate privacy, consent and telecommunications safeguards." />

        <x-products.landing-cta :product="$product" heading="Give your business a smarter voice.">
            Explore how a voice assistant could help your team handle everyday calls and keep track of follow-ups.
        </x-products.landing-cta>
    </div>
@endsection
