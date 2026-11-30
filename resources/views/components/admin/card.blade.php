@props([
    'title' => null,
    'subtitle' => null,
    'padded' => true,
    'overflowVisible' => false,
])

<section {{ $attributes->merge(['class' => 'rounded-2xl admin-card ' . ($overflowVisible ? 'overflow-visible' : 'overflow-hidden')]) }}>
    @if ($title || isset($headerActions))
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[var(--admin-line)] px-5 py-4 sm:px-6">
            <div>
                @if ($title)
                    <h2 class="font-display text-base font-bold tracking-tight text-[var(--admin-ink)]">
                        {{ $title }}
                    </h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-[var(--admin-muted)]">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @isset($headerActions)
                <div class="flex items-center gap-2">
                    {{ $headerActions }}
                </div>
            @endisset
        </div>
    @endif

    <div class="{{ $padded ? 'p-5 sm:p-6' : '' }}">
        {{ $slot }}
    </div>
</section>
