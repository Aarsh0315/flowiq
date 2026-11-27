<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Synchronous Theme Initialization (Light Default + Persistent User Preference) --}}
    <script>
        (function () {
            try {
                var params = new URLSearchParams(window.location.search);
                var queryTheme = params.get('theme');
                var saved = localStorage.getItem('flowiq-theme');
                var theme = (queryTheme === 'light' || queryTheme === 'dark')
                    ? queryTheme
                    : ((saved === 'light' || saved === 'dark') ? saved : 'light');
                if (queryTheme === 'light' || queryTheme === 'dark') {
                    localStorage.setItem('flowiq-theme', theme);
                }
                var root = document.documentElement;
                root.setAttribute('data-theme', theme);
                root.classList.toggle('dark', theme === 'dark');
                root.classList.toggle('light', theme === 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <title>{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'We build intelligent automation, AI solutions and custom technology that simplify operations and help businesses grow.' }}">
    <meta name="robots" content="{{ config('app.allow_indexing', false) ? 'index, follow' : 'noindex, nofollow' }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Open Graph Metadata --}}
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:site_name" content="{{ $seo['site_name'] ?? 'FlowIQ Technologies' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:image" content="{{ $seo['og_image'] ?? (rtrim((string) config('app.url', 'https://flowiq.test'), '/') . '/images/company/about-flowiq-vision.svg') }}">

    {{-- Twitter Card Metadata --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">

    {{-- Structured Data (JSON-LD) --}}
    @php
        $faqEntities = [];
        foreach (($faqs ?? []) as $faqItem) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $faqItem['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faqItem['answer'],
                ],
            ];
        }

        $graph = [
            [
                '@type' => 'Organization',
                'name' => 'FlowIQ Technologies',
                'alternateName' => 'FlowIQ',
                'url' => config('app.url', 'https://flowiq.test'),
                'slogan' => 'Intelligence in Motion.',
                'description' => $seo['description'] ?? '',
            ],
            [
                '@type' => 'WebSite',
                'name' => 'FlowIQ Technologies',
                'url' => config('app.url', 'https://flowiq.test'),
            ],
        ];

        if (! empty($faqEntities)) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ];
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="hero-top" class="antialiased selection:bg-[#2563EB]/15 selection:text-[#2563EB]">
    {{-- Keyboard Accessibility Skip Link --}}
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold flowiq-btn-primary"
    >
        Skip to main content
    </a>

    @php
        $allNavProducts = $products ?? app(\App\Services\Content\ProductContentService::class)->getAllProducts();
    @endphp

    {{-- Clean Sticky Navigation Bar --}}
    <x-layout.navbar
        :navigation="$navigation ?? []"
        :featured-products="$featuredProducts ?? []"
        :all-products="$allNavProducts"
    />

    {{-- Main Page Content --}}
    <main id="main-content" class="relative overflow-x-clip">
        @yield('content')
    </main>

    {{-- Minimal Enterprise Footer --}}
    <x-layout.footer
        :navigation="$navigation ?? []"
        :featured-products="$featuredProducts ?? []"
        :all-products="$allNavProducts"
        :footer="$footer ?? []"
    />
</body>
</html>
