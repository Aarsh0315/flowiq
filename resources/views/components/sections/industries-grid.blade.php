@props([
    'industries' => [],
])

<section
    id="industries"
    aria-labelledby="industries-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="max-w-3xl" data-gsap-reveal>
            <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                <i data-lucide="globe" class="h-3.5 w-3.5"></i>
                <span>Section 06 · Industry Applications</span>
            </div>
            <h2
                id="industries-heading"
                class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Practical Automation Across High-Operational Sectors.
            </h2>
            <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                We adapt our workflow and software architecture to the operational realities of diverse industries—focusing on administrative efficiency, data accuracy, and connected systems.
            </p>
        </div>

        {{-- 8-Industry Architectural Blueprint Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($industries as $index => $industry)
                <article
                    data-gsap-reveal
                    class="group relative flex flex-col justify-between rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/75 p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-[var(--border-accent)]"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] text-[var(--accent-cyan)] transition-colors group-hover:border-[var(--border-accent)]">
                                <i data-lucide="{{ $industry['icon'] }}" class="h-5 w-5"></i>
                            </span>
                            <span class="font-mono text-xs text-[var(--text-secondary)]">
                                IND-0{{ $index + 1 }}
                            </span>
                        </div>

                        <h3 class="mt-4 font-display text-lg font-bold text-[var(--text-primary)]">
                            {{ $industry['name'] }}
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $industry['summary'] }}
                        </p>
                    </div>

                    <div class="mt-5 border-t border-[var(--border-subtle)] pt-4">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--accent-cyan)]">
                            Automation Opportunities
                        </p>
                        <ul class="mt-2 space-y-1.5">
                            @foreach ($industry['opportunities'] as $opportunity)
                                <li class="flex items-start gap-2 text-xs text-[var(--text-secondary)]">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#818CF8]"></span>
                                    <span>{{ $opportunity }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Scope & Compliance Clarity Note --}}
        <p data-gsap-reveal class="mt-6 text-xs text-[var(--text-secondary)]">
            * Use cases represent illustrative operational and administrative workflow patterns. Domain-specific regulatory or compliance requirements are scoped collaboratively with each client's legal and compliance teams.
        </p>
    </div>
</section>
