@extends('layouts.app')

@section('content')
    <x-sections.workflow-hero :products="array_values(array_filter($featuredProducts, fn ($product) => isset($workflows[$product['slug']])))" :workflows="$workflows" />

    <section class="marketing-intro">
        <div class="marketing-wrap marketing-intro-grid">
            <h2>{{ $intro['heading'] }}</h2>
            <p>{{ $intro['description'] }}</p>
        </div>
    </section>

    <x-sections.product-showcase :products="$featuredProducts" :workflows="$workflows" />
    <x-sections.application-ecosystem :applications="$applications" />
    <x-sections.business-solutions />

    <section class="marketing-section marketing-benefits" aria-labelledby="benefits-heading">
        <div class="marketing-wrap">
            <p class="marketing-kicker">Capabilities and benefits</p>
            <h2 id="benefits-heading">Less busywork between conversations.</h2>
            <div class="benefit-grid">
                @foreach ($benefits as $benefit)
                    <article>
                        <i data-lucide="{{ $benefit['icon'] }}"></i>
                        <h3>{{ $benefit['title'] }}</h3>
                        <p>{{ $benefit['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.automation-experience />

    <section class="marketing-section" aria-labelledby="audiences-heading">
        <div class="marketing-wrap audience-grid">
            <div>
                <p class="marketing-kicker">Who it’s for</p>
                <h2 id="audiences-heading">Built around the way you work.</h2>
                <p class="marketing-lede">Different businesses get different questions. The right automation starts with the requests you handle every week.</p>
            </div>
            <dl>
                @foreach ([
                    'Small and medium businesses' => 'Keep enquiries organized across a small team.',
                    'E-commerce brands' => 'Help customers with product and order questions.',
                    'Content creators' => 'Respond to product interest after a post.',
                    'Marketing agencies' => 'Capture campaign enquiries for a timely follow-up.',
                    'Clinics and appointment-based businesses' => 'Handle routine booking enquiries and flag exceptions.',
                    'Professional service businesses' => 'Collect consultation details before a first call.',
                ] as $audience => $description)
                    <div><dt>{{ $audience }}</dt><dd>{{ $description }}</dd></div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="marketing-section marketing-approach" aria-labelledby="why-heading">
        <div class="marketing-wrap">
            <div class="marketing-section-heading marketing-split-heading">
                <div>
                    <p class="marketing-kicker">Why FlowIQ</p>
                    <h2 id="why-heading">Clear by design.</h2>
                </div>
                <p class="marketing-lede">Start with a business need, make each step understandable, and keep important decisions with people.</p>
            </div>
            <div class="approach-grid">
                <article><i data-lucide="message-square"></i><h3>Understand the conversation</h3><p>Use context from the customer’s question to guide the next step.</p></article>
                <article><i data-lucide="workflow"></i><h3>Connect the work</h3><p>Carry useful details from the conversation into the tools where your team follows up.</p></article>
                <article><i data-lucide="user-check"></i><h3>Make room for judgment</h3><p>Let teammates review drafts and handle requests that need a person.</p></article>
            </div>
        </div>
    </section>

    <section class="marketing-vision marketing-charcoal marketing-dots" aria-labelledby="vision-heading">
        <div class="marketing-wrap">
            <p class="marketing-kicker">Our vision</p>
            <h2 id="vision-heading">Good automation makes the next step feel obvious.</h2>
            <a href="{{ route('about.index') }}" class="marketing-button marketing-button--outline">About FlowIQ</a>
        </div>
    </section>

    <section class="marketing-section" aria-labelledby="faq-heading">
        <div class="marketing-wrap faq-grid">
            <div><p class="marketing-kicker">FAQ</p><h2 id="faq-heading">Good to know.</h2></div>
            <div>
                @foreach ($faqs as $faq)
                    <details class="marketing-faq">
                        <summary>{{ $faq['question'] }} <i data-lucide="chevron-down"></i></summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="marketing-final marketing-dots" aria-labelledby="final-heading">
        <div class="marketing-wrap">
            <h2 id="final-heading">What would you automate first?</h2>
            <p class="marketing-lede">Start with a product and tell us which everyday requests you’d like to make easier.</p>
            <a href="{{ route('demo.show') }}" class="marketing-button">Book a Demo</a>
        </div>
    </section>
@endsection
