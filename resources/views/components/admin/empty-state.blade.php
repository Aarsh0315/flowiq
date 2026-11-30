@props([
    'icon' => 'inbox',
    'title' => 'No records yet',
    'description' => '',
    'compact' => false,
])

<div class="flex flex-col items-center justify-center text-center {{ $compact ? 'py-8 px-4' : 'py-11 px-6' }}">
    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </span>

    <h3 class="mt-3.5 font-display text-sm font-bold text-[var(--admin-ink)]">
        {{ $title }}
    </h3>

    @if ($description)
        <p class="mt-1 max-w-sm text-xs leading-relaxed text-[var(--admin-muted)]">
            {{ $description }}
        </p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
