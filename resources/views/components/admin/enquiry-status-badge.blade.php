@props([
    'status' => 'new',
])

@php
    $meta = match ($status) {
        'new' => [
            'label' => 'New',
            'classes' => 'border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]',
            'dot' => 'bg-[#FFB5C5]',
        ],
        'in_progress' => [
            'label' => 'In Progress',
            'classes' => 'border-[var(--admin-line-strong)] bg-[var(--admin-ink)] text-[var(--admin-bg)]',
            'dot' => 'bg-[#FFB5C5]',
        ],
        'scheduled' => [
            'label' => 'Scheduled',
            'classes' => 'border-[var(--admin-line-strong)] bg-[var(--admin-ink)] text-[var(--admin-bg)]',
            'dot' => 'bg-[#FFB5C5]',
        ],
        'contacted' => [
            'label' => 'Contacted',
            'classes' => 'border-[var(--admin-line-strong)] bg-[var(--admin-surface)] text-[var(--admin-ink)]',
            'dot' => 'bg-[var(--admin-ink)]',
        ],
        'resolved' => [
            'label' => 'Resolved',
            'classes' => 'border-emerald-500/35 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
            'dot' => 'bg-emerald-500',
        ],
        'completed' => [
            'label' => 'Completed',
            'classes' => 'border-emerald-500/35 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
            'dot' => 'bg-emerald-500',
        ],
        'closed' => [
            'label' => 'Closed',
            'classes' => 'border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]',
            'dot' => 'bg-[var(--admin-faint)]',
        ],
        'cancelled' => [
            'label' => 'Cancelled',
            'classes' => 'border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]',
            'dot' => 'bg-[var(--admin-faint)]',
        ],
        default => [
            'label' => ucfirst(str_replace('_', ' ', (string) $status)),
            'classes' => 'border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]',
            'dot' => 'bg-[var(--admin-faint)]',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold leading-4 whitespace-nowrap ' . $meta['classes']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}" aria-hidden="true"></span>
    <span>{{ $meta['label'] }}</span>
</span>
