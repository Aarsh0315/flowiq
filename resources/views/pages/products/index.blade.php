@extends('layouts.app')

@section('content')
    <section class="catalogue-intro product-hero marketing-dots" aria-labelledby="catalogue-heading">
        <div class="marketing-wrap">
            <x-layout.breadcrumb current="Products" />
            <div class="product-hero-copy catalogue-intro-copy">
                <p class="marketing-kicker"><span class="marketing-status-dot" aria-hidden="true"></span> FlowIQ product suite</p>
                <h1 id="catalogue-heading">Explore FlowIQ products.</h1>
                <p class="marketing-lede">Explore automation products for the conversations and enquiries your team handles every day.</p>
                <div class="product-actions">
                    <a href="#product-catalogue" class="marketing-button marketing-button--pink">Explore Products</a>
                    <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">{{ $website['cta_text'] }}</a>
                </div>
            </div>
        </div>
    </section>

    <section id="product-catalogue" class="marketing-wrap catalogue-grid" aria-label="FlowIQ products">
        @forelse ($products as $product)
            <article class="catalogue-card" id="product-{{ $product['slug'] }}">
                <div class="catalogue-preview marketing-charcoal marketing-dots">
                    <x-products.portfolio-preview :product="$product" />
                </div>
                <div class="catalogue-card-copy">
                    <p class="catalogue-status"><span class="marketing-status-dot"></span>{{ $product['status'] }}</p>
                    <h2>{{ $product['name'] }}</h2>
                    <p>{{ $product['short_description'] }}</p>
                    <ul class="catalogue-capabilities" aria-label="Planned capabilities">
                        @foreach (array_slice($product['preview_highlights'] ?? [], 0, 3) as $highlight)
                            <li><i data-lucide="check-circle-2"></i><span>{{ $highlight }}</span></li>
                        @endforeach
                    </ul>
                    @if ($product['has_dedicated_page'])
                        <a class="catalogue-product-link" href="{{ route('products.show', $product['slug']) }}">Explore {{ $product['name'] }}</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="marketing-lede">No products are currently listed. <a href="{{ route('contact.index') }}">Contact us</a> to discuss your needs.</p>
        @endforelse
    </section>

    <section class="catalogue-use-cases" aria-labelledby="catalogue-use-cases-heading">
        <div class="marketing-wrap">
            <div class="catalogue-use-cases-heading">
                <div>
                    <p class="marketing-kicker">Where it could help</p>
                    <h2 id="catalogue-use-cases-heading">Start with a task your team repeats.</h2>
                </div>
                <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">{{ $website['cta_text'] }}</a>
            </div>
            <div class="catalogue-examples">
                <article>
                    <i data-lucide="message-circle"></i>
                    <h3>Respond to everyday questions</h3>
                    <p>Give visitors clear answers about products, orders, and opening hours across your site and messaging channels.</p>
                </article>
                <article>
                    <i data-lucide="calendar"></i>
                    <h3>Capture enquiries and booking preferences</h3>
                    <p>Collect the reason for a call or message and the customer’s preferred time so your team can follow up.</p>
                </article>
                <article>
                    <i data-lucide="mail"></i>
                    <h3>Prepare replies for review</h3>
                    <p>Organize quote requests and support emails, then give your team a draft they can review before sending.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="catalogue-audience" aria-labelledby="catalogue-audience-heading">
        <div class="marketing-wrap catalogue-audience-layout">
            <div>
                <p class="marketing-kicker">Who we serve</p>
                <h2 id="catalogue-audience-heading">For teams that talk with customers every day.</h2>
                <p class="marketing-lede">FlowIQ is building for small and growing businesses that need a clearer way to handle enquiries across channels.</p>
            </div>
            <dl>
                <div><dt>Retail and e-commerce</dt><dd>Answer product questions, prepare quote replies, and guide customers on returns.</dd></div>
                <div><dt>Creators and marketing teams</dt><dd>Turn interest from social posts into conversations your team can follow up on.</dd></div>
                <div><dt>Clinics, studios, and local services</dt><dd>Collect appointment preferences and pass them to the right person to confirm.</dd></div>
                <div><dt>Professional services and support teams</dt><dd>Organize incoming requests and keep enough context for a useful human handover.</dd></div>
            </dl>
        </div>
    </section>
@endsection
