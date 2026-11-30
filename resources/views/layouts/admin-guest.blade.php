<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $pageTitle ?? 'Admin Sign In — FlowIQ' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <script>
        try {
            const savedTheme = localStorage.getItem('flowiq-admin-theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.dataset.theme = savedTheme;
                document.documentElement.classList.toggle('dark', savedTheme === 'dark');
            }
        } catch {}
    </script>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen antialiased admin-dots flex flex-col">
    <header class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-5 sm:px-6">
        <x-admin.brand :href="route('home')" />

        <div class="flex items-center gap-2.5">
            <a
                href="{{ route('home') }}"
                class="hidden sm:inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
            >
                <span>Back to Website</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
            </a>

            <button
                type="button"
                data-admin-theme-toggle
                aria-label="Toggle admin color theme"
                aria-pressed="false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl admin-btn-secondary"
            >
                <i data-lucide="moon" class="h-4 w-4 admin-theme-moon"></i>
                <i data-lucide="sun" class="h-4 w-4 admin-theme-sun"></i>
            </button>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-6">
        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-6xl px-4 py-5 text-center text-xs text-[var(--admin-muted)] sm:px-6">
        &copy; {{ date('Y') }} FlowIQ · Restricted Administrator Console
    </footer>
</body>
</html>
