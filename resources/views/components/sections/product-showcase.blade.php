@props(['products', 'workflows'])

<section id="products" class="marketing-section" aria-labelledby="showcase-heading">
    <div class="marketing-wrap">
        <div class="marketing-section-heading marketing-split-heading">
            <div>
                <p class="marketing-kicker">The product suite</p>
                <h2 id="showcase-heading">Every channel.<br>One clearer next step.</h2>
            </div>
            <p class="marketing-lede">Explore products for the places your customers already reach you.</p>
        </div>

        @if ($products)
        <div class="marketing-showcase marketing-charcoal" data-tab-group>
            <div role="tablist" aria-label="FlowIQ products" class="marketing-tabs showcase-tabs">
                @foreach ($products as $product)
                    <button type="button" role="tab" id="showcase-tab-{{ $product['slug'] }}"
                        aria-controls="showcase-{{ $product['slug'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        tabindex="{{ $loop->first ? '0' : '-1' }}">
                        <i data-lucide="{{ $product['icon'] }}"></i> {{ $product['name'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($products as $product)
                <div id="showcase-{{ $product['slug'] }}" role="tabpanel" aria-labelledby="showcase-tab-{{ $product['slug'] }}" class="showcase-panel" @if (! $loop->first) hidden @endif>
                    <div class="showcase-copy">
                        <p class="marketing-kicker">{{ $product['status'] }}</p>
                        <h3>{{ $product['headline'] }}</h3>
                        <p>{{ $product['short_description'] }}</p>
                        <a class="marketing-button marketing-button--pink" href="{{ route('products.show', $product['slug']) }}">Explore Product</a>
                    </div>
                    <figure class="showcase-visual marketing-dots">
                        <x-products.portfolio-preview :product="$product" />
                        <figcaption><i data-lucide="check-circle-2"></i> {{ $workflows[$product['slug']]['result'] ?? $product['main_benefit'] }}</figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
        @else
            <a class="marketing-button marketing-button--pink" href="{{ route('products.index') }}">Browse Products</a>
        @endif
    </div>
</section>
