@props([
    'ecosystem' => [],
])

@php
    $showcase = $ecosystem['showcase'] ?? [];
@endphp

<section
    id="ecosystem"
    aria-labelledby="ecosystem-heading"
    class="border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-14 sm:py-16"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center" data-gsap-reveal>
            <div class="max-w-xl">
                <p class="text-xs font-semibold tracking-wide text-[var(--accent-primary)]">
                    Technology Ecosystem
                </p>
                <h2
                    id="ecosystem-heading"
                    class="mt-1.5 font-display text-2xl font-bold tracking-tight text-[var(--text-primary)] sm:text-3xl"
                >
                    Built with proven software, AI and workflow tools.
                </h2>
            </div>

            <p class="max-w-md text-sm leading-relaxed text-[var(--text-secondary)]">
                FlowIQ is technology-independent. We combine core application frameworks with proposed integration and automation tools tailored to your existing systems.
            </p>
        </div>

        {{-- Compact Technology Strip --}}
        <div
            data-gsap-reveal
            class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6"
        >
            @foreach ($showcase as $item)
                <div class="flex flex-col justify-between rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-4 py-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display text-sm font-bold text-[var(--text-primary)]">
                            {{ $item['name'] }}
                        </span>
                        <span class="h-1.5 w-1.5 rounded-full {{ str_contains($item['status'], 'Core') ? 'bg-emerald-500' : 'bg-[var(--accent-primary)]' }}"></span>
                    </div>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">
                        {{ $item['category'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <p class="mt-5 text-xs text-[var(--text-secondary)]">
            Technology names indicate engineering and integration capabilities (core stack and proposed integrations) and do not imply official vendor partnerships or certifications.
        </p>
    </div>
</section>
