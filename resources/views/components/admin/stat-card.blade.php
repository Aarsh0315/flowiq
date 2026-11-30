@props([
    'label',
    'value' => 0,
    'icon' => 'bar-chart-3',
    'badge' => '0',
    'footnote' => '',
])

<article class="relative overflow-hidden rounded-2xl p-5 sm:p-6 admin-card">
    <div class="flex items-start justify-between gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]">
            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
        </span>

        <x-admin.badge variant="neutral">
            {{ $badge }}
        </x-admin.badge>
    </div>

    <div class="mt-4">
        <p class="text-xs font-medium uppercase tracking-wider text-[var(--admin-muted)]">
            {{ $label }}
        </p>
        <p class="mt-1 font-display text-3xl font-bold tracking-tight text-[var(--admin-ink)]">
            {{ number_format((int) $value) }}
        </p>
    </div>

    @if ($footnote)
        <p class="mt-3 border-t border-[var(--admin-line)] pt-3 text-xs text-[var(--admin-muted)]">
            {{ $footnote }}
        </p>
    @endif
</article>
