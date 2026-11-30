@props(['allProducts' => []])

<header class="marketing-header">
    <div data-navbar class="marketing-nav">
        <x-layout.brand :name="$website['business_name']" />

        <nav class="hidden items-center md:flex" aria-label="Primary navigation">
            <a class="marketing-nav-link" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <div data-dropdown-container class="relative">
                <button type="button" class="marketing-nav-link" data-dropdown-trigger="nav-products-dropdown"
                    aria-expanded="false" aria-controls="nav-products-dropdown">
                    Products <i data-lucide="chevron-down" data-dropdown-chevron></i>
                </button>
                <div id="nav-products-dropdown" class="marketing-dropdown hidden">
                    @foreach ($allProducts as $product)
                        <a href="{{ route('products.show', $product['slug']) }}">
                            <i data-lucide="{{ $product['icon'] }}"></i> {{ $product['name'] }}
                        </a>
                    @endforeach
                    <a class="marketing-overview" href="{{ route('products.index') }}">View all products</a>
                </div>
            </div>
            <a class="marketing-nav-link" href="{{ route('home') }}#solutions">Solutions</a>
            <a class="marketing-nav-link" href="{{ route('about.index') }}">About</a>
            <a class="marketing-nav-link" href="{{ route('contact.index') }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" class="marketing-icon-button" data-theme-toggle aria-label="Dark mode" aria-pressed="false">
                <i data-lucide="moon" class="theme-moon"></i>
                <i data-lucide="sun" class="theme-sun"></i>
            </button>
            <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--small hidden sm:inline-flex">{{ $website['cta_text'] }}</a>
            <button type="button" class="marketing-icon-button md:hidden" data-mobile-menu-toggle aria-expanded="false"
                aria-controls="mobile-navigation-drawer" aria-label="Toggle navigation">
                <span data-menu-icon="open"><i data-lucide="menu"></i></span>
                <span data-menu-icon="close" class="hidden"><i data-lucide="x"></i></span>
            </button>
        </div>

        <div id="mobile-navigation-drawer" class="marketing-drawer hidden md:hidden" data-mobile-drawer aria-hidden="true">
            <nav aria-label="Mobile navigation">
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <details>
                    <summary>Products</summary>
                    @foreach ($allProducts as $product)
                        <a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}">View all products</a>
                </details>
                <a href="{{ route('home') }}#solutions">Solutions</a>
                <a href="{{ route('about.index') }}">About</a>
                <a href="{{ route('contact.index') }}">Contact</a>
                <a href="{{ route('demo.show') }}">{{ $website['cta_text'] }}</a>
            </nav>
        </div>
    </div>
</header>
