@extends('layouts.app')

@section('content')
    <div class="about-page">
        <section class="product-hero marketing-dots" aria-labelledby="about-page-heading">
            <div class="marketing-wrap">
                <nav class="product-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">About us</span>
                </nav>

                <div class="product-hero-grid">
                    <div class="product-hero-copy">
                        <p class="marketing-kicker"><span class="marketing-status-dot" aria-hidden="true"></span> About FlowIQ</p>
                        <h1 id="about-page-heading">Automation that fits the way you work.</h1>
                        <p class="marketing-lede">FlowIQ is developing AI and automation products that help businesses answer customer questions, capture enquiries, and keep follow-ups organized.</p>
                        <div class="product-actions">
                            <a href="{{ route('products.index') }}" class="marketing-button marketing-button--pink">Explore Products</a>
                            <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">Book a Demo</a>
                        </div>
                    </div>

                    <figure class="about-workflow marketing-charcoal">
                        <figcaption>Our project workflow</figcaption>
                        <ol>
                            @foreach ($workflow as [$icon, $title, $description])
                                <li>
                                    <span class="about-workflow-icon"><i data-lucide="{{ $icon }}"></i></span>
                                    <div><strong>{{ $title }}</strong><p>{{ $description }}</p></div>
                                </li>
                            @endforeach
                        </ol>
                    </figure>
                </div>
            </div>
        </section>

        <x-products.landing-section heading-id="about-purpose" heading="Good automation makes the next step clear." surface>
            <div class="about-purpose-grid">
                <article>
                    <h3>Our Vision</h3>
                    <p>A business can keep up with everyday customer conversations and still give people the attention they need.</p>
                </article>
                <article>
                    <h3>Our Mission</h3>
                    <p>Build focused tools that simplify recurring work and give teams a clear place to review, confirm, and take over.</p>
                </article>
            </div>
        </x-products.landing-section>

        <x-products.landing-section heading-id="about-audience" label="Who we serve" heading="Teams that talk with customers every day." editorial>
            <dl>
                <div><dt>Retailers and online stores</dt><dd>Help customers find product information and get clear answers about orders or returns.</dd></div>
                <div><dt>Creators and marketing teams</dt><dd>Organize questions from posts, messages, and campaigns for follow-up.</dd></div>
                <div><dt>Clinics, studios, and service businesses</dt><dd>Gather booking preferences and give staff the details they need to confirm an appointment.</dd></div>
            </dl>
        </x-products.landing-section>

        <x-products.landing-section heading-id="about-products" label="What we’re building" heading="Five products in development." surface>
            <ul class="about-product-links">
                @foreach ($products as $product)
                    <li>
                        <a href="{{ route('products.show', $product['slug']) }}">
                            <i data-lucide="{{ $product['icon'] }}"></i>
                            <span>{{ $product['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-products.landing-section>

        <section class="product-final" aria-labelledby="about-final-heading">
            <div class="marketing-wrap">
                <h2 id="about-final-heading">Where could automation help your team?</h2>
                <p class="marketing-lede">Start with a customer question or a task your team handles repeatedly.</p>
                <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--pink">Book a Demo</a>
            </div>
        </section>
    </div>
@endsection
