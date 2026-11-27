@props([
    'navigation' => [],
    'allProducts' => [],
])

@php
    $isHome = request()->routeIs('home');
    $isProducts = request()->routeIs('products.*');
    $isAbout = request()->routeIs('about.*');
    $isContact = request()->routeIs('contact.*');
@endphp

<header
    data-navbar
    data-gsap-nav
    class="sticky top-0 z-50 w-full flowiq-nav"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        {{-- FlowIQ Brand Identity --}}
        <a
            href="{{ route('home') }}"
            class="group inline-flex items-center gap-3 focus:outline-none"
            aria-label="FlowIQ — Intelligence in Motion"
        >
            <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#303040] bg-[#181825] text-[#FF6D5A] transition-colors duration-200 group-hover:border-[#FF6D5A]/50">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="#FF6D5A" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#F8F8FC" stroke-opacity="0.78" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="2.4" fill="#FF6D5A"/>
                </svg>
            </span>

            <span class="flex flex-col">
                <span class="font-display text-lg font-bold leading-none tracking-tight text-[#F8F8FC]">
                    Flow<span class="text-[#FF6D5A]">IQ</span>
                </span>
                <span class="mt-1 text-[10px] font-medium tracking-wider text-[#A5A5B8]">
                    Intelligence in Motion
                </span>
            </span>
        </a>

        {{-- Primary Desktop Navigation: Home, Products, About, Contact --}}
        <nav aria-label="Primary Navigation" class="hidden md:flex md:items-center md:gap-1 lg:gap-2">
            <a
                href="{{ route('home') }}"
                @if ($isHome) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isHome ? 'text-[#F8F8FC]' : 'text-[#A5A5B8] hover:text-[#F8F8FC]' }}"
            >
                Home
            </a>

            {{-- Five-Product Dropdown --}}
            <div class="relative" data-dropdown-container>
                <button
                    type="button"
                    data-dropdown-trigger="nav-products-dropdown"
                    aria-expanded="false"
                    aria-controls="nav-products-dropdown"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isProducts ? 'text-[#F8F8FC]' : 'text-[#A5A5B8] hover:text-[#F8F8FC]' }}"
                >
                    <span>Products</span>
                    <i data-lucide="chevron-down" data-dropdown-chevron class="h-4 w-4 transition-transform duration-200"></i>
                </button>

                <div
                    id="nav-products-dropdown"
                    role="region"
                    aria-label="FlowIQ Products"
                    class="hidden absolute left-1/2 top-full mt-3 w-[380px] -translate-x-1/2 rounded-2xl p-3 flowiq-dropdown"
                >
                    <div class="space-y-1">
                        @foreach ($allProducts as $product)
                            <a
                                href="{{ route('products.show', $product['slug']) }}"
                                class="group flex items-center gap-3.5 rounded-xl px-3 py-2.5 transition-colors hover:bg-[#222231]"
                            >
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#303040] bg-[#10101C]"
                                    style="color: {{ $product['accent_color'] ?? '#FF6D5A' }};"
                                >
                                    <i data-lucide="{{ $product['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-[#F8F8FC] group-hover:text-[#FF6D5A]">
                                        {{ $product['name'] }}
                                    </span>
                                    <span class="line-clamp-1 block text-xs text-[#A5A5B8]">
                                        {{ $product['headline'] }}
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-2.5 flex items-center justify-between border-t border-[#303040] px-3 pt-2.5">
                        <a
                            href="{{ route('products.index') }}"
                            class="text-xs font-medium text-[#A5A5B8] transition-colors hover:text-[#F8F8FC]"
                        >
                            View All Products
                        </a>
                        <a
                            href="{{ route('demo.show') }}"
                            class="text-xs font-semibold text-[#FF6D5A] hover:text-[#FF897A]"
                        >
                            Book a Demo
                        </a>
                    </div>
                </div>
            </div>

            <a
                href="{{ route('about.index') }}"
                @if ($isAbout) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isAbout ? 'text-[#F8F8FC]' : 'text-[#A5A5B8] hover:text-[#F8F8FC]' }}"
            >
                About
            </a>

            <a
                href="{{ route('contact.index') }}"
                @if ($isContact) aria-current="page" @endif
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $isContact ? 'text-[#F8F8FC]' : 'text-[#A5A5B8] hover:text-[#F8F8FC]' }}"
            >
                Contact
            </a>
        </nav>

        {{-- Right Action: Book a Demo + Mobile Drawer Toggle --}}
        <div class="flex items-center gap-3">
            <a
                href="{{ route('demo.show') }}"
                class="hidden sm:inline-flex items-center gap-2 rounded-xl px-4.5 py-2.5 text-sm font-semibold flowiq-btn-primary"
            >
                <span>Book a Demo</span>
            </a>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation-drawer"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#303040] bg-[#181825] text-[#F8F8FC] md:hidden"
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

    {{-- Responsive Mobile Navigation Drawer --}}
    <div
        id="mobile-navigation-drawer"
        data-mobile-drawer
        aria-hidden="true"
        class="hidden md:hidden fixed inset-x-0 top-[69px] z-50 max-h-[calc(100vh-69px)] overflow-y-auto border-b border-[#303040] bg-[#181825] shadow-2xl"
    >
        <div class="mx-auto max-w-7xl space-y-4 px-4 py-5 sm:px-6">
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-1">
                <a
                    href="{{ route('home') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[#F8F8FC] hover:bg-[#222231]"
                >
                    Home
                </a>

                <details class="group rounded-xl">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3.5 py-2.5 text-base font-medium text-[#F8F8FC] hover:bg-[#222231]">
                        <span>Products</span>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-[#A5A5B8] transition-transform duration-200 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-1 ml-4 space-y-1 border-l border-[#303040] pl-4">
                        @foreach ($allProducts as $product)
                            <a
                                href="{{ route('products.show', $product['slug']) }}"
                                class="block rounded-lg px-2.5 py-2 text-sm font-medium text-[#A5A5B8] hover:bg-[#222231] hover:text-[#F8F8FC]"
                            >
                                {{ $product['name'] }}
                            </a>
                        @endforeach
                        <a
                            href="{{ route('products.index') }}"
                            class="block rounded-lg px-2.5 py-2 text-xs font-semibold text-[#FF6D5A]"
                        >
                            View All Products
                        </a>
                    </div>
                </details>

                <a
                    href="{{ route('about.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[#F8F8FC] hover:bg-[#222231]"
                >
                    About
                </a>

                <a
                    href="{{ route('contact.index') }}"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[#F8F8FC] hover:bg-[#222231]"
                >
                    Contact
                </a>
            </nav>

            <div class="border-t border-[#303040] pt-4">
                <a
                    href="{{ route('demo.show') }}"
                    class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold flowiq-btn-primary"
                >
                    <span>Book a Demo</span>
                </a>
            </div>
        </div>
    </div>
</header>
