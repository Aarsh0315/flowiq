@props([
    'ecosystem' => [],
])

@php
    $domains = $ecosystem['domains'] ?? [];
@endphp

<section
    id="ecosystem"
    aria-labelledby="ecosystem-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header & Filter Controls --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="cpu" class="h-3.5 w-3.5"></i>
                    <span>Section 03 · Technology Ecosystem</span>
                </div>
                <h2
                    id="ecosystem-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Vendor-Agnostic Engineering Across the Modern Stack.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    FlowIQ selects tools based on architectural fit, maintainability, and licensing compliance—combining full-stack software development with workflow orchestration and AI reasoning.
                </p>
            </div>

            {{-- Interactive Verification Filter Tabs --}}
            <div
                class="inline-flex flex-wrap items-center gap-1.5 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-1.5"
                role="tablist"
                aria-label="Filter technologies by verification status"
            >
                <button
                    type="button"
                    role="tab"
                    aria-selected="true"
                    data-ecosystem-filter="all"
                    class="rounded-lg bg-[#22D3EE]/15 px-3 py-1.5 text-xs font-semibold text-[var(--accent-cyan)] transition-colors"
                >
                    All Domains (7)
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="false"
                    data-ecosystem-filter="verified"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                >
                    Verified Active Stack
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="false"
                    data-ecosystem-filter="proposed"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                >
                    Proposed Capabilities
                </button>
            </div>
        </div>

        {{-- Architectural Domain Matrix --}}
        <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
            @foreach ($domains as $index => $domain)
                @php
                    $colSpan = in_array($index, [0, 1, 2], true) ? 'lg:col-span-4' : 'lg:col-span-3';
                    $isVerified = !empty($domain['is_verified']);
                @endphp
                <article
                    data-gsap-reveal
                    data-ecosystem-card="{{ $isVerified ? 'verified' : 'proposed' }}"
                    class="{{ $colSpan }} group relative flex flex-col justify-between rounded-2xl p-5 transition-all duration-300 hover:-translate-y-0.5 flowiq-glass-panel"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-cyan)] transition-colors group-hover:border-[var(--border-accent)]">
                                <i data-lucide="{{ $domain['icon'] }}" class="h-5 w-5"></i>
                            </span>

                            @if ($isVerified)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    <span>{{ $domain['status_label'] }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2.5 py-0.5 text-[11px] font-medium text-[var(--text-secondary)]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#818CF8]"></span>
                                    <span>{{ $domain['status_label'] }}</span>
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-4 font-display text-lg font-bold text-[var(--text-primary)]">
                            {{ $domain['name'] }}
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $domain['description'] }}
                        </p>
                    </div>

                    {{-- Technology Chips --}}
                    <div class="mt-5 space-y-2 border-t border-[var(--border-subtle)] pt-4">
                        @foreach ($domain['technologies'] as $tech)
                            <div class="flex items-center justify-between gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/70 px-3 py-2">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-[var(--text-primary)]">
                                        {{ $tech['name'] }}
                                    </p>
                                    <p class="truncate text-[11px] text-[var(--text-secondary)]">
                                        {{ $tech['role'] }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                    {{ $tech['status'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Transparency & Trademark Notice --}}
        <div
            data-gsap-reveal
            class="mt-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/60 px-5 py-4 sm:flex-row sm:items-center"
        >
            <div class="flex items-start gap-3">
                <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-[var(--accent-cyan)]"></i>
                <p class="text-xs leading-relaxed text-[var(--text-secondary)]">
                    <strong class="font-semibold text-[var(--text-primary)]">Capability &amp; Trademark Transparency:</strong>
                    Items marked <em>Verified Active</em> are live in this codebase today; items marked <em>Proposed Capability / Integration</em> represent architecture targets awaiting client or project scoping. Third-party product names refer strictly to interoperability and do not imply official vendor partnerships, certifications, or endorsements.
                </p>
            </div>
        </div>
    </div>
</section>
