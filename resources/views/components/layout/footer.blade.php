@props([
    'navigation' => [],
    'allProducts' => [],
    'footer' => [],
])

<footer
    aria-labelledby="footer-heading"
    class="border-t border-[#303040] bg-[#0C0C15] py-16"
>
    <h2 id="footer-heading" class="sr-only">FlowIQ Footer</h2>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            {{-- Brand & Tagline --}}
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#303040] bg-[#181825]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="#FF6D5A" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#F8F8FC" stroke-opacity="0.78" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="2.4" fill="#FF6D5A"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg font-bold tracking-tight text-[#F8F8FC]">
                        Flow<span class="text-[#FF6D5A]">IQ</span>
                    </span>
                </a>

                <p class="mt-2 font-display text-xs font-semibold uppercase tracking-widest text-[#FF6D5A]">
                    Intelligence in Motion
                </p>

                <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#A5A5B8]">
                    Intelligent automation solutions in development to simplify customer communication and everyday business operations.
                </p>
            </div>

            {{-- Five Public Products --}}
            <div class="md:col-span-3">
                <h3 class="font-display text-xs font-semibold uppercase tracking-wider text-[#F8F8FC]">
                    Products
                </h3>
                <ul class="mt-3.5 space-y-2.5 text-sm text-[#A5A5B8]">
                    @foreach ($allProducts as $product)
                        <li>
                            <a href="{{ route('products.show', $product['slug']) }}" class="transition-colors hover:text-[#F8F8FC]">
                                {{ $product['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Company --}}
            <div class="md:col-span-2">
                <h3 class="font-display text-xs font-semibold uppercase tracking-wider text-[#F8F8FC]">
                    Company
                </h3>
                <ul class="mt-3.5 space-y-2.5 text-sm text-[#A5A5B8]">
                    <li><a href="{{ route('about.index') }}" class="transition-colors hover:text-[#F8F8FC]">About</a></li>
                    <li><a href="{{ route('contact.index') }}" class="transition-colors hover:text-[#F8F8FC]">Contact</a></li>
                    <li><a href="{{ route('demo.show') }}" class="font-medium text-[#FF6D5A] transition-colors hover:text-[#FF897A]">Book a Demo</a></li>
                </ul>
            </div>

            {{-- Draft Legal Links --}}
            <div class="md:col-span-2">
                <h3 class="font-display text-xs font-semibold uppercase tracking-wider text-[#F8F8FC]">
                    Legal
                </h3>
                <ul class="mt-3.5 space-y-2.5 text-sm text-[#A5A5B8]">
                    @foreach (($footer['legal_links'] ?? []) as $legal)
                        <li>
                            <a href="{{ $legal['href'] }}" class="transition-colors hover:text-[#F8F8FC]">
                                {{ $legal['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-3 border-t border-[#303040] pt-6 text-xs text-[#A5A5B8] sm:flex-row sm:items-center">
            <p>
                &copy; {{ date('Y') }} FlowIQ. All rights reserved. <a href="/fonts/OFL-LICENSES.txt" class="underline-offset-2 hover:text-[#F8F8FC] hover:underline">Font Licenses</a>.
            </p>
            <p>
                Product previews represent conceptual interfaces currently in development.
            </p>
        </div>
    </div>
</footer>
