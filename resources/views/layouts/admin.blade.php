<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" data-sidebar-collapsed="false">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $pageTitle ?? 'Dashboard — FlowIQ Admin' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <script>
        try {
            const savedTheme = localStorage.getItem('flowiq-admin-theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.dataset.theme = savedTheme;
                document.documentElement.classList.toggle('dark', savedTheme === 'dark');
            }
            if (localStorage.getItem('flowiq-admin-sidebar') === 'collapsed') {
                document.documentElement.dataset.sidebarCollapsed = 'true';
            }
        } catch {}
    </script>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen antialiased">
    <a
        href="#admin-main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-xl focus:px-4 focus:py-2.5 focus:text-xs focus:font-semibold admin-btn-primary"
    >
        Skip to main content
    </a>

    {{-- Mobile / Tablet Backdrop --}}
    <div
        data-mobile-sidebar-backdrop
        aria-hidden="true"
        class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-xs lg:hidden"
    ></div>

    <div class="admin-shell min-h-screen">
        {{-- Collapsible Dark Sidebar --}}
        <x-admin.sidebar
            :items="$sidebarItems ?? []"
            :active-nav="$activeNav ?? 'dashboard'"
            :admin-user="$adminUser ?? auth()->user()"
        />

        {{-- Main Workspace Column --}}
        <div class="admin-main-wrapper flex min-h-screen flex-col">
            <x-admin.topbar
                :heading="$pageHeading ?? 'Dashboard'"
                :subheading="$pageSubheading ?? ''"
                :admin-user="$adminUser ?? auth()->user()"
                :unread-count="$unreadTotalCount ?? ($unreadEnquiriesCount ?? 0)"
                :unread-notifications="$unreadNotifications ?? collect()"
                :notification-preferences="$notificationPreferences ?? []"
            />

            <main id="admin-main-content" class="flex-1 px-3 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-8">
                <div class="mx-auto max-w-7xl space-y-5">
                    @if (session('admin_notice'))
                        <div
                            role="status"
                            aria-live="polite"
                            class="flex items-center justify-between gap-3 rounded-2xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] px-4 py-3 text-xs font-semibold text-[var(--admin-ink)]"
                        >
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[var(--admin-pink-ink)]"></i>
                                <span>{{ session('admin_notice') }}</span>
                            </span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div
                            role="alert"
                            class="rounded-2xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-xs font-medium text-red-700 dark:text-red-300"
                        >
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-[var(--admin-line)] px-4 py-4 text-xs text-[var(--admin-muted)] sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-2 sm:flex-row sm:items-center">
                    <span>FlowIQ Admin Console</span>
                    <span>Intelligence in Motion · Internal Workspace</span>
                </div>
            </footer>
        </div>
    </div>

    {{-- Reusable Confirmation Dialog --}}
    <x-admin.confirm-dialog />
</body>
</html>
