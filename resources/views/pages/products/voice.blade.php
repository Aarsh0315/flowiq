@extends('layouts.app')

@section('content')
    @php($demoUrl = route('demo.show', ['product' => $product['slug']]))
    <div class="voice-page">
        <section class="voice-hero marketing-dots" aria-labelledby="voice-heading">
            <div class="marketing-wrap voice-hero-grid">
                <div>
                    <p class="marketing-kicker">FlowIQ / AI Voice Agents</p>
                    <h1 id="voice-heading">{{ $product['hero']['headline'] }}</h1>
                    <p class="marketing-lede">{{ $product['hero']['description'] }}</p>
                    <div class="voice-actions">
                        <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
                        <a href="#interactive-demo" class="marketing-button marketing-button--outline">Explore Interactive Preview</a>
                    </div>
                </div>
                <figure class="voice-hero-visual" data-voice-hero>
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
                    <figcaption>{{ $product['status'] }} · Fictional call · Silent preview</figcaption>
                </figure>
            </div>
        </section>

        <section class="voice-section voice-surface" aria-labelledby="voice-features">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Intended capabilities</p>
                <h2 id="voice-features">Give routine calls a clear next step.</h2>
                <div class="voice-features">
                    @foreach ($product['features'] as [$icon, $title, $description])
                        <article><i data-lucide="{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                    @endforeach
                </div>
                <p class="voice-benefits"><strong>What this could improve</strong> Less repetitive call handling, clearer appointment and enquiry details, and more organized follow-ups with your team in control.</p>
            </div>
        </section>

        <section id="interactive-demo" class="voice-section" aria-labelledby="voice-preview">
            <div class="marketing-wrap">
                <p class="marketing-kicker">How it works</p>
                <h2 id="voice-preview">Follow a sample appointment call.</h2>
                <p class="marketing-lede">Watch a fictional caller request a consultation and share a preferred time. The team keeps the final decision.</p>
                <div class="voice-demo" data-voice-demo data-playback="idle">
                    <div class="voice-toolbar">
                        <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation · Silent</span>
                        <div class="voice-actions">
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
            </div>
        </section>

        <section class="voice-section voice-surface" aria-labelledby="voice-integrations">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Potential integrations</p>
                <h2 id="voice-integrations">Carry call details into the next step.</h2>
                <div class="voice-integrations">
                    @foreach ($product['integrations'] as $integration)
                        <article>
                            @if ($integration['asset'])
                                <img src="{{ asset('images/ecosystem/' . $integration['asset'] . '.svg') }}" width="21" height="21" alt="">
                            @else
                                <i data-lucide="{{ $integration['icon'] }}"></i>
                            @endif
                            <div><h3>{{ $integration['name'] }}</h3><p>{{ $integration['role'] }}</p></div>
                        </article>
                    @endforeach
                </div>
                <p class="voice-note">These are proposed connections. Live voice services would require appropriate privacy, consent and telecommunications safeguards.</p>
            </div>
        </section>

        <section class="voice-section" aria-labelledby="voice-use-cases">
            <div class="marketing-wrap voice-editorial">
                <div><p class="marketing-kicker">Business use cases</p><h2 id="voice-use-cases">Where it could help.</h2></div>
                <dl>
                    @foreach ($product['use_cases'] as [$audience, $description])
                        <div><dt>{{ $audience }}</dt><dd>{{ $description }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section class="voice-section voice-surface" aria-labelledby="voice-faq">
            <div class="marketing-wrap voice-editorial">
                <div><p class="marketing-kicker">FAQ</p><h2 id="voice-faq">Common questions.</h2></div>
                <div>
                    @foreach ($product['faqs'] as $faq)
                        <details class="marketing-faq"><summary>{{ $faq['question'] }} <i data-lucide="chevron-down"></i></summary><p>{{ $faq['answer'] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="voice-final" aria-labelledby="voice-final-heading">
            <div class="marketing-wrap">
                <h2 id="voice-final-heading">Give your business a smarter voice.</h2>
                <p class="marketing-lede">Explore how a voice assistant could help your team handle everyday calls and keep track of follow-ups.</p>
                <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
