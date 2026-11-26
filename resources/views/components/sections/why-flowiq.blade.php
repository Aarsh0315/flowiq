@props([
    'whyFlowiq' => [],
    'securityTrust' => [],
])

<section
    id="why-flowiq"
    aria-labelledby="why-flowiq-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    {{-- Preserve #security anchor for footer legal/security links --}}
    <span id="security" class="sr-only" aria-hidden="true"></span>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl" data-gsap-reveal>
            <p class="text-sm font-semibold text-[var(--accent-primary)]">
                Why FlowIQ
            </p>
            <h2
                id="why-flowiq-heading"
                class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Independent advice, reliable engineering and built-in security.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                We focus on long-term reliability and clear communication—building systems your business can depend on without vendor lock-in.
            </p>
        </div>

        {{-- 6 Core Principles Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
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

        {{-- Integrated Security, Privacy & Licensing Trust Bar --}}
        <div
            data-gsap-reveal
            class="mt-10 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-6 sm:p-8"
        >
            <div class="flex flex-col justify-between gap-4 border-b border-[var(--border-subtle)] pb-5 sm:flex-row sm:items-center">
                <div>
                    <h3 class="font-display text-lg font-bold text-[var(--text-primary)]">
                        Security, Data Privacy &amp; Software Licensing
                    </h3>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">
                        Honest technical safeguards implemented in our platform today—with zero fabricated compliance claims.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span>Security-First Architecture</span>
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($securityTrust as $trust)
                    <div>
                        <span class="inline-block rounded bg-[var(--bg-subtle)] px-2 py-0.5 text-[11px] font-semibold text-[var(--accent-primary)]">
                            {{ $trust['status'] ?? $trust['status_badge'] ?? 'Active' }}
                        </span>
                        <h4 class="mt-2 font-display text-sm font-bold text-[var(--text-primary)]">
                            {{ $trust['title'] }}
                        </h4>
                        <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $trust['description'] ?? $trust['summary'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
