@props(['heading', 'headingId', 'label' => null, 'intro' => null, 'surface' => false, 'editorial' => false])

<section aria-labelledby="{{ $headingId }}" {{ $attributes->class(['product-section', 'product-section--surface' => $surface]) }}>
    <div @class(['marketing-wrap', 'product-editorial' => $editorial])>
        <div class="product-section-heading">
            <div>
                @if ($label)<p class="marketing-kicker">{{ $label }}</p>@endif
                <h2 id="{{ $headingId }}">{{ $heading }}</h2>
            </div>
            @if ($intro)<p class="marketing-lede">{{ $intro }}</p>@endif
        </div>
        {{ $slot }}
    </div>
</section>
