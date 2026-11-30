@props([
    'href' => route('admin.dashboard'),
    'darkSurface' => false,
    'collapsible' => false,
])

<a
    href="{{ $href }}"
    class="inline-flex items-center gap-2.5 focus:outline-none"
    aria-label="FlowIQ Admin"
>
    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] {{ $darkSurface ? 'bg-[#F5F5F5] text-[#121212]' : 'bg-[var(--admin-ink)] text-[var(--admin-bg)]' }}">
        <svg viewBox="0 0 36 36" width="32" height="32" fill="none" aria-hidden="true">
            <rect width="36" height="36" rx="9" fill="currentColor" />
            <path
                d="M9 20a8 8 0 0 1 8-8h9M27 16a8 8 0 0 1-8 8h-9"
                stroke="{{ $darkSurface ? '#121212' : 'var(--admin-surface)' }}"
                stroke-width="2.1"
                stroke-linecap="round"
            />
            <circle cx="18" cy="18" r="2.5" fill="#FFB5C5" />
        </svg>
    </span>

    <span class="flex items-center gap-2 {{ $collapsible ? 'admin-sidebar-collapsible' : '' }}">
        <span class="font-display text-lg font-bold tracking-tight {{ $darkSurface ? 'text-[#F5F5F5]' : 'text-[var(--admin-ink)]' }}">
            FlowIQ
        </span>
        <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider {{ $darkSurface ? 'border-[#FFB5C5]/35 bg-[#FFB5C5]/15 text-[#FFB5C5]' : 'border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]' }}">
            Admin
        </span>
    </span>
</a>
