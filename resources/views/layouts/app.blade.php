<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Synchronous Theme Initialization to Prevent Theme Flash (FOUC) --}}
    <script>
        (function () {
            try {
                var params = new URLSearchParams(window.location.search);
                var queryTheme = params.get('theme');
                var saved = localStorage.getItem('flowiq-theme');
                var theme = (queryTheme === 'light' || queryTheme === 'dark')
                    ? queryTheme
                    : ((saved === 'light' || saved === 'dark') ? saved : 'dark');
                if (queryTheme === 'light' || queryTheme === 'dark') {
                    localStorage.setItem('flowiq-theme', theme);
                }
                var root = document.documentElement;
                root.setAttribute('data-theme', theme);
                root.classList.toggle('dark', theme === 'dark');
                root.classList.toggle('light', theme === 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <title>{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'FlowIQ designs intelligent automation systems, AI-powered solutions and custom digital technologies.' }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Open Graph Metadata --}}
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:site_name" content="{{ $seo['site_name'] ?? 'FlowIQ Technologies' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Twitter Card Metadata --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'FlowIQ Technologies — Intelligence in Motion.' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">

    {{-- Structured Data (JSON-LD) without unverified registration claims --}}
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
<body id="hero-top" class="antialiased selection:bg-[#22D3EE]/25 selection:text-[#22D3EE]">
    {{-- Keyboard Accessibility Skip Link --}}
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold flowiq-btn-primary"
    >
        Skip to main content
    </a>

    {{-- Section 01: Sticky Responsive Navigation Bar --}}
    <x-layout.navbar
        :navigation="$navigation ?? []"
        :proposed-services="$proposedServices ?? []"
        :solution-pillars="$solutionPillars ?? []"
    />

    {{-- Main Page Landmark (Sections 02 through 13) --}}
    <main id="main-content" class="relative overflow-x-clip">
        @yield('content')
    </main>

    {{-- Section 14: Structured Footer --}}
    <x-layout.footer
        :navigation="$navigation ?? []"
        :proposed-services="$proposedServices ?? []"
        :solution-pillars="$solutionPillars ?? []"
        :footer="$footer ?? []"
    />
</body>
</html>
