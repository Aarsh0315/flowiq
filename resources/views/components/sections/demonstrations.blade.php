@props([
    'demonstrations' => [],
])

<section
    id="demonstrations"
    aria-labelledby="demonstrations-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="code-2" class="h-3.5 w-3.5"></i>
                    <span>Section 11 · Reference Blueprints &amp; Demonstrations</span>
                </div>
                <h2
                    id="demonstrations-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Proposed Internal Reference Architectures.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Explore our reference automation blueprints illustrating how FlowIQ structures multi-step data pipelines. These concepts are internal reference blueprints—not client case studies.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2 text-xs text-[var(--text-secondary)]">
                <i data-lucide="info" class="h-4 w-4 text-[var(--accent-cyan)]"></i>
                <span>Clearly Labelled Internal Demonstration Concepts</span>
            </div>
        </div>

        {{-- 2x2 Reference Blueprint Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-2">
            @foreach ($demonstrations as $demo)
                <article
                    data-gsap-reveal
                    class="group flex flex-col justify-between rounded-2xl p-6 transition-all duration-300 hover:border-[var(--border-accent)] flowiq-glass-panel"
                >
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-cyan)]">
                                    <i data-lucide="{{ $demo['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <span class="font-mono text-[11px] font-bold text-[var(--accent-cyan)]">{{ $demo['code'] }}</span>
                                    <span class="mx-1.5 text-[var(--text-secondary)]">·</span>
                                    <span class="text-xs font-medium text-[var(--text-secondary)]">{{ $demo['category'] }}</span>
                                </div>
                            </div>

                            <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-amber-300">
                                {{ $demo['status_label'] }}
                            </span>
                        </div>

                        <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $demo['title'] }}
                        </h3>

                        <div class="mt-4 space-y-3 text-xs leading-relaxed">
                            <div>
                                <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--text-secondary)]">
                                    Operational Challenge:
                                </span>
                                <p class="mt-0.5 text-[var(--text-secondary)]">{{ $demo['problem'] }}</p>
                            </div>
                            <div>
                                <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--accent-cyan)]">
                                    Proposed Pipeline Architecture:
                                </span>
                                <p class="mt-0.5 text-[var(--text-primary)]/90">{{ $demo['architecture'] }}</p>
                            </div>
                        </div>

                        {{-- Visual Pipeline Flow Steps --}}
                        <div class="mt-5 flex flex-wrap items-center gap-1.5">
                            @foreach ($demo['pipeline_steps'] as $idx => $stepName)
                                <span class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-2.5 py-1 font-mono text-[10px] font-medium text-[var(--text-primary)]">
                                    {{ $idx + 1 }}. {{ $stepName }}
                                </span>
                                @if (! $loop->last)
                                    <i data-lucide="arrow-right" class="h-3 w-3 text-[var(--accent-cyan)]"></i>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-[var(--border-subtle)] pt-4">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($demo['stack'] as $tech)
                                <span class="rounded-md bg-[var(--bg-chip)] px-2 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <a
                            href="#automation-lab"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--accent-cyan)] hover:underline"
                        >
                            <span>Test in Automation Lab</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
