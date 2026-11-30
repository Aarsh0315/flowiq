@props(['product', 'heading'])

<section class="product-final" aria-labelledby="product-final-heading">
    <div class="marketing-wrap">
        <h2 id="product-final-heading">{{ $heading }}</h2>
        <p class="marketing-lede">{{ $slot }}</p>
        <a href="{{ route('demo.show', ['product' => $product['slug']]) }}" class="marketing-button marketing-button--pink">{{ $website['cta_text'] }}</a>
    </div>
</section>
