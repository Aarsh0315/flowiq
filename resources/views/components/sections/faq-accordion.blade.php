@props([
    'faqs' => [],
    'eyebrow' => 'Frequently Asked Questions',
    'heading' => 'Common questions about working with FlowIQ.',
])

<section
    id="faq"
    aria-labelledby="faq-heading"
    class="py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-gsap-reveal>
            <p class="text-sm font-semibold text-[var(--accent-primary)]">
                {{ $eyebrow }}
            </p>
            <h2
                id="faq-heading"
                class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                {{ $heading }}
            </h2>
        </div>

        <div class="mt-12 space-y-3" data-faq-accordion>
            @foreach ($faqs as $index => $faq)
                @php
                    $isFirst = $index === 0;
                    $buttonId = 'faq-trigger-' . $faq['id'];
                    $panelId = 'faq-panel-' . $faq['id'];
                @endphp
                <div
                    data-gsap-reveal
                    data-faq-item
                    class="overflow-hidden rounded-2xl flowiq-card"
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
                            <span class="font-display text-base font-bold text-[var(--text-primary)] sm:text-lg">
                                {{ $faq['question'] }}
                            </span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-subtle)] text-[var(--accent-primary)]">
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
