@props([
    'featuredProducts' => [],
])

<section
    id="products"
    aria-labelledby="featured-products-heading"
    class="py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Featured Products
                </p>
                <h2
                    id="featured-products-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Intelligent products designed to eliminate repetitive work.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                    Explore the core automation and AI products we are building to help businesses capture leads, assist customers, extract documents, and keep operations moving.
                </p>
            </div>

            <div>
                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold flowiq-btn-secondary"
                >
                    <span>View All Products (10)</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-[var(--accent-primary)]"></i>
                </a>
            </div>
        </div>

        {{-- 6 Featured Product Cards with Original Visual Mockups --}}
        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredProducts as $product)
                <article
                    data-gsap-reveal
                    class="group flex flex-col justify-between overflow-hidden rounded-3xl flowiq-card"
                >
                    <div>
                        {{-- Product Visual Illustration Frame --}}
                        <div class="relative overflow-hidden border-b border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-3">
                            <img
                                src="{{ $product['image'] }}"
                                alt="{{ $product['image_alt'] }}"
                                width="640"
                                height="400"
                                loading="lazy"
                                class="h-auto w-full rounded-2xl object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                            >
                        </div>

                        {{-- Product Copy & Benefit --}}
                        <div class="p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $product['icon'] }}" class="h-4 w-4"></i>
                                    <span>{{ $product['category'] }}</span>
                                </span>

                                <span class="rounded-full bg-[var(--bg-badge)] px-2.5 py-0.5 text-xs font-semibold text-[var(--accent-primary)]">
                                    {{ $product['status'] }}
                                </span>
                            </div>

                            <h3 class="mt-3 font-display text-xl font-bold text-[var(--text-primary)]">
                                {{ $product['name'] }}
                            </h3>

                            <p class="mt-1 font-display text-sm font-semibold text-[var(--text-primary)]/85">
                                {{ $product['headline'] }}
                            </p>

                            <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                                {{ $product['short_description'] }}
                            </p>

                            <div class="mt-4 rounded-xl bg-[var(--bg-secondary)] p-3.5">
                                <p class="text-xs font-semibold text-[var(--text-primary)]">
                                    Main Business Benefit:
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                                    {{ $product['main_benefit'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer CTA --}}
                    @php
                        $hasDedicatedPage = ! empty($product['has_dedicated_page']);
                        $exploreHref = $hasDedicatedPage
                            ? route('products.show', $product['slug'])
                            : route('products.index') . '#product-' . $product['slug'];
                    @endphp
                    <div class="flex items-center justify-between gap-3 border-t border-[var(--border-subtle)] px-6 py-4 sm:px-7">
                        <a
                            href="{{ $exploreHref }}"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--accent-primary)] group-hover:underline"
                        >
                            <span>Explore Product</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"></i>
                        </a>

                        @if ($hasDedicatedPage)
                            <a
                                href="{{ route('demo.show', ['product' => $product['slug']]) }}"
                                class="rounded-lg bg-[var(--bg-badge)] px-3 py-1.5 text-xs font-semibold text-[var(--accent-primary)] transition-colors hover:bg-[var(--accent-primary)] hover:text-white"
                            >
                                Book a Demo
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Bottom Catalogue Banner --}}
        <div
            data-gsap-reveal
            class="mt-12 flex flex-col items-start justify-between gap-4 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-6 sm:flex-row sm:items-center"
        >
            <div>
                <p class="font-display text-base font-bold text-[var(--text-primary)]">
                    Looking for Appointment, E-commerce, Business Intelligence or Custom Workflows?
                </p>
                <p class="mt-1 text-sm text-[var(--text-secondary)]">
                    Browse all 10 product concepts in our full product portfolio.
                </p>
            </div>
            <a
                href="{{ route('products.index') }}"
                class="inline-flex shrink-0 items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold flowiq-btn-primary"
            >
                <span>View All Products</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</section>
