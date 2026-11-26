@props([
    'securityTrust' => [],
])

<section
    id="security"
    aria-labelledby="security-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span>Section 09 · Security, Privacy &amp; Governance</span>
                </div>
                <h2
                    id="security-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Transparent Security Architecture &amp; Licensing Integrity.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    We clearly separate the technical controls implemented in our stack today from the governance practices we apply during client integrations—without claiming unverified third-party certifications.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 font-semibold text-emerald-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span>Implemented Control</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3 py-1 font-medium text-[var(--text-secondary)]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#818CF8]"></span>
                    <span>Architectural Commitment</span>
                </span>
            </div>
        </div>

        {{-- 6 Security & Governance Pillars --}}
        <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($securityTrust as $item)
                @php
                    $isImplemented = !empty($item['is_implemented']);
                @endphp
                <article
                    data-gsap-reveal
                    class="flex flex-col justify-between rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 p-6 transition-all duration-300 hover:border-[var(--border-accent)]"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] text-[var(--accent-cyan)]">
                                <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                            </span>

                            @if ($isImplemented)
                                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-400">
                                    {{ $item['status_badge'] }}
                                </span>
                            @else
                                <span class="rounded-full border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2.5 py-0.5 text-[11px] font-medium text-[var(--text-secondary)]">
                                    {{ $item['status_badge'] }}
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-4 font-display text-lg font-bold text-[var(--text-primary)]">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-1 text-xs font-semibold text-[var(--accent-cyan)]">
                            {{ $item['summary'] }}
                        </p>
                        <p class="mt-2.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $item['details'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
