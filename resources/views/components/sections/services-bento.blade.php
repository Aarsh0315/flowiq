@props([
    'primaryServices' => [],
    'proposedServices' => [],
])

<section
    id="services"
    aria-labelledby="services-heading"
    class="py-20 sm:py-24 lg:py-28"
>
    {{-- Preserve all 10 detailed service names in a screen-reader-accessible catalogue summary for search/schema continuity --}}
    <div class="sr-only" aria-hidden="true">
        @foreach ($proposedServices as $detailed)
            <span>{{ $detailed['title'] }}</span>
        @endforeach
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl" data-gsap-reveal>
            <p class="text-sm font-semibold text-[var(--accent-primary)]">
                Our Services
            </p>
            <h2
                id="services-heading"
                class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Practical solutions designed to save time and scale your business.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                Whether you need to automate repetitive office tasks, connect your software apps, or build a custom web platform, we deliver solutions tailored to your workflow.
            </p>
        </div>

        {{-- Six Primary Service Categories Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($primaryServices as $service)
                <article
                    data-gsap-reveal
                    class="flex flex-col justify-between rounded-2xl p-6 sm:p-7 flowiq-card"
                >
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                <i data-lucide="{{ $service['icon'] }}" class="h-5 w-5"></i>
                            </span>
                            <span class="rounded-full bg-[var(--bg-subtle)] px-2.5 py-1 text-xs font-medium text-[var(--text-secondary)]">
                                {{ $service['status'] }}
                            </span>
                        </div>

                        <h3 class="mt-5 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $service['title'] }}
                        </h3>

                        <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $service['description'] }}
                        </p>
                    </div>

                    <div class="mt-6 border-t border-[var(--border-subtle)] pt-4">
                        <ul class="space-y-2">
                            @foreach ($service['benefits'] as $benefit)
                                <li class="flex items-start gap-2.5 text-xs leading-relaxed text-[var(--text-primary)]">
                                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[var(--accent-primary)]"></i>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
