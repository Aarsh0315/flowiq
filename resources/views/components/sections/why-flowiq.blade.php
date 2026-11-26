@props([
    'whyFlowiq' => [],
])

<section
    id="why-flowiq"
    aria-labelledby="why-flowiq-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="max-w-3xl" data-gsap-reveal>
            <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                <span>Section 07 · Why FlowIQ</span>
            </div>
            <h2
                id="why-flowiq-heading"
                class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Built on Engineering Discipline, Not Marketing Hype.
            </h2>
            <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                Seven foundational principles guide how we design, validate, and maintain automation systems and custom software.
            </p>
        </div>

        {{-- 7 Principles Bento Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
            @foreach ($whyFlowiq as $principle)
                <article
                    data-gsap-reveal
                    class="{{ $principle['span'] ?? 'lg:col-span-4' }} group relative overflow-hidden rounded-2xl p-6 transition-all duration-300 hover:border-[var(--border-accent)] flowiq-glass-panel"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3 py-1 font-mono text-[11px] font-medium text-[var(--accent-cyan)]">
                            {{ $principle['tag'] }}
                        </span>
                        <span class="font-display text-2xl font-bold text-[var(--text-secondary)]/35 group-hover:text-[var(--accent-cyan)]/60 transition-colors">
                            {{ $principle['number'] }}
                        </span>
                    </div>

                    <div class="mt-5 flex items-start gap-3.5">
                        <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-violet)]">
                            <i data-lucide="{{ $principle['icon'] }}" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-[var(--text-primary)]">
                                {{ $principle['title'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                                {{ $principle['description'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
