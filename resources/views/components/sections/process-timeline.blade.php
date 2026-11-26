@props([
    'processSteps' => [],
])

<section
    id="process"
    aria-labelledby="process-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
    data-process-section
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="max-w-3xl" data-gsap-reveal>
            <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                <i data-lucide="git-branch" class="h-3.5 w-3.5"></i>
                <span>Section 08 · How We Work</span>
            </div>
            <h2
                id="process-heading"
                class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Structured 7-Stage Engineering Delivery.
            </h2>
            <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                Every engagement follows a transparent, milestone-driven lifecycle from operational discovery to post-deployment support.
            </p>
        </div>

        {{-- Responsive Timeline with Scroll-Triggered Progress Spine --}}
        <div class="relative mt-12">
            {{-- Desktop Horizontal Progress Track --}}
            <div class="hidden lg:block relative mb-8 h-1 w-full overflow-hidden rounded-full bg-[var(--border-subtle)]" aria-hidden="true">
                <div
                    data-process-progress-bar
                    class="h-full w-full origin-left bg-gradient-to-r from-[#22D3EE] via-[#818CF8] to-[#22D3EE]"
                ></div>
            </div>

            <ol class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-7">
                @foreach ($processSteps as $step)
                    <li
                        data-process-step
                        data-gsap-reveal
                        class="group relative flex flex-col justify-between rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 p-4 transition-all duration-300 hover:border-[var(--border-accent)]"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#22D3EE]/15 font-mono text-xs font-bold text-[var(--accent-cyan)]">
                                    {{ $step['step'] }}
                                </span>
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-canvas)] text-[var(--text-secondary)] group-hover:text-[var(--accent-cyan)]">
                                    <i data-lucide="{{ $step['icon'] }}" class="h-4 w-4"></i>
                                </span>
                            </div>

                            <p class="mt-3 font-mono text-[11px] font-semibold uppercase tracking-wider text-[var(--accent-violet)]">
                                {{ $step['phase'] }}
                            </p>
                            <h3 class="mt-1 font-display text-sm font-bold text-[var(--text-primary)]">
                                {{ $step['title'] }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-[var(--text-secondary)]">
                                {{ $step['description'] }}
                            </p>
                        </div>

                        <div class="mt-4 border-t border-[var(--border-subtle)] pt-2.5">
                            <span class="block font-mono text-[10px] text-[var(--text-secondary)]">Key Output:</span>
                            <span class="text-[11px] font-semibold text-[var(--text-primary)]">
                                {{ $step['deliverable'] }}
                            </span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
