@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'pink' => 'border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]',
        'soon' => 'border-[#333338] bg-[#222226] text-[#FFB5C5]',
        'dark' => 'border-[var(--admin-line-strong)] bg-[var(--admin-ink)] text-[var(--admin-bg)]',
        default => 'border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold leading-4 ' . $classes]) }}>
    {{ $slot }}
</span>
