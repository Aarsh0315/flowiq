@props([
    'navigation' => [],
    'featuredProducts' => [],
    'allProducts' => [],
])

@php
    $dropdownProducts = ! empty($allProducts) ? $allProducts : $featuredProducts;
    $isHome = request()->routeIs('home');
    $isProducts = request()->routeIs('products.*');
    $isServices = request()->routeIs('services.*');
    $isTech = request()->routeIs('technologies.*');
    $isAbout = request()->routeIs('about.*');
    $isContact = request()->routeIs('contact.*');
@endphp

<header
    data-navbar
    data-gsap-nav
    class="sticky top-0 z-50 w-full flowiq-nav transition-shadow duration-200"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Refined FlowIQ Brand Presentation --}}
        <a
            href="{{ route('home') }}"
            class="group inline-flex items-center gap-3 focus:outline-none"
            aria-label="FlowIQ Technologies — Intelligence in Motion"
        >
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#2563EB] text-white shadow-sm transition-transform duration-200 group-hover:scale-105">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="2.4" fill="currentColor"/>
                </svg>
            </span>

            <span class="flex flex-col">
                <span class="font-display text-xl font-bold leading-none tracking-tight text-[var(--text-primary)]">
                    Flow<span class="text-[var(--accent-primary)]">IQ</span>
                </span>
                <span class="mt-0.5 text-[10px] font-medium tracking-wider text-[var(--text-secondary)]">
                    Intelligence in Motion
                </span>
            </span>
        </a>

        {{-- Primary Desktop Navigation: Home, Products, Services, Technologies, About, Contact --}}
        <nav aria-label="Primary Navigation" class="hidden md:flex md:items-center md:gap-1 lg:gap-1.5">
            <a
                href="{{ route('home') }}"
                @if ($isHome) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isHome ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
            >
                Home
            </a>

            {{-- Products Dropdown --}}
            <div class="relative" data-dropdown-container>
                <button
                    type="button"
                    data-dropdown-trigger="nav-products-dropdown"
                    aria-expanded="false"
                    aria-controls="nav-products-dropdown"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isProducts ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
                >
                    <span>Products</span>
                    <i data-lucide="chevron-down" data-dropdown-chevron class="h-4 w-4 transition-transform duration-200"></i>
                </button>

                <div
                    id="nav-products-dropdown"
                    role="region"
                    aria-label="FlowIQ Products Menu"
                    class="hidden absolute left-1/2 top-full mt-2.5 w-[620px] -translate-x-1/2 rounded-2xl p-4 flowiq-dropdown"
                >
                    <div class="mb-3 flex items-center justify-between border-b border-[var(--border-subtle)] pb-2.5">
                        <div>
                            <p class="font-display text-xs font-bold uppercase tracking-wider text-[var(--accent-primary)]">
                                Complete Product Portfolio (10)
                            </p>
                            <p class="text-xs text-[var(--text-secondary)]">
                                Intelligent automation &amp; AI products in development and concept preview
                            </p>
                        </div>
                        <a
                            href="{{ route('products.index') }}"
                            class="text-xs font-semibold text-[var(--accent-primary)] hover:underline"
                        >
                            Catalogue View →
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-1">
                        @foreach ($dropdownProducts as $product)
                            @php
                                $productHref = ! empty($product['has_dedicated_page'])
                                    ? route('products.show', $product['slug'])
                                    : route('products.index') . '#product-' . $product['slug'];
                            @endphp
                            <a
                                href="{{ $productHref }}"
                                class="group flex items-start gap-2.5 rounded-xl p-2 transition-colors hover:bg-[var(--bg-subtle)]"
                            >
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $product['icon'] }}" class="h-3.5 w-3.5"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)]">
                                        {{ $product['name'] }}
                                    </span>
                                    <span class="line-clamp-1 block text-[11px] text-[var(--text-secondary)]">
                                        {{ $product['status'] }}
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-3 flex items-center justify-between border-t border-[var(--border-subtle)] pt-3">
                        <a
                            href="{{ route('demo.show') }}"
                            class="text-xs font-semibold text-[#059669] hover:underline dark:text-[#34D399]"
                        >
                            Book a Product Demo →
                        </a>
                        <a
                            href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-1 rounded-lg bg-[var(--bg-badge)] px-3 py-1.5 text-xs font-semibold text-[var(--accent-primary)] transition-colors hover:bg-[var(--accent-primary)] hover:text-white"
                        >
                            <span>Explore Full Catalogue</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <a
                href="{{ route('services.index') }}"
                @if ($isServices) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isServices ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
            >
                Services
            </a>

            <a
                href="{{ route('technologies.index') }}"
                @if ($isTech) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isTech ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
            >
                Technologies
            </a>

            <a
                href="{{ route('about.index') }}"
                @if ($isAbout) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isAbout ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
            >
                About
            </a>

            <a
                href="{{ route('contact.index') }}"
                @if ($isContact) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isContact ? 'bg-[var(--bg-subtle)] text-[var(--text-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
            >
                Contact
            </a>
        </nav>

        {{-- Right Actions: Theme Switcher + Book a Demo CTA + Mobile Menu Trigger --}}
        <div class="flex items-center gap-2.5">
            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Switch to dark theme"
                class="inline-flex h-10 items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-3 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--text-primary)]"
            >
                <span data-theme-icon="dark" class="inline-flex items-center text-[var(--text-secondary)]">
                    <i data-lucide="moon" class="h-4 w-4"></i>
                </span>
                <span data-theme-icon="light" class="hidden items-center text-[var(--accent-primary)]">
                    <i data-lucide="sun" class="h-4 w-4"></i>
                </span>
                <span data-theme-label class="hidden sm:inline">Light</span>
            </button>

            <a
                href="{{ route('demo.show') }}"
                class="hidden sm:inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold flowiq-btn-primary"
            >
                <span>Book a Demo</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation-drawer"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-primary)] md:hidden"
            >
                <span data-menu-icon="open">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </span>
                <span data-menu-icon="close" class="hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </span>
            </button>
        </div>
    </div>

    {{-- Clean Mobile Navigation Drawer --}}
    <div
        id="mobile-navigation-drawer"
        data-mobile-drawer
        aria-hidden="true"
        class="hidden md:hidden fixed inset-x-0 top-[65px] z-50 max-h-[calc(100vh-65px)] overflow-y-auto border-b border-[var(--border-subtle)] bg-[var(--bg-elevated)] shadow-xl"
    >
        <div class="mx-auto max-w-7xl space-y-4 px-4 py-5 sm:px-6">
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-1">
                <a
                    href="{{ route('home') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Home
                </a>

                <details class="group rounded-xl">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">
                        <span>Products</span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="rounded-full bg-[var(--bg-badge)] px-2.5 py-0.5 text-xs font-semibold text-[var(--accent-primary)]">10 Pages</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 text-[var(--text-secondary)] transition-transform duration-200 group-open:rotate-180"></i>
                        </span>
                    </summary>
                    <div class="mt-1 space-y-0.5 border-l-2 border-[var(--border-subtle)] pl-4 ml-4">
                        <a
                            href="{{ route('products.index') }}"
                            class="block rounded-lg px-2.5 py-1.5 text-xs font-semibold text-[var(--accent-primary)] hover:bg-[var(--bg-subtle)]"
                        >
                            View Full Product Portfolio →
                        </a>
                        @foreach ($dropdownProducts as $product)
                            <a
                                href="{{ ! empty($product['has_dedicated_page']) ? route('products.show', $product['slug']) : (route('products.index') . '#product-' . $product['slug']) }}"
                                class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
                            >
                                {{ $product['name'] }}
                            </a>
                        @endforeach
                    </div>
                </details>

                <a
                    href="{{ route('services.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Services
                </a>
                <a
                    href="{{ route('technologies.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Technologies
                </a>
                <a
                    href="{{ route('about.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    About
                </a>
                <a
                    href="{{ route('contact.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Contact
                </a>
            </nav>

            <div class="border-t border-[var(--border-subtle)] pt-4">
                <a
                    href="{{ route('demo.show') }}"
                    class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold flowiq-btn-primary"
                >
                    <span>Book a Demo</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>
    </div>
</header>
