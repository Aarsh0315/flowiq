@extends('layouts.app')

@section('content')
    @php
        $scenario = $product['scenario'];
        $demoUrl = route('demo.show', ['product' => $product['slug']]);
    @endphp

    <div class="ig-page">
        <section class="ig-hero marketing-dots" aria-labelledby="ig-heading">
            <div class="marketing-wrap ig-hero-grid">
                <div>
                    <p class="marketing-kicker">FlowIQ / Instagram Automation</p>
                    <h1 id="ig-heading">{{ $product['hero']['headline'] }}</h1>
                    <p class="marketing-lede">{{ $product['hero']['description'] }}</p>
                    <div class="ig-actions">
                        <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
                        <a href="#interactive-demo" class="marketing-button marketing-button--outline">Explore Interactive Preview</a>
                    </div>
                </div>
                <figure class="ig-hero-visual">
                    <div class="ig-visual-grid">
                        <x-products.instagram-post :scenario="$scenario" />
                        <x-products.instagram-inbox :scenario="$scenario" />
                    </div>
                    <figcaption>{{ $product['status'] }} · Fictional conversation</figcaption>
                </figure>
            </div>
        </section>

        <section class="ig-section ig-surface" aria-labelledby="ig-features">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Intended capabilities</p>
                <h2 id="ig-features">From public interest to personal follow-up.</h2>
                <div class="ig-features">
                    @foreach ($product['features'] as [$icon, $title, $description])
                        <article><i data-lucide="{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="interactive-demo" class="ig-section" aria-labelledby="ig-demo-heading">
            <div class="marketing-wrap">
                <p class="marketing-kicker">How it works</p>
                <h2 id="ig-demo-heading">Follow a comment into the inbox.</h2>
                <p class="marketing-lede">A shopper asks about a new lamp. See how the comment could become a draft reply and an enquiry for your team.</p>
                <div class="ig-demo" data-ig-demo data-phase="0">
                    <div class="ig-demo-toolbar">
                        <span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span>
                        <div class="ig-actions">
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
            </div>
        </section>

        <section class="ig-section ig-surface" aria-labelledby="ig-integrations">
            <div class="marketing-wrap">
                <p class="marketing-kicker">Potential integrations</p>
                <h2 id="ig-integrations">Connect conversations to the next action.</h2>
                <div class="ig-integrations">
                    @foreach ($product['integrations'] as ['asset' => $asset, 'name' => $name, 'role' => $description])
                        <article>
                            @if ($asset)
                                <img src="{{ asset('images/ecosystem/' . $asset . '.svg') }}" alt="" width="23" height="23">
                            @else
                                <i data-lucide="{{ $loop->last ? 'bot' : 'layers' }}"></i>
                            @endif
                            <div><h3>{{ $name }}</h3><p>{{ $description }}</p></div>
                        </article>
                    @endforeach
                </div>
                <p class="ig-policy">These integrations are proposed. Any live Instagram workflow would depend on Meta’s permissions and applicable messaging rules.</p>
            </div>
        </section>

        <section class="ig-section" aria-labelledby="ig-use-cases">
            <div class="marketing-wrap ig-editorial">
                <div><p class="marketing-kicker">Business use cases</p><h2 id="ig-use-cases">Where it could help.</h2></div>
                <dl>
                    @foreach ($product['use_cases'] as [$audience, $description])
                        <div><dt>{{ $audience }}</dt><dd>{{ $description }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section class="ig-section ig-surface" aria-labelledby="ig-faq">
            <div class="marketing-wrap ig-editorial">
                <div><p class="marketing-kicker">FAQ</p><h2 id="ig-faq">Common questions.</h2></div>
                <div>
                    @foreach ($product['faqs'] as $faq)
                        <details class="marketing-faq"><summary>{{ $faq['question'] }} <i data-lucide="chevron-down"></i></summary><p>{{ $faq['answer'] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ig-final" aria-labelledby="ig-final-heading">
            <div class="marketing-wrap">
                <h2 id="ig-final-heading">Make every interaction matter.</h2>
                <p class="marketing-lede">Explore a walkthrough focused on the enquiries your team handles every day.</p>
                <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
