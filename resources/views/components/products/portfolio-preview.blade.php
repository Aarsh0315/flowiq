@props(['product'])

<div {{ $attributes->class('portfolio-preview') }}>
    @switch ($product['slug'])
        @case('whatsapp-automation')
            <div class="portfolio-wa">
                <x-products.whatsapp-phone :scenario="$product['demo_scenarios'][0]" />
                <div class="portfolio-wa-steps">
                    <p><i data-lucide="message-circle"></i> Customer enquiry</p>
                    <p><i data-lucide="send"></i> Suggested reply</p>
                    <p><i data-lucide="clipboard-check"></i> Ready for follow-up</p>
                </div>
            </div>
            @break
        @case('instagram-automation')
            <div class="ig-visual-grid">
                <x-products.instagram-post :scenario="$product['scenario']" />
                <x-products.instagram-inbox :scenario="$product['scenario']" />
            </div>
            @break
        @case('ai-chatbots-and-assistants')
            @php($sample = $product['prompts'][0])
            <div class="bot-browser">
                <div class="bot-browser-bar"><strong>Fieldnote Home · Online shop</strong></div>
                <div class="bot-browser-body">
                    <div class="bot-store">
                        <span>Help centre</span>
                        <strong>Orders and returns</strong>
                        <div class="bot-objects" aria-hidden="true"><div class="bot-vase"></div><div class="bot-bowl"></div></div>
                    </div>
                    <div class="bot-widget">
                        <header><i data-lucide="bot"></i><strong>Website assistant</strong></header>
                        <div class="bot-widget-chat">
                            <p class="bot-bubble bot-bubble--visitor">{{ $sample['question'] }}</p>
                            <p class="bot-bubble">{{ $sample['answer'] }}</p>
                            <span class="bot-source"><i data-lucide="book-open"></i> {{ $sample['source'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @break
        @case('email-automation')
            <x-products.email-workspace :scenario="$product['scenario']" />
            @break
        @case('ai-voice-agents')
            <div class="portfolio-voice">
                <div class="voice-call-top">
                    <span><i data-lucide="phone-call"></i> Cedar Lane Studio</span>
                    <span class="voice-badge">Sample call</span>
                </div>
                <div class="voice-hero-wave marketing-dots">
                    <x-products.voice-waveform />
                    <span>Assistant speaking</span>
                </div>
                <div class="voice-hero-transcript">
                    @foreach (array_slice($product['transcript'], 1, 2) as [$speaker, $line])
                        <p><strong>{{ ucfirst($speaker) }}</strong> {{ $line }}</p>
                    @endforeach
                </div>
                <div class="voice-hero-action">
                    <i data-lucide="calendar"></i>
                    <div><strong>Appointment enquiry</strong><small>Awaiting human confirmation</small></div>
                </div>
            </div>
            @break
        @default
            <img src="{{ $product['image'] }}" alt="{{ $product['image_alt'] }}" width="680" height="440" loading="lazy">
    @endswitch
</div>
