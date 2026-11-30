<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seo['title'] ?? 'FlowIQ — Intelligence in Motion' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Discover intelligent automation solutions designed to simplify customer communication and everyday business operations.' }}">
    <meta name="robots" content="{{ config('app.allow_indexing', false) ? 'index, follow' : 'noindex, nofollow' }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Open Graph Metadata --}}
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:site_name" content="{{ $seo['site_name'] ?? 'FlowIQ' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'FlowIQ — Intelligence in Motion' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Twitter Card Metadata --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'FlowIQ — Intelligence in Motion' }}">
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
                'name' => 'FlowIQ',
                'url' => config('app.url', 'https://flowiq.test'),
                'slogan' => 'Intelligence in Motion',
                'description' => $seo['description'] ?? '',
            ],
            [
                '@type' => 'WebSite',
                'name' => 'FlowIQ',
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

        $publicNavProducts = app(\App\Services\Content\ProductContentService::class)->getAllProducts();
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <script>
        try {
            if (localStorage.getItem('flowiq-theme') === 'dark') {
                document.documentElement.dataset.theme = 'dark';
                document.documentElement.classList.add('dark');
            }
        } catch {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="hero-top" class="antialiased {{ request()->routeIs('home') ? 'marketing-page' : 'marketing-page inner-page' }}">
    {{-- Keyboard Accessibility Skip Link --}}
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold flowiq-btn-primary"
    >
        Skip to main content
    </a>

    {{-- Floating navigation --}}
    <x-layout.navbar
        :all-products="$publicNavProducts"
    />

    {{-- Main Page Content --}}
    <main id="main-content" class="relative overflow-x-clip">
        @yield('content')
    </main>

    {{-- Site footer --}}
    <x-layout.footer
        :all-products="$publicNavProducts"
        :footer="$footer ?? []"
    />
</body>
</html>
