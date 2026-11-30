@props(['product'])

<section class="product-hero marketing-dots" aria-labelledby="product-heading">
    <div class="marketing-wrap">
        <x-layout.breadcrumb :current="$product['name']" parent="Products" :parent-url="route('products.index')" />

        <div class="product-hero-grid">
            <div class="product-hero-copy">
                <p class="marketing-kicker">
                    <span class="marketing-status-dot" aria-hidden="true"></span>
                    <span>{{ $product['name'] }}</span>
                    <span class="product-status">· {{ $product['status'] }}</span>
                </p>
                <h1 id="product-heading">{{ $product['hero']['headline'] }}</h1>
                <p class="marketing-lede">{{ $product['hero']['description'] }}</p>
                <div class="product-actions">
                    <a href="{{ route('demo.show', ['product' => $product['slug']]) }}" class="marketing-button marketing-button--pink">{{ $website['cta_text'] }}</a>
                    <a href="#interactive-demo" class="marketing-button marketing-button--outline">Explore Interactive Preview</a>
                </div>
            </div>

            <figure {{ $visual->attributes->class(['product-hero-visual', 'marketing-charcoal', 'marketing-dots']) }}>
                <div class="product-hero-visual-body">{{ $visual }}</div>
                <figcaption>{{ $caption }}</figcaption>
            </figure>
        </div>
    </div>
</section>
