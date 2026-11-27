@props([
    'benefits' => [],
])

<section
    id="benefits"
    aria-labelledby="business-benefits-heading"
    class="border-t border-[#303040] bg-[#181825]/60 py-24 sm:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl" data-gsap-reveal>
            <h2
                id="business-benefits-heading"
                class="mt-3 font-display text-3xl font-bold tracking-tight text-[#F8F8FC] sm:text-4xl"
            >
                Designed around practical everyday outcomes.
            </h2>
        </div>

        {{-- Architectural 4-Column Hairline Grid --}}
        <div
            data-gsap-reveal
            class="mt-12 grid grid-cols-1 divide-y divide-[#303040] overflow-hidden rounded-3xl border border-[#303040] bg-[#181825] sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x"
        >
            @foreach ($benefits as $benefit)
                <article class="flex flex-col justify-between p-7 sm:p-8">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#303040] bg-[#222231] text-[#FF6D5A]">
                                <i data-lucide="{{ $benefit['icon'] ?? 'zap' }}" class="h-4 w-4"></i>
                            </span>
                        </div>

                        <h3 class="mt-6 font-display text-lg font-bold leading-snug text-[#F8F8FC]">
                            {{ $benefit['title'] }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-[#A5A5B8]">
                            {{ $benefit['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
