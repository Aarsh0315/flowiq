@props(['products', 'workflows'])

@php
    $examples = [
        'whatsapp-automation' => ['Shop owners', 'Turn a showroom enquiry into a follow-up.', 'A customer asks about a visit. The team gets the preferred day with the conversation attached.'],
        'instagram-automation' => ['Creators and brands', 'Follow up on interest from a post.', 'A product question becomes a suggested DM and a next step for the team.'],
        'ai-chatbots-and-assistants' => ['Online retailers', 'Answer a question while the customer is browsing.', 'A website assistant can explain the returns policy and direct unusual questions to support.'],
        'email-automation' => ['Sales teams', 'Bring a quote request to the right person.', 'Flag the enquiry, prepare a draft, and leave the decision to send with the team.'],
        'ai-voice-agents' => ['Service businesses', 'Capture an appointment preference during a call.', 'Staff have the details they need to review the request and confirm a time.'],
    ];
@endphp

<section class="home-use-case-strip" aria-labelledby="home-use-case-strip-heading">
    <div class="marketing-wrap home-use-case-strip-heading">
        <h2 id="home-use-case-strip-heading">Automation in everyday work.</h2>
        <button type="button" class="marketing-button marketing-button--small marketing-button--outline"
            data-use-case-motion hidden>Pause animation</button>
    </div>
    <div class="home-use-case-strip-window" data-use-case-strip tabindex="0" role="region" aria-label="Illustrative product use cases">
        <div class="home-use-case-strip-track">
            @for ($copy = 0; $copy < 4; $copy++)
                <ul class="home-use-case-strip-list" @if ($copy > 0) aria-hidden="true" @endif>
                    @foreach ($products as $product)
                        @php
                            [$audience, $title, $description] = $examples[$product['slug']]
                                ?? ['Business teams', $product['headline'], $product['short_description']];
                            $style = match ($product['slug']) {
                                'whatsapp-automation' => 'workflow-light',
                                'email-automation' => 'workflow-dark',
                                'ai-chatbots-and-assistants', 'ai-voice-agents' => 'light',
                                default => 'dark',
                            };
                        @endphp
                        <li @class(['home-use-case-strip-card', 'home-use-case-strip-card--' . $style])>
                            @if (str_starts_with($style, 'workflow-') && isset($workflows[$product['slug']]))
                                <x-sections.flow-diagram :steps="$workflows[$product['slug']]['steps']" :icon="$product['icon']" compact />
                            @endif
                            <div class="home-use-case-card-copy">
                                <h3>{{ $title }}</h3>
                                <p>{{ $description }}</p>
                                <span class="home-use-case-product"><span class="marketing-status-dot" aria-hidden="true"></span>{{ $product['name'] }} · {{ $audience }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
