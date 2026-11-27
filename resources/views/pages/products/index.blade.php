@extends('layouts.app')

@section('content')
    {{-- Product Catalogue Hero Banner --}}
    <section
        aria-labelledby="catalogue-heading"
        style="background: var(--hero-surface);"
        class="border-b border-[var(--border-subtle)] py-16 sm:py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-gsap-reveal>
                <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill">
                    <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                    <span>FlowIQ Product Portfolio · 10 Proposed Products</span>
                </div>

                <h1
                    id="catalogue-heading"
                    class="mt-5 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl"
                >
                    Intelligent automation and AI products built for modern business operations.
                </h1>

                <p class="mt-4 text-lg leading-relaxed text-[var(--text-secondary)]">
                    Explore our complete roadmap of 10 intelligent automation products. Each product below is currently in development or concept preview—designed to be tailored around your business systems.
                </p>
            </div>

            {{-- Simple Category Filtering Controls --}}
            <div
                data-gsap-reveal
                class="mt-9 flex flex-wrap items-center justify-between gap-4"
            >
                <div
                    class="inline-flex flex-wrap items-center gap-2 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-1.5"
                    role="tablist"
                    aria-label="Filter product portfolio by category"
                >
                    @foreach ($categories as $index => $cat)
                        @php $isFirst = $index === 0; @endphp
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                            data-product-category-filter="{{ $cat['key'] }}"
                            class="rounded-xl px-4 py-2 text-xs font-semibold transition-colors {{ $isFirst ? 'bg-[var(--accent-primary)] text-white' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
                        >
                            <span>{{ $cat['label'] }}</span>
                            <span class="ml-1 opacity-80">({{ $cat['count'] }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs text-[var(--text-secondary)]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-[#2563EB]"></span>
                        <span>In Development</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-[#4F46E5]"></span>
                        <span>Concept Preview</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-[#64748B]"></span>
                        <span>Coming Soon</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Complete 10-Product Catalogue Grid --}}
    <section aria-label="All FlowIQ Products" class="py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach ($products as $product)
                    <article
                        id="product-{{ $product['slug'] }}"
                        data-product-card="{{ $product['category_key'] }}"
                        data-gsap-reveal
                        class="group flex flex-col justify-between overflow-hidden rounded-3xl scroll-mt-24 flowiq-card"
                    >
                        <div>
                            {{-- Product Illustration Frame --}}
                            <div class="relative overflow-hidden border-b border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-4">
                                @if (! empty($product['has_dedicated_page']))
                                    <a href="{{ route('products.show', $product['slug']) }}" class="block focus:outline-none">
                                        <img
                                            src="{{ $product['image'] }}"
                                            alt="{{ $product['image_alt'] }}"
                                            width="640"
                                            height="400"
                                            loading="lazy"
                                            class="h-auto w-full rounded-2xl object-cover transition-transform duration-300 group-hover:scale-[1.015]"
                                        >
                                    </a>
                                @else
                                    <img
                                        src="{{ $product['image'] }}"
                                        alt="{{ $product['image_alt'] }}"
                                        width="640"
                                        height="400"
                                        loading="lazy"
                                        class="h-auto w-full rounded-2xl object-cover transition-transform duration-300 group-hover:scale-[1.015]"
                                    >
                                @endif
                            </div>

                            {{-- Product Content --}}
                            <div class="p-6 sm:p-8">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-[var(--accent-primary)]">
                                        <i data-lucide="{{ $product['icon'] }}" class="h-4 w-4"></i>
                                        <span>{{ $product['category'] }}</span>
                                    </span>

                                    <span class="rounded-full bg-[var(--bg-badge)] px-3 py-1 text-xs font-semibold text-[var(--accent-primary)]">
                                        {{ $product['status'] }}
                                    </span>
                                </div>

                                <h2 class="mt-3 font-display text-2xl font-bold text-[var(--text-primary)]">
                                    @if (! empty($product['has_dedicated_page']))
                                        <a href="{{ route('products.show', $product['slug']) }}" class="transition-colors hover:text-[var(--accent-primary)]">
                                            {{ $product['name'] }}
                                        </a>
                                    @else
                                        {{ $product['name'] }}
                                    @endif
                                </h2>

                                <p class="mt-1 font-display text-base font-semibold text-[var(--text-primary)]/85">
                                    {{ $product['headline'] }}
                                </p>

                                <p class="mt-3 text-sm leading-relaxed text-[var(--text-secondary)]">
                                    {{ $product['short_description'] }}
                                </p>

                                {{-- Main Business Benefit --}}
                                <div class="mt-5 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-4">
                                    <p class="text-xs font-semibold text-[var(--accent-primary)]">
                                        Main Business Benefit
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-[var(--text-primary)]">
                                        {{ $product['main_benefit'] }}
                                    </p>
                                </div>

                                {{-- Honest Preview State Disclosure (Planned Capabilities & Target Integrations) --}}
                                <details class="group/preview mt-5 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]/60">
                                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-xs font-semibold text-[var(--accent-primary)] hover:underline">
                                        <span>Explore Product Concept Preview &amp; Planned Capabilities</span>
                                        <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open/preview:rotate-180"></i>
                                    </summary>

                                    <div class="space-y-3 border-t border-[var(--border-subtle)] p-4 text-xs">
                                        <p class="font-semibold text-[var(--text-primary)]">
                                            Planned Product Capabilities:
                                        </p>
                                        <ul class="space-y-1.5 text-[var(--text-secondary)]">
                                            @foreach ($product['preview_highlights'] as $highlight)
                                                <li class="flex items-start gap-2">
                                                    <i data-lucide="check-circle-2" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[var(--accent-primary)]"></i>
                                                    <span>{{ $highlight }}</span>
                                                </li>
                                            @endforeach
                                        </ul>

                                        <div class="pt-2">
                                            <p class="font-semibold text-[var(--text-primary)]">
                                                Target Integration Ecosystem:
                                            </p>
                                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                @foreach ($product['target_integrations'] as $targetTech)
                                                    <span class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-2.5 py-1 text-[11px] font-medium text-[var(--text-secondary)]">
                                                        {{ $targetTech }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </details>
                            </div>
                        </div>

                        {{-- Card Footer: Dedicated Showcase for Enabled Products vs Honest Preview State --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)]/40 px-6 py-4 sm:px-8">
                            @if (! empty($product['has_dedicated_page']))
                                <a
                                    href="{{ route('products.show', $product['slug']) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--accent-primary)] hover:underline sm:text-sm"
                                >
                                    <span>Explore Product Showcase</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                                <a
                                    href="{{ route('demo.show', ['product' => $product['slug']]) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold flowiq-btn-primary"
                                >
                                    <span>Book a Demo</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            @else
                                <span class="text-xs text-[var(--text-secondary)]">
                                    Dedicated showcase page planned for Milestone D
                                </span>
                                <a
                                    href="#consultation"
                                    data-select-product="{{ $product['name'] }} (Product Preview)"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--accent-primary)] hover:underline"
                                >
                                    <span>Enquire About This Product</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Consultation & Product Enquiry Section --}}
    <x-sections.consultation-form
        :consultation="$consultation"
    />
@endsection
