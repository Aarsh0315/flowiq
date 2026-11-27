@props([
    'navigation' => [],
    'featuredProducts' => [],
    'allProducts' => [],
    'footer' => [],
])

@php
    $footerProducts = ! empty($allProducts) ? $allProducts : $featuredProducts;
@endphp

<footer
    aria-labelledby="footer-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-primary)] py-14"
>
    <h2 id="footer-heading" class="sr-only">FlowIQ Technologies Footer</h2>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            {{-- Col 1: Brand Info (4 Cols) --}}
            <div class="md:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#2563EB] text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="2.4" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg font-bold tracking-tight text-[var(--text-primary)]">
                        Flow<span class="text-[var(--accent-primary)]">IQ</span> Technologies
                    </span>
                </a>

                <p class="mt-3 max-w-sm text-sm leading-relaxed text-[var(--text-secondary)]">
                    Intelligence in Motion. Intelligent automation, AI-powered product concepts, and custom software solutions built to transform how businesses operate.
                </p>
            </div>

            {{-- Col 2: Complete 10-Product Portfolio (5 Cols) --}}
            <div class="md:col-span-5">
                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                    Product Portfolio (In Development &amp; Preview)
                </h3>
                <ul class="mt-3 grid grid-cols-1 gap-x-4 gap-y-2 text-xs text-[var(--text-secondary)] sm:grid-cols-2">
                    @foreach ($footerProducts as $product)
                        @php
                            $footerProductHref = ! empty($product['has_dedicated_page'])
                                ? route('products.show', $product['slug'])
                                : route('products.index') . '#product-' . $product['slug'];
                        @endphp
                        <li>
                            <a href="{{ $footerProductHref }}" class="transition-colors hover:text-[var(--accent-primary)]">
                                {{ $product['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3">
                    <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[var(--accent-primary)] hover:underline">
                        Explore Full 10-Product Catalogue →
                    </a>
                </div>
            </div>

            {{-- Col 3: Company, Services & Legal (3 Cols) --}}
            <div class="grid grid-cols-2 gap-6 md:col-span-3">
                <div>
                    <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                        Company
                    </h3>
                    <ul class="mt-3 space-y-2 text-xs text-[var(--text-secondary)]">
                        <li><a href="{{ route('demo.show') }}" class="font-semibold text-[var(--accent-primary)] hover:underline">Book a Demo</a></li>
                        <li><a href="{{ route('home') }}#services" class="hover:text-[var(--accent-primary)]">Services</a></li>
                        <li><a href="{{ route('home') }}#technologies" class="hover:text-[var(--accent-primary)]">Technologies</a></li>
                        <li><a href="{{ route('home') }}#why-flowiq" class="hover:text-[var(--accent-primary)]">Why FlowIQ</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-[var(--accent-primary)]">About Us</a></li>
                        <li><a href="#consultation" class="hover:text-[var(--accent-primary)]">Let's Talk</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                        Legal &amp; Trust
                    </h3>
                    <ul class="mt-3 space-y-2 text-xs text-[var(--text-secondary)]">
                        @foreach (($footer['legal_links'] ?? []) as $legal)
                            <li>
                                <a href="{{ $legal['href'] }}" class="transition-colors hover:text-[var(--accent-primary)]">
                                    {{ $legal['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-4 border-t border-[var(--border-subtle)] pt-6 text-xs text-[var(--text-secondary)] sm:flex-row sm:items-center">
            <p>
                &copy; {{ date('Y') }} FlowIQ Technologies. All rights reserved. Self-hosted fonts licensed under SIL OFL-1.1 (<a href="/fonts/OFL-LICENSES.txt" class="text-[var(--accent-primary)] hover:underline">Font Licenses</a>).
            </p>
            <p>
                All product mockups represent conceptual previews of products currently in development.
            </p>
        </div>
    </div>
</footer>
