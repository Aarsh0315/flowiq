@props([
    'items' => [],
    'activeNav' => 'dashboard',
    'adminUser' => null,
])

<aside
    id="admin-sidebar"
    aria-label="Admin navigation"
    class="admin-sidebar flex flex-col justify-between select-none"
>
    {{-- Top Brand Row --}}
    <div>
        <div class="admin-sidebar-brand-row flex h-16 items-center justify-between border-b border-[#262626] px-5">
            <x-admin.brand :dark-surface="true" :collapsible="true" />

            <button
                type="button"
                data-mobile-sidebar-close-btn
                aria-label="Close navigation menu"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#A1A1A6] transition-colors hover:bg-[#212121] hover:text-[#F5F5F5] lg:hidden"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        {{-- Navigation List --}}
        <nav class="space-y-1 px-3 py-4 overflow-y-auto max-h-[calc(100vh-10.5rem)]" aria-label="Sidebar modules">
            <p class="admin-sidebar-collapsible px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#78787E]">
                Workspace
            </p>

            @foreach ($items as $item)
                @php
                    $isActive = $activeNav === $item['key'];
                    $href = route($item['route'], $item['params'] ?? []);
                    $isComingSoon = ! empty($item['coming_soon']);
                    $badgeCount = (int) ($item['badge_count'] ?? 0);
                @endphp

                <a
                    href="{{ $href }}"
                    title="{{ $item['label'] }}{{ $isComingSoon ? ' (Coming Soon)' : ($badgeCount > 0 ? " ({$badgeCount} unread)" : '') }}"
                    @if ($isActive) aria-current="page" @endif
                    class="admin-sidebar-link group relative flex items-center justify-between gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-[#222225] text-[#FFFFFF]' : 'text-[#A6A6AC] hover:bg-[#1C1C1F] hover:text-[#F5F5F5]' }}"
                >
                    @if ($isActive)
                        <span
                            aria-hidden="true"
                            class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#FFB5C5]"
                        ></span>
                    @endif

                    <span class="flex min-w-0 items-center gap-3">
                        <span class="relative inline-flex shrink-0">
                            <i
                                data-lucide="{{ $item['icon'] }}"
                                class="h-4 w-4 shrink-0 transition-colors {{ $isActive ? 'text-[#FFB5C5]' : 'text-[#8E8E95] group-hover:text-[#FFB5C5]' }}"
                            ></i>
                            @if (! $isComingSoon && $badgeCount > 0)
                                <span class="absolute -right-1 -top-1 h-2 w-2 rounded-full bg-[#FFB5C5] lg:hidden" aria-hidden="true"></span>
                            @endif
                        </span>
                        <span class="admin-sidebar-collapsible truncate">
                            {{ $item['label'] }}
                        </span>
                    </span>

                    @if ($isComingSoon)
                        <span class="admin-sidebar-collapsible shrink-0 rounded-full border border-[#323238] bg-[#1B1B1E] px-2 py-0.5 text-[10px] font-semibold text-[#FFB5C5]">
                            Coming Soon
                        </span>
                    @elseif ($badgeCount > 0)
                        <span class="admin-sidebar-collapsible shrink-0 rounded-full bg-[#FFB5C5] px-2 py-0.5 text-[10px] font-bold text-[#141414]">
                            {{ $badgeCount > 99 ? '99+' : $badgeCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Bottom Controls: Collapse Rail & Secure Logout --}}
    <div class="border-t border-[#262626] p-3 space-y-1.5">
        <button
            type="button"
            data-sidebar-collapse-toggle
            aria-expanded="true"
            title="Collapse sidebar"
            class="admin-sidebar-link hidden lg:flex w-full items-center gap-3 rounded-xl px-3 py-2 text-xs font-medium text-[#9E9EA4] transition-colors hover:bg-[#1C1C1F] hover:text-[#F5F5F5]"
        >
            <i data-lucide="panel-left-close" class="h-4 w-4 shrink-0 admin-collapse-icon-close"></i>
            <i data-lucide="panel-left-open" class="h-4 w-4 shrink-0 admin-collapse-icon-open"></i>
            <span class="admin-sidebar-collapsible">Collapse Sidebar</span>
        </button>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button
                type="submit"
                title="Logout"
                class="admin-sidebar-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-[#D4D4D8] transition-colors hover:bg-[#FFB5C5]/15 hover:text-[#FFB5C5]"
            >
                <i data-lucide="log-out" class="h-4 w-4 shrink-0 text-[#FFB5C5]"></i>
                <span class="admin-sidebar-collapsible">Logout</span>
            </button>
        </form>
    </div>
</aside>
