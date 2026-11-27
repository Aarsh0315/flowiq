@props([
    'ecosystem' => [],
])

@php
    $showcase = $ecosystem['showcase'] ?? [];
@endphp

<section
    id="technologies"
    aria-labelledby="technologies-heading"
    class="border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-14 sm:py-16"
>
    {{-- Preserve #ecosystem anchor alias --}}
    <span id="ecosystem" class="sr-only" aria-hidden="true"></span>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-xl">
                <p class="text-xs font-semibold tracking-wide text-[var(--accent-primary)]">
                    Technology Ecosystem
                </p>
                <h2
                    id="technologies-heading"
                    class="mt-1.5 font-display text-2xl font-bold tracking-tight text-[var(--text-primary)] sm:text-3xl"
                >
                    Built on modern software, AI and automation standards.
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-xs text-[var(--text-secondary)]">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span>Verified Capability</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                    <span>Explored &amp; Planned Integration</span>
                </span>
            </div>
        </div>

        <div
            data-gsap-reveal
            class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6"
        >
            @foreach ($showcase as $item)
                @php
                    $isVerified = !empty($item['is_verified']);
                @endphp
                <div class="flex flex-col justify-between rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-4 py-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display text-sm font-bold text-[var(--text-primary)]">
                            {{ $item['name'] }}
                        </span>
                        <span
                            class="h-2 w-2 shrink-0 rounded-full {{ $isVerified ? 'bg-emerald-500' : 'bg-[var(--accent-primary)]' }}"
                            title="{{ $item['status'] }}"
                        ></span>
                    </div>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">
                        {{ $item['category'] }}
                    </p>
                    <p class="mt-2 text-[11px] font-medium {{ $isVerified ? 'text-emerald-600 dark:text-emerald-400' : 'text-[var(--accent-primary)]' }}">
                        {{ $item['status'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <p class="text-xs text-[var(--text-secondary)]">
                FlowIQ is technology-independent. Listed technologies reflect verified core stack capabilities and integration platforms being explored—without implying official vendor partnerships or certifications.
            </p>
            <a href="{{ route('technologies.index') }}" class="shrink-0 text-xs font-semibold text-[var(--accent-primary)] hover:underline">
                View Full Technology Stack →
            </a>
        </div>
    </div>
</section>
