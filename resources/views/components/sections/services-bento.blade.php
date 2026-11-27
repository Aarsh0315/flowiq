@props([
    'customServices' => [],
    'proposedServices' => [],
])

<section
    id="services"
    aria-labelledby="services-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    {{-- Preserve detailed service subcategories in semantic summary --}}
    <div class="sr-only" aria-hidden="true">
        @foreach ($proposedServices as $detailed)
            <span>{{ $detailed['title'] }}</span>
        @endforeach
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Custom Technology Services
                </p>
                <h2
                    id="services-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Tailored engineering when your business needs a custom solution.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Alongside our product portfolio, we partner with businesses to design and build custom software, integrations, and automation systems around their exact operational workflows.
                </p>
            </div>

            <div>
                <a
                    href="{{ route('services.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold flowiq-btn-secondary"
                >
                    <span>Explore All Services</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-[var(--accent-primary)]"></i>
                </a>
            </div>
        </div>

        {{-- Balanced 2 + 3 Editorial Bento Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-6">
            @foreach ($customServices as $idx => $service)
                @php
                    $colSpan = $idx < 2 ? 'md:col-span-3' : 'md:col-span-2';
                @endphp
                <article
                    data-gsap-reveal
                    class="{{ $colSpan }} flex flex-col justify-between rounded-3xl p-7 flowiq-card"
                >
                    <div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                            <i data-lucide="{{ $service['icon'] }}" class="h-5 w-5"></i>
                        </span>

                        <h3 class="mt-5 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $service['title'] }}
                        </h3>

                        <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $service['description'] }}
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[var(--border-subtle)] pt-4">
                        <p class="text-xs font-semibold text-[var(--accent-primary)]">
                            {{ $service['outcome'] ?? 'Tailored business outcome' }}
                        </p>
                        <a
                            href="{{ route('services.index') }}"
                            aria-label="Learn more about {{ $service['title'] }}"
                            class="text-[var(--text-secondary)] transition-colors hover:text-[var(--accent-primary)]"
                        >
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
