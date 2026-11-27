@extends('layouts.app')

@section('content')
    @php
        $demoUrl = route('demo.show', ['product' => $product['slug']]);
        $sample = $product['prompts'][0];
    @endphp

    <div class="bot-page">
        <section class="bot-hero marketing-dots" aria-labelledby="bot-heading">
            <div class="marketing-wrap bot-hero-layout">
                <div>
                    <p class="marketing-kicker"><span class="marketing-status-dot"></span> AI Chatbots · {{ $product['status'] }}</p>
                    <h1 id="bot-heading">{{ $product['hero']['headline'] }}</h1>
                    <p class="marketing-lede">{{ $product['hero']['description'] }}</p>
                    <div class="bot-actions">
                        <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
                        <a href="#interactive-demo" class="marketing-button marketing-button--outline">Try a conversation</a>
                    </div>
                </div>
                <figure class="bot-browser">
                    <div class="bot-browser-bar"><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><strong>Fieldnote Home</strong></div>
                    <div class="bot-browser-body">
                        <div class="bot-store">
                            <span>Fieldnote Home</span>
                            <strong>Objects for<br>everyday living.</strong>
                            <div class="bot-objects" aria-hidden="true"><div class="bot-vase"></div><div class="bot-bowl"></div></div>
                        </div>
                        <div class="bot-widget">
                            <header><i data-lucide="message-circle"></i><span><strong>Fieldnote assistant</strong><small>Store support preview</small></span></header>
                            <div class="bot-widget-chat">
                                <p class="bot-bubble bot-bubble--visitor">{{ $sample['question'] }}</p>
                                <p class="bot-bubble">{{ $sample['answer'] }}</p>
                                <span class="bot-source"><i data-lucide="book-open"></i> {{ $sample['source'] }}</span>
                            </div>
                        </div>
                    </div>
                    <figcaption>Website chat concept · Fictional store and conversation</figcaption>
                </figure>
            </div>
        </section>

        <section class="bot-section bot-surface" aria-labelledby="bot-features">
            <div class="marketing-wrap">
                <div class="bot-heading-row">
                    <div><p class="marketing-kicker">Intended capabilities</p><h2 id="bot-features">Give visitors a clear next step.</h2></div>
                    <p class="marketing-lede">Help people get to the right answer or the right person while keeping routine questions manageable for your team.</p>
                </div>
                <div class="bot-features">
                    @foreach ($product['features'] as [$icon, $title, $description])
                        <article><i data-lucide="{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                    @endforeach
                </div>
                <p class="bot-benefit"><strong>What this could improve</strong> Fewer repetitive questions, more consistent answers, and clearer support handoffs.</p>
            </div>
        </section>

        <section id="interactive-demo" class="bot-section" aria-labelledby="bot-demo-heading">
            <div class="marketing-wrap">
                <div class="bot-heading-row">
                    <div><p class="marketing-kicker">How it works</p><h2 id="bot-demo-heading">Try a website conversation.</h2></div>
                    <p class="marketing-lede">Choose a question to see an example answer from fictional store guidance or a handover to a teammate.</p>
                </div>
                <div class="bot-demo" data-bot-demo>
                    <script type="application/json" data-bot-prompts>{!! json_encode($product['prompts'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
                    <div class="bot-demo-bar"><strong>Fieldnote assistant</strong><span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span></div>
                    <div class="bot-demo-grid">
                        <div class="bot-demo-sidebar">
                            <ol class="bot-steps" aria-label="Assistant workflow">
                                @foreach ($product['steps'] as [$icon, $title, $description])
                                    <li data-bot-step><i data-lucide="{{ $icon }}"></i><div><strong>{{ $title }}</strong><small>{{ $description }}</small></div></li>
                                @endforeach
                            </ol>
                        </div>
                        <div class="bot-conversation">
                            <div class="bot-transcript" aria-label="Sample conversation">
                                <p class="bot-bubble">Hi! I’m the Fieldnote assistant. How can I help?</p>
                                <p class="bot-bubble bot-bubble--visitor" data-bot-question hidden></p>
                                <div class="bot-typing" data-bot-typing hidden aria-hidden="true"><span></span><span></span><span></span></div>
                                <div data-bot-response hidden>
                                    <p class="bot-bubble" data-bot-answer></p>
                                    <span class="bot-source"><i data-lucide="book-open"></i><span data-bot-source></span></span>
                                </div>
                            </div>
                            <div class="bot-controls">
                                <div class="bot-prompts" aria-label="Sample questions" role="group">
                                    @foreach ($product['prompts'] as $prompt)
                                        <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-bot-prompt="{{ $loop->index }}" disabled>{{ $prompt['label'] }}</button>
                                    @endforeach
                                </div>
                                <div class="bot-actions">
                                    <button type="button" class="marketing-button marketing-button--small marketing-button--pink" data-bot-replay disabled>Replay</button>
                                    <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-bot-reset disabled>Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="bot-outcome" data-bot-status>Choose a sample question to start the preview.</p>
                    <p class="sr-only" role="status" aria-atomic="true" data-bot-announcement></p>
                </div>
            </div>
        </section>

        <section class="bot-final" aria-labelledby="bot-final-heading">
            <div class="marketing-wrap">
                <h2 id="bot-final-heading">What do visitors ask you most?</h2>
                <p class="marketing-lede">Explore how a website assistant could handle everyday questions and give your team more context.</p>
                <a href="{{ $demoUrl }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
