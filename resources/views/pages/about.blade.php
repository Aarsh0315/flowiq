@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section
        aria-labelledby="about-page-heading"
        style="background: var(--hero-surface);"
        class="border-b border-[var(--border-subtle)] pt-8 pb-16 sm:pt-10 sm:pb-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--accent-primary)]">Home</a></li>
                    <li aria-hidden="true"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">About Us</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                        <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                        <span>About FlowIQ Technologies · Intelligence in Motion.</span>
                    </div>

                    <h1
                        id="about-page-heading"
                        class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:leading-[1.08]"
                    >
                        Building intelligent products and custom software that simplify business operations.
                    </h1>

                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)]">
                        FlowIQ Technologies is an artificial intelligence, business automation, and software development company focused on turning complex, repetitive operational work into clear, reliable digital workflows.
                    </p>
                </div>

                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <figure class="overflow-hidden rounded-3xl p-4 flowiq-card">
                        <img
                            src="/images/company/about-flowiq-vision.svg"
                            alt="Original FlowIQ brand illustration depicting Intelligence in Motion: connected Flow curves, practical IQ guardrails, and architectural independence."
                            width="640"
                            height="460"
                            class="h-auto w-full rounded-2xl"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision, Mission & Meaning of Flow + IQ --}}
    <section aria-labelledby="vision-mission-heading" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="vision-mission-heading" class="sr-only">Vision and Mission</h2>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div data-gsap-reveal class="rounded-3xl p-8 sm:p-10 flowiq-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--accent-primary)]">
                        Our Vision
                    </p>
                    <h3 class="mt-3 font-display text-2xl font-bold text-[var(--text-primary)] sm:text-3xl">
                        Operations where teams focus on judgment and growth—not manual admin.
                    </h3>
                    <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                        We envision modern businesses of every size operating with connected, intelligent software where customer enquiries, documents, bookings, and internal handoffs move smoothly without copy-pasting across disconnected tools.
                    </p>
                </div>

                <div data-gsap-reveal class="rounded-3xl p-8 sm:p-10 flowiq-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] dark:text-[#34D399]">
                        Our Mission
                    </p>
                    <h3 class="mt-3 font-display text-2xl font-bold text-[var(--text-primary)] sm:text-3xl">
                        Develop trustworthy AI and automation systems grounded in real business rules.
                    </h3>
                    <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                        Our mission is to engineer focused automation products and bespoke software solutions that combine modern AI capabilities with deterministic validation, human oversight, and complete vendor independence.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Product & Engineering Philosophy --}}
    <section aria-labelledby="philosophy-heading" class="border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    How We Build
                </p>
                <h2 id="philosophy-heading" class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl">
                    Product development philosophy &amp; security-conscious standards.
                </h2>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($pillars as $pillar)
                    <article data-gsap-reveal class="rounded-3xl p-7 flowiq-card">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="{{ $pillar['icon'] }}" class="h-5 w-5"></i>
                        </span>
                        <h3 class="mt-5 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $pillar['title'] }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $pillar['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Future Direction --}}
    <section id="consultation" aria-labelledby="future-direction-heading" class="py-20 sm:py-24">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div data-gsap-reveal class="rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-8 sm:p-12">
                <p class="text-xs font-bold uppercase tracking-wider text-[var(--accent-primary)]">
                    Future Direction
                </p>
                <h2 id="future-direction-heading" class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)]">
                    Advancing our 10-product roadmap alongside early-adopter businesses.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Our current focus is developing our core automation and AI product portfolio—spanning conversational messaging, voice reception, grounded assistants, CRM and document workflows, scheduling, commerce sync, and executive reporting—while collaborating with businesses on tailored implementations.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary">
                        <span>Explore Our 10 Product Concepts</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('demo.show') }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary">
                        <span>Book a Product Demo</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
