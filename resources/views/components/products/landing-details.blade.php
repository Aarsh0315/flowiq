@props(['product', 'integrationHeading', 'integrationNote'])

<x-products.landing-section heading-id="product-integrations" label="Potential integrations" :heading="$integrationHeading" surface>
    <div class="product-integrations">
        @foreach ($product['integrations'] as $integration)
            <article>
                @if ($integration['asset'])
                    <img src="{{ asset('images/ecosystem/' . $integration['asset'] . '.svg') }}" alt="" width="21" height="21">
                @else
                    <i data-lucide="{{ $integration['icon'] }}"></i>
                @endif
                <div><h3>{{ $integration['name'] }}</h3><p>{{ $integration['role'] }}</p></div>
            </article>
        @endforeach
    </div>
    <p class="product-integration-note">{{ $integrationNote }}</p>
</x-products.landing-section>

<x-products.landing-section heading-id="product-use-cases" label="Business use cases" heading="Where it could help." editorial>
    <dl>
        @foreach ($product['use_cases'] as [$audience, $description])
            <div><dt>{{ $audience }}</dt><dd>{{ $description }}</dd></div>
        @endforeach
    </dl>
</x-products.landing-section>

<x-products.landing-section heading-id="product-faq" label="FAQ" heading="Common questions." surface editorial>
    <div>
        @foreach ($product['faqs'] as $faq)
            <details class="marketing-faq">
                <summary>{{ $faq['question'] }} <i data-lucide="chevron-down"></i></summary>
                <p>{{ $faq['answer'] }}</p>
            </details>
        @endforeach
    </div>
</x-products.landing-section>
