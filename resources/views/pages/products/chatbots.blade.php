@extends('layouts.app')

@section('content')
    @php
        $sample = $product['prompts'][0];
    @endphp

    <div class="product-landing">
        <x-products.landing-hero :product="$product">
            <x-slot:visual>
                <div class="bot-browser">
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
                </div>
            </x-slot:visual>
            <x-slot:caption>Website chat concept · Fictional store and conversation</x-slot:caption>
        </x-products.landing-hero>

        <x-products.landing-capabilities :features="$product['features']" heading="Give visitors a clear next step." intro="Help people get to the right answer or the right person while keeping routine questions manageable for your team.">
            <p><strong>What this could improve</strong> Fewer repetitive questions, more consistent answers, and clearer support handoffs.</p>
        </x-products.landing-capabilities>

        <x-products.landing-section id="interactive-demo" heading-id="product-preview" label="How it works"
            heading="Try a website conversation." intro="Choose a question to see an example answer from fictional store guidance or a handover to a teammate.">
            <div class="product-demo marketing-charcoal bot-demo" data-bot-demo>
                <script type="application/json" data-bot-prompts>{!! json_encode($product['prompts'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
                <div class="product-demo-toolbar"><strong>Fieldnote assistant</strong><span class="marketing-kicker"><span class="marketing-status-dot"></span> Fictional simulation</span></div>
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
                            <div class="product-actions">
                                <button type="button" class="marketing-button marketing-button--small marketing-button--pink" data-bot-replay disabled>Replay</button>
                                <button type="button" class="marketing-button marketing-button--small marketing-button--outline" data-bot-reset disabled>Reset</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="bot-outcome" data-bot-status>Choose a sample question to start the preview.</p>
                <p class="sr-only" role="status" aria-atomic="true" data-bot-announcement></p>
            </div>
        </x-products.landing-section>

        <x-products.landing-cta :product="$product" heading="What do visitors ask you most?">
            Explore how a website assistant could handle everyday questions and give your team more context.
        </x-products.landing-cta>
    </div>
@endsection
