@props([
    'aboutFlowiq' => [],
])

<section
    id="about"
    aria-labelledby="about-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6" data-gsap-reveal>
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    About FlowIQ
                </p>
                <h2
                    id="about-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    {{ $aboutFlowiq['headline'] ?? 'Technology That Moves With Your Business.' }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    {{ $aboutFlowiq['lead'] ?? '' }}
                </p>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl p-5 flowiq-card">
                        <p class="font-display text-base font-bold text-[var(--text-primary)]">
                            Flow
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $aboutFlowiq['name_meaning']['flow'] ?? '' }}
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 flowiq-card">
                        <p class="font-display text-base font-bold text-[var(--accent-primary)]">
                            IQ
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $aboutFlowiq['name_meaning']['iq'] ?? '' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 lg:col-span-6" data-gsap-reveal>
                <div class="rounded-2xl p-6 sm:p-7 flowiq-card">
                    <p class="text-xs font-semibold text-[var(--accent-primary)]">
                        Our Mission
                    </p>
                    <p class="mt-2 text-base leading-relaxed text-[var(--text-primary)]">
                        {{ $aboutFlowiq['mission'] ?? '' }}
                    </p>
                </div>

                <div class="rounded-2xl p-6 sm:p-7 flowiq-card">
                    <p class="text-xs font-semibold text-[var(--accent-primary)]">
                        Our Long-Term Vision
                    </p>
                    <p class="mt-2 text-base leading-relaxed text-[var(--text-primary)]">
                        {{ $aboutFlowiq['vision'] ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
