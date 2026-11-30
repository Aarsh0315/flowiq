@props([
    'heading' => 'Dashboard',
    'subheading' => '',
    'adminUser' => null,
    'unreadCount' => 0,
    'unreadNotifications' => collect(),
    'notificationPreferences' => [],
])

<header class="sticky top-0 z-30 border-b border-[var(--admin-line)] bg-[var(--admin-surface)]/90 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-2.5 px-3 sm:gap-3 sm:px-6 lg:px-8">
        {{-- Left: Mobile Drawer Button & Page Heading --}}
        <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
            <button
                type="button"
                data-mobile-sidebar-open-btn
                aria-label="Open navigation menu"
                aria-controls="admin-sidebar"
                aria-expanded="false"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl admin-btn-secondary lg:hidden"
            >
                <i data-lucide="menu" class="h-4 w-4"></i>
            </button>

            <div class="min-w-0">
                <h1 class="truncate font-display text-base font-bold tracking-tight text-[var(--admin-ink)] sm:text-xl">
                    {{ $heading }}
                </h1>
                @if ($subheading)
                    <p class="hidden truncate text-xs text-[var(--admin-muted)] md:block">
                        {{ $subheading }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Right: Public Site Link, Theme Switcher, Notifications & Admin Badge --}}
        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2.5">
            <a
                href="{{ route('home') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="hidden sm:inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"
            >
                <span>Public Site</span>
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            </a>

            {{-- Persistent Light / Dark Theme Toggle --}}
            <button
                type="button"
                data-admin-theme-toggle
                aria-label="Toggle admin light or dark mode"
                aria-pressed="false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl admin-btn-secondary"
            >
                <i data-lucide="moon" class="h-4 w-4 admin-theme-moon"></i>
                <i data-lucide="sun" class="h-4 w-4 admin-theme-sun"></i>
            </button>

            {{-- Notifications Popover --}}
            <div class="relative">
                <button
                    type="button"
                    data-notifications-toggle
                    aria-label="Notifications ({{ (int) $unreadCount }} alerts)"
                    aria-expanded="false"
                    class="relative inline-flex h-9 w-9 items-center justify-center rounded-xl admin-btn-secondary"
                >
                    <i data-lucide="bell" class="h-4 w-4"></i>
                    @if ((int) $unreadCount > 0)
                        <span
                            data-unread-bell-badge
                            class="absolute -right-1 -top-1 inline-flex min-w-[18px] items-center justify-center rounded-full bg-[#FFB5C5] px-1 text-[10px] font-bold leading-[18px] text-[#141414] ring-2 ring-[var(--admin-surface)]"
                        >
                            {{ (int) $unreadCount > 99 ? '99+' : (int) $unreadCount }}
                        </span>
                    @endif
                </button>

                <div
                    data-notifications-panel
                    role="region"
                    aria-label="Admin notifications"
                    class="hidden fixed inset-x-3 top-[68px] sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80 rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-surface)] p-4 shadow-xl"
                >
                    <div class="flex items-center justify-between border-b border-[var(--admin-line)] pb-2.5">
                        <span class="font-display text-xs font-bold text-[var(--admin-ink)]">Notifications</span>
                        <x-admin.badge :variant="(int) $unreadCount > 0 ? 'pink' : 'neutral'">
                            {{ (int) $unreadCount }} alerts
                        </x-admin.badge>
                    </div>

                    @if (count($unreadNotifications) > 0)
                        <div class="mt-2.5 divide-y divide-[var(--admin-line)] max-h-64 overflow-y-auto">
                            @foreach ($unreadNotifications as $notif)
                                <a
                                    href="{{ $notif['href'] }}"
                                    class="block py-2.5 transition-colors hover:opacity-85"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate text-xs font-bold text-[var(--admin-ink)]">
                                            {{ $notif['title'] }}
                                        </span>
                                        <span class="shrink-0 font-mono text-[10px] text-[var(--admin-muted)]">
                                            {{ $notif['submitted_at']?->diffForHumans(short: true) }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[11px] text-[var(--admin-muted)]">
                                        <span class="font-semibold text-[var(--admin-pink-ink)]">{{ $notif['type_label'] }}</span> · {{ $notif['subtitle'] }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                        @if (($notificationPreferences['notify_enquiries'] ?? false) || ($notificationPreferences['notify_demos'] ?? false))
                            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-[var(--admin-line)] pt-2.5 text-[11px]">
                                @if ($notificationPreferences['notify_enquiries'])
                                    <a href="{{ route('admin.enquiries.index', ['read' => 'unread']) }}" class="font-semibold text-[var(--admin-pink-ink)] hover:underline">Unread Enquiries</a>
                                @endif
                                @if ($notificationPreferences['notify_demos'])
                                    <a href="{{ route('admin.demo-requests.index', ['read' => 'unread']) }}" class="font-semibold text-[var(--admin-pink-ink)] hover:underline">Unread Demos</a>
                                @endif
                            </div>
                        @endif
                    @else
                        <x-admin.empty-state
                            icon="bell"
                            title="No alerts"
                            description="Enabled enquiry, demo, and follow-up alerts appear here."
                            :compact="true"
                        />
                    @endif
                </div>
            </div>

            {{-- Signed-In Administrator Identity --}}
            @if ($adminUser)
                <a
                    href="{{ route('admin.profile.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] px-2 py-1.5 sm:px-2.5 transition-colors hover:border-[var(--admin-pink-border)]"
                    title="{{ $adminUser->name }} · {{ $adminUser->roleLabel() }}"
                >
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#141414] text-[11px] font-bold text-[#FFB5C5]">
                        {{ $adminUser->initials() }}
                    </span>
                    <span class="hidden text-left md:block">
                        <span class="block max-w-[130px] truncate text-xs font-semibold leading-tight text-[var(--admin-ink)]">
                            {{ $adminUser->name }}
                        </span>
                        <span class="block text-[10px] font-medium leading-tight text-[var(--admin-muted)]">
                            {{ $adminUser->roleLabel() }}
                        </span>
                    </span>
                </a>
            @endif
        </div>
    </div>
</header>
