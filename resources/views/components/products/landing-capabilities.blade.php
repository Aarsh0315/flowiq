@props(['features', 'heading', 'intro' => null])

<x-products.landing-section heading-id="product-capabilities" label="Intended capabilities" :heading="$heading" :intro="$intro" surface>
    <div class="product-features">
        @foreach ($features as [$icon, $title, $description])
            <article>
                <i data-lucide="{{ $icon }}"></i>
                <h3>{{ $title }}</h3>
                <p>{{ $description }}</p>
            </article>
        @endforeach
    </div>
    @if ($slot->isNotEmpty())
        <div class="product-benefits">{{ $slot }}</div>
    @endif
</x-products.landing-section>
