@props([
    'whyFlowiq' => [],
    'securityTrust' => [],
    'aboutFlowiq' => [],
])

<section
    id="why-flowiq"
    aria-labelledby="why-flowiq-heading"
    class="py-20 sm:py-24 lg:py-28"
>
    {{-- Anchor aliases for About and Security --}}
    <span id="about" class="sr-only" aria-hidden="true"></span>
    <span id="security" class="sr-only" aria-hidden="true"></span>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Top Narrative: About FlowIQ & Meaning of Flow + IQ --}}
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12" data-gsap-reveal>
            <div class="lg:col-span-7">
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Why FlowIQ
                </p>
                <h2
                    id="why-flowiq-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    {{ $aboutFlowiq['headline'] ?? 'Building the next generation of intelligent business products.' }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    {{ $aboutFlowiq['lead'] ?? '' }}
                </p>
                <div class="mt-5">
                    <a href="{{ route('about.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--accent-primary)] hover:underline">
                        <span>Read Our Vision &amp; Engineering Philosophy</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-5">
                <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-5">
                    <p class="font-display text-base font-bold text-[var(--text-primary)]">Flow</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                        {{ $aboutFlowiq['name_meaning']['flow'] ?? '' }}
                    </p>
                </div>
                <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-5">
                    <p class="font-display text-base font-bold text-[var(--accent-primary)]">IQ</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                        {{ $aboutFlowiq['name_meaning']['iq'] ?? '' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- 4 Core Principles --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($whyFlowiq as $principle)
                <article
                    data-gsap-reveal
                    class="rounded-2xl p-6 flowiq-card"
                >
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                        <i data-lucide="{{ $principle['icon'] }}" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-[var(--text-primary)]">
                        {{ $principle['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                        {{ $principle['description'] }}
                    </p>
                </article>
            @endforeach
        </div>

        {{-- Security & Licensing Governance Strip --}}
        <div
            data-gsap-reveal
            class="mt-10 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-6 sm:p-8"
        >
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($securityTrust as $trust)
                    <div>
                        <span class="inline-block rounded bg-[var(--bg-badge)] px-2 py-0.5 text-[11px] font-semibold text-[var(--accent-primary)]">
                            {{ $trust['status'] }}
                        </span>
                        <h4 class="mt-2 font-display text-sm font-bold text-[var(--text-primary)]">
                            {{ $trust['title'] }}
                        </h4>
                        <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $trust['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
