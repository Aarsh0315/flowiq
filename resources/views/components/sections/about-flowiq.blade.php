@props([
    'aboutFlowiq' => [],
])

<section
    id="about"
    aria-labelledby="about-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Story, Identity & Meaning of Flow + IQ (6 Cols) --}}
            <div class="lg:col-span-6" data-gsap-reveal>
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="boxes" class="h-3.5 w-3.5"></i>
                    <span>Section 10 · About FlowIQ Technologies</span>
                </div>

                <h2
                    id="about-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    {{ $aboutFlowiq['headline'] ?? 'Engineering Intelligence into Everyday Operations.' }}
                </h2>

                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    {{ $aboutFlowiq['lead'] ?? '' }}
                </p>

                {{-- Brand Etymology Cards: Flow + IQ --}}
                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 p-5">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#22D3EE]"></span>
                            <span class="font-display text-lg font-bold text-[var(--text-primary)]">Flow</span>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $aboutFlowiq['name_meaning']['flow'] ?? '' }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 p-5">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#818CF8]"></span>
                            <span class="font-display text-lg font-bold flowiq-text-gradient">IQ</span>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $aboutFlowiq['name_meaning']['iq'] ?? '' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Mission, Vision & Core Engineering Values (6 Cols) --}}
            <div class="flex flex-col justify-between gap-5 lg:col-span-6" data-gsap-reveal>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl p-6 flowiq-glass-panel">
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--accent-cyan)]">
                            Our Mission
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--text-primary)]">
                            {{ $aboutFlowiq['mission'] ?? '' }}
                        </p>
                    </div>

                    <div class="rounded-2xl p-6 flowiq-glass-panel">
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--accent-violet)]">
                            Our Long-Term Vision
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--text-primary)]">
                            {{ $aboutFlowiq['vision'] ?? '' }}
                        </p>
                    </div>
                </div>

                {{-- Core Values List --}}
                <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/75 p-6">
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-[var(--text-primary)]">
                        Core Engineering Values
                    </h3>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach (($aboutFlowiq['core_values'] ?? []) as $val)
                            <div class="border-l-2 border-[var(--border-accent)] pl-3">
                                <p class="text-xs font-bold text-[var(--text-primary)]">{{ $val['title'] }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">{{ $val['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
