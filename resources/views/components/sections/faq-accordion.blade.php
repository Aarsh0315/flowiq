@props([
    'faqs' => [],
])

<section
    id="faq"
    aria-labelledby="faq-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="text-center" data-gsap-reveal>
            <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                <span>Section 12 · Frequently Asked Questions</span>
            </div>
            <h2
                id="faq-heading"
                class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                Clear Answers on Architecture, Scope &amp; Governance.
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-[var(--text-secondary)]">
                Everything you need to know about how FlowIQ designs, scopes, and supports automation systems and custom software.
            </p>
        </div>

        {{-- Accessible Keyboard-Navigable FAQ Accordion --}}
        <div class="mt-12 space-y-3.5" data-faq-accordion>
            @foreach ($faqs as $index => $faq)
                @php
                    $isFirst = $index === 0;
                    $buttonId = 'faq-trigger-' . $faq['id'];
                    $panelId = 'faq-panel-' . $faq['id'];
                @endphp
                <div
                    data-gsap-reveal
                    data-faq-item
                    class="overflow-hidden rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 transition-colors hover:border-[var(--border-accent)]"
                >
                    <h3>
                        <button
                            type="button"
                            id="{{ $buttonId }}"
                            data-faq-trigger
                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                            aria-controls="{{ $panelId }}"
                            class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left focus:outline-none"
                        >
                            <span class="flex flex-wrap items-center gap-2.5">
                                <span class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2 py-0.5 font-mono text-[10px] font-semibold text-[var(--accent-cyan)]">
                                    {{ $faq['category'] }}
                                </span>
                                <span class="font-display text-base font-bold text-[var(--text-primary)] sm:text-lg">
                                    {{ $faq['question'] }}
                                </span>
                            </span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-canvas)] text-[var(--accent-cyan)]">
                                <i
                                    data-lucide="chevron-down"
                                    data-faq-chevron
                                    class="h-4 w-4 transition-transform duration-200 {{ $isFirst ? 'rotate-180' : '' }}"
                                ></i>
                            </span>
                        </button>
                    </h3>

                    <div
                        id="{{ $panelId }}"
                        role="region"
                        aria-labelledby="{{ $buttonId }}"
                        data-faq-panel
                        class="{{ $isFirst ? '' : 'hidden' }} border-t border-[var(--border-subtle)] px-6 py-4 text-sm leading-relaxed text-[var(--text-secondary)]"
                    >
                        <p>{{ $faq['answer'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
