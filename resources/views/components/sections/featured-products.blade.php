@props(['featuredProducts' => []])

<section id="products" aria-labelledby="featured-products-heading" class="scroll-mt-20 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-6" data-gsap-reveal>
            <div class="max-w-2xl">
                <h2 id="featured-products-heading" class="font-display text-3xl font-bold tracking-tight sm:text-5xl">
                    Five focused products for modern customer conversations.
                </h2>
                <p class="mt-4 max-w-xl leading-relaxed text-[#A5A5B8]">
                    Explore the automation products we’re developing for the channels where customers already reach you.
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="rounded-xl px-5 py-3 text-sm font-semibold flowiq-btn-secondary">
                View Products Overview
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-x-6 gap-y-12 md:grid-cols-6">
            @foreach ($featuredProducts as $product)
                <article
                    data-gsap-reveal
                    class="group min-w-0 {{ $loop->index < 2 ? 'md:col-span-3' : 'md:col-span-2' }}"
                >
                    <div class="overflow-hidden rounded-2xl bg-[#181825]">
                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['image_alt'] }}"
                            width="680"
                            height="440"
                            loading="lazy"
                            class="aspect-[17/11] w-full object-contain transition-transform duration-500 motion-safe:group-hover:scale-[1.025]"
                        >
                    </div>
                    <div class="pt-5">
                        <h3 class="font-display text-2xl font-bold tracking-tight">{{ $product['name'] }}</h3>
                        <p class="mt-2 max-w-md leading-relaxed text-[#A5A5B8]">{{ $product['short_description'] }}</p>
                        <a
                            href="{{ route('products.show', $product['slug']) }}"
                            aria-label="Explore {{ $product['name'] }}"
                            class="mt-4 inline-flex py-1 text-sm font-semibold text-[#FF6D5A] hover:text-[#FF897A]"
                        >Explore Product</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
