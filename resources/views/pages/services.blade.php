@extends('layouts.app')

@section('content')
    {{-- Editorial Hero --}}
    <section
        aria-labelledby="services-page-heading"
        style="background: var(--hero-surface);"
        class="border-b border-[var(--border-subtle)] pt-8 pb-16 sm:pt-10 sm:pb-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--accent-primary)]">Home</a></li>
                    <li aria-hidden="true"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">Services</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                        <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                        <span>Custom Technology &amp; Automation Engineering</span>
                    </div>

                    <h1
                        id="services-page-heading"
                        class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:leading-[1.08]"
                    >
                        Practical engineering tailored around how your business runs.
                    </h1>

                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)]">
                        Alongside our portfolio of intelligent product concepts, FlowIQ partners with organizations to architect custom software, API middleware, and guardrailed automation workflows.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a
                            href="{{ route('contact.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary"
                        >
                            <span>Discuss a Custom Project</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>

                        <a
                            href="{{ route('demo.show') }}"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary"
                        >
                            <span>Book a Product Demo</span>
                        </a>
                    </div>
                </div>

                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <figure class="overflow-hidden rounded-3xl p-4 flowiq-card">
                        <img
                            src="/images/company/services-architecture.svg"
                            alt="Architectural overview of FlowIQ custom engineering connecting customer touchpoints, business orchestration, and enterprise systems."
                            width="640"
                            height="460"
                            class="h-auto w-full flowiq-visual-frame"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- 7 Service Capabilities (Editorial Split Rows & Balanced Grid) --}}
    <section aria-labelledby="service-pillars-heading" class="py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 border-b border-[var(--border-subtle)] pb-10 lg:flex-row lg:items-end" data-gsap-reveal>
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold text-[var(--accent-primary)]">
                        Service Capabilities
                    </p>
                    <h2
                        id="service-pillars-heading"
                        class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                    >
                        Seven focused disciplines built for operational clarity.
                    </h2>
                </div>
                <p class="max-w-md text-xs leading-relaxed text-[var(--text-secondary)]">
                    Labels distinguish verified core engineering foundations (Laravel, PHP, REST APIs) from proposed automation and AI engagement models.
                </p>
            </div>

            <div class="mt-12 divide-y divide-[var(--border-subtle)]">
                @foreach ($services as $index => $service)
                    <article
                        id="{{ $service['slug'] }}"
                        data-gsap-reveal
                        class="grid grid-cols-1 gap-8 py-10 first:pt-2 last:pb-2 lg:grid-cols-12 lg:gap-12"
                    >
                        <div class="lg:col-span-5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $service['icon'] }}" class="h-5 w-5"></i>
                                </span>
                                <span
                                    class="rounded-full px-3 py-0.5 text-[11px] font-semibold {{ !empty($service['verified']) ? 'bg-[#10B981]/12 text-[#059669] dark:text-[#34D399]' : 'bg-[var(--bg-badge)] text-[var(--accent-primary)]' }}"
                                >
                                    {{ $service['status'] }}
                                </span>
                            </div>

                            <h3 class="mt-4 font-display text-2xl font-bold text-[var(--text-primary)]">
                                {{ $service['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-[var(--text-secondary)]">
                                {{ $service['summary'] }}
                            </p>
                        </div>

                        <div class="flex flex-col justify-between rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]/65 p-6 lg:col-span-7">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)]">
                                    Practical Applications
                                </p>
                                <ul class="mt-3.5 space-y-2.5 text-sm text-[var(--text-primary)]">
                                    @foreach ($service['applications'] as $app)
                                        <li class="flex items-start gap-2.5">
                                            <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#10B981]"></i>
                                            <span>{{ $app }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-5 border-t border-[var(--border-subtle)] pt-4">
                                <p class="text-xs font-semibold text-[var(--accent-primary)]">
                                    Target Outcome: <span class="font-normal text-[var(--text-secondary)]">{{ $service['outcome'] }}</span>
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How We Work Strip --}}
    <section aria-labelledby="engagement-heading" class="border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Engagement Approach
                </p>
                <h2 id="engagement-heading" class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)]">
                    Disciplined scoping before writing a single line of code.
                </h2>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($engagement_steps as $step)
                    <div data-gsap-reveal class="rounded-3xl p-7 flowiq-card">
                        <span class="font-display text-xs font-bold tracking-widest text-[var(--accent-primary)]">
                            STEP {{ $step['step'] }}
                        </span>
                        <h3 class="mt-3 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $step['title'] }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $step['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bottom Conversion Banner --}}
    <section id="consultation" aria-labelledby="services-cta-heading" class="py-20 sm:py-24">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div
                data-gsap-reveal
                style="background: var(--hero-surface);"
                class="rounded-3xl border border-[var(--border-subtle)] p-8 text-center sm:p-12"
            >
                <h2 id="services-cta-heading" class="font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl">
                    Have a workflow bottleneck or custom software requirement?
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-[var(--text-secondary)]">
                    Explore whether one of our 10 product concepts or a custom Laravel and API architecture is the cleanest fit for your organization.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 rounded-xl px-7 py-3.5 text-sm font-semibold flowiq-btn-primary">
                        <span>Start a Project Conversation</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary">
                        <span>Explore Product Portfolio</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
