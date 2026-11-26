@props([
    'industries' => [],
    'demonstrations' => [],
])

<section
    id="solutions"
    aria-labelledby="solutions-heading"
    class="py-20 sm:py-24 lg:py-28"
>
    {{-- Preserve anchor IDs for industries and demonstrations links --}}
    <span id="industries" class="sr-only" aria-hidden="true"></span>
    <span id="demonstrations" class="sr-only" aria-hidden="true"></span>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl" data-gsap-reveal>
            <p class="text-sm font-semibold text-[var(--accent-primary)]">
                Business Solutions
            </p>
            <h2
                id="solutions-heading"
                class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Practical solutions for real operational challenges.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                Explore proposed solution blueprints showing how intelligent workflows solve common bottlenecks—plus the industries we support.
            </p>
        </div>

        {{-- 4 Proposed Business Solution Blueprints --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($demonstrations as $demo)
                <article
                    data-gsap-reveal
                    class="flex flex-col justify-between rounded-2xl p-6 sm:p-7 flowiq-card"
                >
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-[var(--accent-primary)]">
                                <i data-lucide="{{ $demo['icon'] }}" class="h-4 w-4"></i>
                                <span>{{ $demo['category'] }}</span>
                            </span>
                            <span class="rounded-full bg-[var(--bg-subtle)] px-2.5 py-1 text-xs font-medium text-[var(--text-secondary)]">
                                {{ $demo['status_label'] }}
                            </span>
                        </div>

                        <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $demo['title'] }}
                        </h3>

                        <div class="mt-4 space-y-2.5 text-sm leading-relaxed">
                            <p class="text-[var(--text-secondary)]">
                                <strong class="font-semibold text-[var(--text-primary)]">Challenge:</strong>
                                {{ $demo['problem'] }}
                            </p>
                            <p class="text-[var(--text-secondary)]">
                                <strong class="font-semibold text-[var(--text-primary)]">Proposed Solution:</strong>
                                {{ $demo['solution'] ?? $demo['architecture'] ?? '' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[var(--border-subtle)] pt-4">
                        <span class="text-xs font-semibold text-[var(--accent-primary)]">
                            {{ $demo['outcome'] ?? 'Streamlined digital workflow' }}
                        </span>
                        <span class="sr-only">{{ $demo['code'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Compact 8-Industry Applicability Grid --}}
        <div class="mt-14" data-gsap-reveal>
            <h3 class="font-display text-lg font-bold text-[var(--text-primary)]">
                Tailored for growing businesses across key industries
            </h3>
            <div class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($industries as $industry)
                    <div class="flex items-start gap-3 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-4">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="{{ $industry['icon'] }}" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <p class="font-display text-sm font-bold text-[var(--text-primary)]">
                                {{ $industry['name'] }}
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                {{ $industry['use_case'] ?? $industry['summary'] ?? '' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
