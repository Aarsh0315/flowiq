@extends('layouts.app')

@section('content')
    @php
        $scenario = $product['scenario'];
        $demoUrl = route('demo.show', ['product' => $product['slug']]);
    @endphp
    <div class="em-page">
        <section class="em-hero marketing-dots" aria-labelledby="em-heading">
            <div class="marketing-wrap em-hero-grid">
                <div>
                    <p class="marketing-kicker">FlowIQ / Email Automation</p>
                    <h1 id="em-heading">{{ $product['hero']['headline'] }}</h1>
                    <p class="marketing-lede">{{ $product['hero']['description'] }}</p>
                    <div class="em-actions">
                        <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
                        <a href="#interactive-demo" class="marketing-button marketing-button--outline">Explore Interactive Preview</a>
                    </div>
                </div>
                <figure>
                    <x-products.email-workspace :scenario="$scenario" />
                    <figcaption>{{ $product['status'] }} · Fictional inbox and reply draft</figcaption>
                </figure>
            </div>
        </section>

        <section class="em-section em-surface" aria-labelledby="em-features">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Intended capabilities</p>
                <h2 id="em-features">Give incoming email a clear next step.</h2>
                <div class="em-features">
                    @foreach ($product['features'] as [$icon, $title, $description])
                        <article><i data-lucide="{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                    @endforeach
                </div>
                <p class="em-benefits"><strong>What this could improve</strong> Less repetitive sorting, more consistent replies, and clearer follow-ups with a person still in control.</p>
            </div>
        </section>

        <section id="interactive-demo" class="em-section" aria-labelledby="em-preview">
            <div class="marketing-wrap">
                <p class="marketing-kicker">How it works</p>
                <h2 id="em-preview">Follow a quote request.</h2>
                <p class="marketing-lede">Watch a fictional enquiry arrive, get classified, and become a draft ready for review.</p>

                <div class="em-demo" data-em-demo data-playback="idle">
                    <div class="em-toolbar">
                        <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span>
                        <div class="em-actions">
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
            </div>
        </section>

        <section class="em-section em-surface" aria-labelledby="em-integrations">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Potential integrations</p>
                <h2 id="em-integrations">Connect inbox work to your team’s tools.</h2>
                <div class="em-integrations">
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
                <p class="em-note">These are proposed connections for future development.</p>
            </div>
        </section>

        <section class="em-section" aria-labelledby="em-use-cases">
            <div class="marketing-wrap em-editorial">
                <div><p class="marketing-kicker">Business use cases</p><h2 id="em-use-cases">Where it could help.</h2></div>
                <dl>
                    @foreach ($product['use_cases'] as [$audience, $description])
                        <div><dt>{{ $audience }}</dt><dd>{{ $description }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section class="em-section em-surface" aria-labelledby="em-faq">
            <div class="marketing-wrap em-editorial">
                <div><p class="marketing-kicker">FAQ</p><h2 id="em-faq">Common questions.</h2></div>
                <div>
                    @foreach ($product['faqs'] as $faq)
                        <details class="marketing-faq"><summary>{{ $faq['question'] }} <i data-lucide="chevron-down"></i></summary><p>{{ $faq['answer'] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="em-final" aria-labelledby="em-final-heading">
            <div class="marketing-wrap">
                <h2 id="em-final-heading">Make your inbox work smarter.</h2>
                <p class="marketing-lede">Explore where a draft or clearer routing could help your team handle everyday messages.</p>
                <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
