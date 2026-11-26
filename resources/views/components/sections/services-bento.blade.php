@props([
    'proposedServices' => [],
])

<section
    id="services"
    aria-labelledby="services-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                    <span>Section 04 · Proposed Service Catalogue</span>
                </div>
                <h2
                    id="services-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Intelligent Automation &amp; Custom Software Capabilities.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Ten specialized capability domains engineered to reduce manual overhead, connect disparate applications, and build resilient custom software platforms.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-3.5 py-2 text-xs text-[var(--text-secondary)]">
                <span class="h-2 w-2 rounded-full bg-[#22D3EE]"></span>
                <span>Catalogue Status: <strong class="font-semibold text-[var(--text-primary)]">Development Preview</strong></span>
            </div>
        </div>

        {{-- 12-Column Asymmetric Bento Grid --}}
        <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
            @foreach ($proposedServices as $service)
                @php
                    $isCyan = ($service['accent'] ?? 'cyan') === 'cyan';
                    $isVerified = !empty($service['is_verified']);
                @endphp
                <article
                    data-gsap-reveal
                    class="{{ $service['bento_span'] ?? 'lg:col-span-4' }} group relative flex flex-col justify-between rounded-2xl p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-[var(--border-accent)] flowiq-glass-panel"
                >
                    <div>
                        {{-- Card Top Metadata Bar --}}
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] {{ $isCyan ? 'text-[var(--accent-cyan)]' : 'text-[var(--accent-violet)]' }} transition-transform duration-300 group-hover:scale-105">
                                    <i data-lucide="{{ $service['icon'] }}" class="h-5 w-5"></i>
                                </span>
                                <span class="font-mono text-xs font-semibold text-[var(--text-secondary)]">
                                    {{ $service['id'] }}
                                </span>
                            </div>

                            @if ($isVerified)
                                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">
                                    {{ $service['status'] }}
                                </span>
                            @else
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold flowiq-badge">
                                    {{ $service['status'] }}
                                </span>
                            @endif
                        </div>

                        {{-- Title & Concise Description --}}
                        <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-cyan)] transition-colors">
                            {{ $service['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $service['short_description'] }}
                        </p>

                        {{-- Potential Business Benefits --}}
                        <div class="mt-5">
                            <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--text-secondary)]">
                                Potential Business Benefits
                            </p>
                            <ul class="mt-2 space-y-1.5">
                                @foreach ($service['benefits'] as $benefit)
                                    <li class="flex items-start gap-2 text-xs text-[var(--text-primary)]/90">
                                        <i data-lucide="check-circle-2" class="mt-0.5 h-3.5 w-3.5 shrink-0 {{ $isCyan ? 'text-[var(--accent-cyan)]' : 'text-[var(--accent-violet)]' }}"></i>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Accessible Interactive Details Disclosure (Use Cases & Integrations) --}}
                    <div class="mt-6 border-t border-[var(--border-subtle)] pt-4">
                        <details class="group/details">
                            <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg py-1 text-xs font-semibold text-[var(--accent-cyan)] hover:underline focus:outline-none">
                                <span>Inspect Example Use Cases &amp; Stack</span>
                                <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open/details:rotate-180"></i>
                            </summary>

                            <div class="mt-3 space-y-3 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 p-3.5 text-xs">
                                <p class="leading-relaxed text-[var(--text-secondary)]">
                                    {{ $service['detailed_description'] }}
                                </p>

                                <div>
                                    <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--text-primary)]">
                                        Example Use Cases
                                    </p>
                                    <ul class="mt-1.5 space-y-1 text-[var(--text-secondary)]">
                                        @foreach ($service['use_cases'] as $useCase)
                                            <li class="flex items-center gap-1.5">
                                                <i data-lucide="chevron-right" class="h-3 w-3 text-[var(--accent-cyan)]"></i>
                                                <span>{{ $useCase }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($service['integrations'] as $integration)
                                        <span class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                            {{ $integration }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </details>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
