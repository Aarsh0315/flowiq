@extends('layouts.app')

@section('content')
    @php
        $hero = $product['hero'] ?? [];
        $problemSolution = $product['problem_solution'] ?? [];
        $spotlights = $product['editorial_spotlights'] ?? [];
        $features = $product['features'] ?? [];
        $useCases = $product['use_cases'] ?? [];
        $integrations = $product['integrations'] ?? [];
        $relatedProducts = $product['related_products'] ?? [];
    @endphp

    {{-- 1. Flagship Product Hero (Split Layout + Breadcrumbs + Three.js Stage + Smartphone Preview) --}}
    <section
        aria-labelledby="product-hero-heading"
        style="background: radial-gradient(circle at 82% 24%, rgba(16, 185, 129, 0.09), transparent 44%), var(--hero-surface);"
        class="relative overflow-hidden border-b border-[var(--border-subtle)] pt-8 pb-16 sm:pt-10 sm:pb-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Accessible Breadcrumb Navigation --}}
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-[var(--accent-primary)]">Home</a>
                    </li>
                    <li aria-hidden="true">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="transition-colors hover:text-[var(--accent-primary)]">Products</a>
                    </li>
                    <li aria-hidden="true">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">
                        {{ $product['name'] }}
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
                {{-- Left Column: Product Value Proposition & Conversion CTAs --}}
                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#10B981]/35 bg-[#10B981]/10 px-3.5 py-1.5 text-xs font-semibold text-[#059669] dark:text-[#34D399]">
                        <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                        <span>{{ $hero['eyebrow'] ?? ($product['name'] . ' · ' . $product['status']) }}</span>
                    </div>

                    <h1
                        id="product-hero-heading"
                        class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:text-[3.35rem] lg:leading-[1.08]"
                    >
                        {{ $hero['headline'] ?? $product['headline'] }}
                    </h1>

                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)]">
                        {{ $hero['description'] ?? $product['short_description'] }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a
                            href="{{ $hero['primary_cta_url'] ?? route('demo.show', ['product' => $product['slug']]) }}"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary"
                        >
                            <span>{{ $hero['primary_cta_label'] ?? 'Book a Demo' }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>

                        <a
                            href="{{ $hero['secondary_cta_url'] ?? '#interactive-demo' }}"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary"
                        >
                            <i data-lucide="play" class="h-4 w-4 text-[#10B981]"></i>
                            <span>{{ $hero['secondary_cta_label'] ?? 'See How It Works' }}</span>
                        </a>
                    </div>

                    {{-- Concise Product Highlights --}}
                    @if (! empty($hero['highlights']))
                        <div class="mt-10 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach ($hero['highlights'] as $item)
                                <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)]/85 p-3.5">
                                    <p class="font-display text-sm font-bold text-[var(--text-primary)]">
                                        {{ $item['title'] }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-[var(--text-secondary)]">
                                        {{ $item['subtitle'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right Column: Lightweight 3D Product Stage + Smartphone Conversation Mockup --}}
                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <div
                        data-product-hero-stage
                        class="relative overflow-hidden rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4 shadow-lg sm:p-6"
                    >
                        {{-- Ambient Three.js Product Canvas Backdrop --}}
                        <canvas
                            data-product-hero-canvas
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 h-full w-full opacity-0 transition-opacity duration-500"
                        ></canvas>

                        {{-- Top Stage Status Strip --}}
                        <div class="relative z-10 mb-3 flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[var(--bg-badge)] px-3 py-1 text-[11px] font-semibold text-[var(--accent-primary)]">
                                <i data-lucide="message-square" class="h-3.5 w-3.5 text-[#10B981]"></i>
                                <span>Concept Interface Preview</span>
                            </span>

                            <span
                                data-product-webgl-label
                                class="rounded-full border border-[var(--border-subtle)] bg-[var(--bg-primary)]/85 px-2.5 py-1 text-[10px] font-medium text-[var(--text-secondary)]"
                            >
                                Interactive Preview Stage
                            </span>
                        </div>

                        {{-- Crisp Vector Smartphone Conversation Preview (Always visible & acts as static fallback) --}}
                        <div class="relative z-10">
                            <img
                                src="{{ $hero['mockup_image'] ?? $product['image'] }}"
                                alt="{{ $hero['mockup_alt'] ?? $product['image_alt'] }}"
                                width="640"
                                height="480"
                                class="h-auto w-full rounded-2xl border border-[var(--border-subtle)] shadow-sm"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Customer Problem vs. Proposed Solution --}}
    <section aria-labelledby="problem-solution-heading" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    {{ $problemSolution['section_label'] ?? 'Why Automate' }}
                </p>
                <h2
                    id="problem-solution-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    {{ $problemSolution['headline'] ?? '' }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    {{ $problemSolution['summary'] ?? '' }}
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
                {{-- Everyday Business Bottlenecks --}}
                <div data-gsap-reveal class="rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-7 sm:p-8">
                    <div class="inline-flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-3 py-1 text-xs font-semibold text-[var(--text-secondary)]">
                        <span>Manual WhatsApp Bottlenecks</span>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)]">
                        When conversations rely on manual phone handling
                    </h3>
                    <ul class="mt-5 space-y-3.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                        @foreach (($problemSolution['problems'] ?? []) as $problem)
                            <li class="flex items-start gap-3">
                                <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-200/80 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                    <i data-lucide="x" class="h-3 w-3"></i>
                                </span>
                                <span>{{ $problem }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- FlowIQ Automated Approach --}}
                <div data-gsap-reveal class="rounded-3xl p-7 sm:p-8 flowiq-card">
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#10B981]/10 px-3 py-1 text-xs font-semibold text-[#059669] dark:text-[#34D399]">
                        <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                        <span>With FlowIQ {{ $product['name'] }}</span>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)]">
                        Structured, responsive workflows connected to your stack
                    </h3>
                    <ul class="mt-5 space-y-3.5 text-sm leading-relaxed text-[var(--text-primary)]/90">
                        @foreach (($problemSolution['solutions'] ?? []) as $solution)
                            <li class="flex items-start gap-3">
                                <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#10B981]/15 text-[#10B981]">
                                    <i data-lucide="check-circle-2" class="h-3.5 w-3.5"></i>
                                </span>
                                <span>{{ $solution }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Alternating Editorial Image-and-Text Spotlights (Dedicated Product SVG Visuals) --}}
    <section aria-labelledby="spotlights-heading" class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)]/60 py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Customer &amp; Operational Experience
                </p>
                <h2
                    id="spotlights-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Built for every stage of the customer conversation.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Explore conceptual previews of how FlowIQ {{ $product['name'] }} connects customer messaging with lead qualification, scheduling, order visibility, and human support.
                </p>
            </div>

            <div class="mt-14 space-y-16 lg:space-y-24">
                @foreach ($spotlights as $index => $spotlight)
                    @php $isReversed = $index % 2 === 1; @endphp
                    <div
                        data-gsap-reveal
                        class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12"
                    >
                        {{-- Text Column --}}
                        <div class="min-w-0 lg:col-span-5 {{ $isReversed ? 'lg:order-2' : '' }}">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[var(--bg-badge)] px-3 py-1 text-xs font-semibold text-[var(--accent-primary)]">
                                {{ $spotlight['badge'] }}
                            </span>

                            <h3 class="mt-4 font-display text-2xl font-bold tracking-tight text-[var(--text-primary)] sm:text-3xl">
                                {{ $spotlight['title'] }}
                            </h3>

                            <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                                {{ $spotlight['description'] }}
                            </p>

                            <ul class="mt-6 space-y-2.5 text-sm text-[var(--text-primary)]/90">
                                @foreach (($spotlight['points'] ?? []) as $point)
                                    <li class="flex items-start gap-2.5">
                                        <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#10B981]"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Visual Preview Column --}}
                        <div class="min-w-0 lg:col-span-7 {{ $isReversed ? 'lg:order-1' : '' }}">
                            @if (! empty($spotlight['secondary_image']))
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <figure class="overflow-hidden rounded-3xl p-3 flowiq-card">
                                        <img
                                            src="{{ $spotlight['primary_image'] }}"
                                            alt="{{ $spotlight['primary_alt'] }}"
                                            width="640"
                                            height="400"
                                            loading="lazy"
                                            class="h-auto w-full rounded-2xl"
                                        >
                                        <figcaption class="mt-2.5 px-1 text-[11px] font-medium text-[var(--text-secondary)]">
                                            Concept Interface Preview · Fictional Example Data
                                        </figcaption>
                                    </figure>

                                    <figure class="overflow-hidden rounded-3xl p-3 flowiq-card">
                                        <img
                                            src="{{ $spotlight['secondary_image'] }}"
                                            alt="{{ $spotlight['secondary_alt'] }}"
                                            width="640"
                                            height="400"
                                            loading="lazy"
                                            class="h-auto w-full rounded-2xl"
                                        >
                                        <figcaption class="mt-2.5 px-1 text-[11px] font-medium text-[var(--text-secondary)]">
                                            Connected System View · Concept Preview
                                        </figcaption>
                                    </figure>
                                </div>
                            @else
                                <figure class="overflow-hidden rounded-3xl p-4 flowiq-card">
                                    <img
                                        src="{{ $spotlight['primary_image'] }}"
                                        alt="{{ $spotlight['primary_alt'] }}"
                                        width="640"
                                        height="400"
                                        loading="lazy"
                                        class="h-auto w-full rounded-2xl"
                                    >
                                    <figcaption class="mt-3 flex items-center justify-between px-1 text-xs text-[var(--text-secondary)]">
                                        <span>Concept Interface Preview · Fictional Example Data</span>
                                        <span class="font-semibold text-[var(--accent-primary)]">{{ $spotlight['badge'] }}</span>
                                    </figcaption>
                                </figure>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Eight Core Capabilities Feature Grid --}}
    <section aria-labelledby="capabilities-heading" class="py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Core Capabilities
                </p>
                <h2
                    id="capabilities-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Everything needed to run intelligent business messaging.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Planned capabilities designed to work together as a cohesive automation layer around your existing operations.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($features as $feature)
                    <article data-gsap-reveal class="rounded-3xl p-6 flowiq-card">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="{{ $feature['icon'] ?? 'zap' }}" class="h-5 w-5"></i>
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold text-[var(--text-primary)]">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $feature['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Interactive Side-by-Side Product Demo & Animated Branching Workflow --}}
    <x-products.interactive-demo :product="$product" />

    {{-- 6. Business Use Cases (6 Sectors) --}}
    <section aria-labelledby="use-cases-heading" class="py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Industry &amp; Business Use Cases
                </p>
                <h2
                    id="use-cases-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Adaptable across customer-facing industries.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Every workflow is configured around the conversations, booking rules, and back-office tools your sector relies on.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($useCases as $useCase)
                    <article data-gsap-reveal class="rounded-3xl p-6 sm:p-7 flowiq-card">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#10B981]/10 text-[#059669] dark:text-[#34D399]">
                                <i data-lucide="{{ $useCase['icon'] ?? 'globe' }}" class="h-5 w-5"></i>
                            </span>
                            <h3 class="font-display text-lg font-bold text-[var(--text-primary)]">
                                {{ $useCase['sector'] }}
                            </h3>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $useCase['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Technology & Integration Ecosystem --}}
    <section
        aria-labelledby="integrations-heading"
        class="border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Technology &amp; Integration Options
                </p>
                <h2
                    id="integrations-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Vendor-independent architecture built on official APIs.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    FlowIQ combines verified backend foundations with flexible AI, workflow, CRM, and calendar integrations selected for your infrastructure.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($integrations as $tech)
                    <div data-gsap-reveal class="flex flex-col justify-between rounded-2xl p-4 flowiq-card">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ !empty($tech['verified']) ? 'bg-[#10B981]/12 text-[#059669] dark:text-[#34D399]' : 'bg-[var(--bg-badge)] text-[var(--accent-primary)]' }}"
                                >
                                    {{ $tech['status'] }}
                                </span>
                            </div>
                            <h3 class="mt-3 font-display text-sm font-bold text-[var(--text-primary)]">
                                {{ $tech['name'] }}
                            </h3>
                            <p class="mt-1 text-xs text-[var(--text-secondary)]">
                                {{ $tech['role'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Policy Compliance & Trademark Independence Notice --}}
            <div
                data-gsap-reveal
                class="mt-8 flex items-start gap-3 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4 text-xs leading-relaxed text-[var(--text-secondary)]"
            >
                <i data-lucide="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-[#10B981]"></i>
                <p>
                    <strong class="text-[var(--text-primary)]">Platform Policy &amp; Independence Notice:</strong>
                    FlowIQ architectures are designed exclusively around official, policy-compliant WhatsApp Business Platform APIs—never unofficial scraping or policy-violating methods. FlowIQ Technologies is an independent software company and is not affiliated with, sponsored by, or endorsed by Meta Platforms, Inc., WhatsApp, or any third-party trademark owners referenced above.
                </p>
            </div>
        </div>
    </section>

    {{-- 8. Product-Specific FAQ Accordion --}}
    <x-sections.faq-accordion
        :faqs="$product['faqs'] ?? []"
        eyebrow="Product Questions"
        :heading="'Common questions about ' . $product['name'] . '.'"
    />

    {{-- 9. Related Product Concepts --}}
    @if (! empty($relatedProducts))
        <section
            aria-labelledby="related-products-heading"
            class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)]/55 py-20 sm:py-24"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-gsap-reveal>
                    <div>
                        <p class="text-sm font-semibold text-[var(--accent-primary)]">
                            Explore Related Products
                        </p>
                        <h2
                            id="related-products-heading"
                            class="mt-2 font-display text-2xl font-bold tracking-tight text-[var(--text-primary)] sm:text-3xl"
                        >
                            Complementary automation concepts in our portfolio.
                        </h2>
                    </div>

                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--accent-primary)] hover:underline"
                    >
                        <span>View All 10 Products</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-3">
                    @foreach ($relatedProducts as $rel)
                        @php
                            $relUrl = ! empty($rel['has_dedicated_page'])
                                ? route('products.show', $rel['slug'])
                                : route('products.index') . '#product-' . $rel['slug'];
                        @endphp
                        <article data-gsap-reveal class="group flex flex-col justify-between overflow-hidden rounded-3xl flowiq-card">
                            <div>
                                <div class="border-b border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-3">
                                    <img
                                        src="{{ $rel['image'] }}"
                                        alt="{{ $rel['image_alt'] }}"
                                        width="640"
                                        height="400"
                                        loading="lazy"
                                        class="h-auto w-full rounded-2xl object-cover"
                                    >
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-[var(--accent-primary)]">
                                            {{ $rel['category'] }}
                                        </span>
                                        <span class="rounded-full bg-[var(--bg-badge)] px-2.5 py-0.5 text-[11px] font-semibold text-[var(--accent-primary)]">
                                            {{ $rel['status'] }}
                                        </span>
                                    </div>
                                    <h3 class="mt-3 font-display text-lg font-bold text-[var(--text-primary)]">
                                        {{ $rel['name'] }}
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                                        {{ $rel['short_description'] }}
                                    </p>
                                </div>
                            </div>
                            <div class="border-t border-[var(--border-subtle)] px-6 py-4">
                                <a
                                    href="{{ $relUrl }}"
                                    class="inline-flex w-full items-center justify-between text-xs font-semibold text-[var(--accent-primary)] group-hover:underline"
                                >
                                    <span>View Concept Overview</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 10. Strong Final Conversion Banner (Also serves #consultation anchor) --}}
    <section
        id="consultation"
        aria-labelledby="product-final-cta-heading"
        class="border-t border-[var(--border-subtle)] py-20 sm:py-24"
    >
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div
                data-gsap-reveal
                style="background: radial-gradient(circle at 88% 20%, rgba(16, 185, 129, 0.12), transparent 46%), var(--hero-surface);"
                class="rounded-3xl border border-[var(--border-subtle)] p-8 text-center shadow-sm sm:p-12"
            >
                <span class="inline-flex items-center gap-2 rounded-full bg-[#10B981]/10 px-3.5 py-1 text-xs font-semibold text-[#059669] dark:text-[#34D399]">
                    <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                    <span>Tailored Product Walkthrough</span>
                </span>

                <h2
                    id="product-final-cta-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Ready to explore how {{ $product['name'] }} fits your operations?
                </h2>

                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-[var(--text-secondary)]">
                    Request a personalized product demonstration to walk through your customer communication workflows, integration needs, and custom deployment options.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a
                        href="{{ route('demo.show', ['product' => $product['slug']]) }}"
                        class="inline-flex items-center gap-2 rounded-xl px-7 py-3.5 text-sm font-semibold flowiq-btn-primary"
                    >
                        <span>Book a Demo</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>

                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary"
                    >
                        <span>Browse Full Product Portfolio</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
