@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section
        aria-labelledby="technologies-page-heading"
        style="background: var(--hero-surface);"
        class="border-b border-[var(--border-subtle)] pt-8 pb-16 sm:pt-10 sm:pb-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--accent-primary)]">Home</a></li>
                    <li aria-hidden="true"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">Technologies</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                        <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                        <span>Technology-Independent Engineering</span>
                    </div>

                    <h1
                        id="technologies-page-heading"
                        class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:leading-[1.08]"
                    >
                        The right architecture for the problem—never locked to one vendor.
                    </h1>

                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)]">
                        FlowIQ is an independent software and automation company. Rather than forcing every client onto a single workflow tool, we combine verified backend foundations with carefully selected AI, API, and orchestration platforms.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-5 text-xs font-medium text-[var(--text-secondary)]">
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#10B981]/35 bg-[#10B981]/10 px-3.5 py-1.5 font-semibold text-[#059669] dark:text-[#34D399]">
                            <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                            <span>Currently Used · Verified Stack</span>
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-3.5 py-1.5 font-semibold text-[var(--accent-primary)]">
                            <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                            <span>Proposed &amp; Explored Integrations</span>
                        </span>
                    </div>
                </div>

                <div class="min-w-0 lg:col-span-6" data-gsap-reveal>
                    <figure class="overflow-hidden rounded-3xl p-4 flowiq-card">
                        <img
                            src="/images/company/technology-ecosystem.svg"
                            alt="Visual diagram separating FlowIQ's verified Laravel, PHP, MySQL, and REST API stack from explored AI, workflow, and RPA integrations."
                            width="640"
                            height="460"
                            class="h-auto w-full flowiq-visual-frame"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- 7 Ecosystem Categories --}}
    <section aria-labelledby="ecosystem-categories-heading" class="py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Ecosystem Breakdown
                </p>
                <h2 id="ecosystem-categories-heading" class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl">
                    Seven technical layers supporting FlowIQ products and custom systems.
                </h2>
            </div>

            <div class="mt-14 space-y-10">
                @foreach ($categories as $category)
                    <div data-gsap-reveal class="rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]/55 p-6 sm:p-8">
                        <div class="flex flex-col justify-between gap-4 border-b border-[var(--border-subtle)] pb-5 md:flex-row md:items-center">
                            <div class="flex items-center gap-3.5">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $category['icon'] }}" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <h3 class="font-display text-xl font-bold text-[var(--text-primary)]">
                                        {{ $category['title'] }}
                                    </h3>
                                    <p class="mt-0.5 text-xs text-[var(--text-secondary)] sm:text-sm">
                                        {{ $category['summary'] }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                            @foreach ($category['items'] as $tech)
                                <div class="rounded-2xl p-5 flowiq-card">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="font-display text-base font-bold text-[var(--text-primary)]">
                                            {{ $tech['name'] }}
                                        </h4>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ !empty($tech['verified']) ? 'bg-[#10B981]/15 text-[#059669] dark:text-[#34D399]' : 'bg-[var(--bg-badge)] text-[var(--accent-primary)]' }}"
                                        >
                                            {{ $tech['status'] }}
                                        </span>
                                    </div>
                                    <p class="mt-2.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                        {{ $tech['detail'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Independence & Licensing Governance Callout --}}
            <div data-gsap-reveal class="mt-12 rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-6 sm:p-8">
                <div class="flex items-start gap-3.5">
                    <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 shrink-0 text-[#10B981]"></i>
                    <div class="space-y-2 text-xs leading-relaxed text-[var(--text-secondary)] sm:text-sm">
                        <p class="font-display text-base font-bold text-[var(--text-primary)]">
                            Technology Independence &amp; Licensing Transparency
                        </p>
                        <p>
                            FlowIQ is not an exclusive agency for n8n or any third-party platform, and we claim no official vendor partnerships, sponsorships, or certifications. Every external tool is evaluated strictly on architectural merit, security isolation, and license compliance (including n8n’s Sustainable Use License boundaries). Review our full disclosures in <a href="{{ route('legal.show', 'third-party-notices') }}" class="font-semibold text-[var(--accent-primary)] hover:underline">Third-Party Technology Notices</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section id="consultation" aria-labelledby="tech-cta-heading" class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8" data-gsap-reveal>
            <h2 id="tech-cta-heading" class="font-display text-3xl font-bold tracking-tight text-[var(--text-primary)]">
                Need help choosing the cleanest stack for your workflow?
            </h2>
            <p class="mx-auto mt-3 max-w-xl text-base text-[var(--text-secondary)]">
                Talk with us about connecting your existing CRM, database, or internal software without unnecessary platform lock-in.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('demo.show') }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary">
                    <span>Book a Demo</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary">
                    <span>Contact FlowIQ</span>
                </a>
            </div>
        </div>
    </section>
@endsection
