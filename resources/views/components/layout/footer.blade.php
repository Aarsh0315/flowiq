@props(['allProducts' => [], 'footer' => []])

<footer class="marketing-footer marketing-charcoal" aria-label="{{ $website['business_name'] }} footer">
    <div class="marketing-wrap">
        <div class="marketing-footer-links">
            <div>
                <x-layout.brand :name="$website['business_name']" />
                <p class="break-words">{{ $website['footer_description'] }}</p>
                @php($socials = array_filter(array_intersect_key($website, config('website.social'))))
                @if ($socials)
                    <ul class="mt-2 flex flex-wrap gap-x-3 gap-y-1" aria-label="Social media">
                        @foreach ($socials as $key => $href)
                            <li><a href="{{ $href }}" rel="noopener noreferrer">{{ config('website.social.'.$key.'.0') }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div>
                <h2>Products</h2>
                <ul>
                    @foreach ($allProducts as $product)
                        <li><a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Company</h2>
                <ul>
                    <li><a href="{{ route('home') }}#solutions">Solutions</a></li>
                    <li><a href="{{ route('about.index') }}">About</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                    <li><a href="{{ route('demo.show') }}">{{ $website['cta_text'] }}</a></li>
                </ul>
            </div>
            <div>
                <h2>Legal</h2>
                <ul>
                    @foreach (($footer['legal_links'] ?? app(\App\Services\Content\LandingPageContentService::class)->getFooterData()['legal_links']) as $legal)
                        <li><a href="{{ $legal['href'] }}">{{ $legal['label'] }}</a></li>
                    @endforeach
                    <li><a href="/fonts/OFL-LICENSES.txt">Font licenses</a></li>
                </ul>
            </div>
        </div>

        <div class="marketing-footer-art" data-viewport-motion aria-hidden="true">
            <svg viewBox="0 0 1120 240" fill="none" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <pattern id="footer-dots" width="12" height="12" patternUnits="userSpaceOnUse">
                        <circle cx="3" cy="3" r="1.6" fill="#515151"/>
                    </pattern>
                    <pattern id="footer-type" width="8" height="8" patternUnits="userSpaceOnUse">
                        <rect x="1" y="1" width="5" height="5" rx="1" fill="#ffb5c5"/>
                    </pattern>
                </defs>
                <rect width="1120" height="240" fill="url(#footer-dots)"/>
                <path class="footer-circuit" d="M0 60h180l60 60h640l60-60h180M0 190h240l42-42h556l42 42h240M93 0v34l77 77m857 129v-34l-77-77"/>
                <text x="560" y="190" text-anchor="middle" fill="#161616" stroke="#161616" stroke-width="16" font-size="194" font-weight="700" letter-spacing="-15">FlowIQ</text>
                <text x="560" y="190" text-anchor="middle" fill="url(#footer-type)" font-size="194" font-weight="700" letter-spacing="-15">FlowIQ</text>
            </svg>
        </div>
        <div class="marketing-footer-note">
            <span>&copy; {{ date('Y') }} {{ $website['business_name'] }}</span>
            <span>Product previews use fictional data.</span>
        </div>
    </div>
</footer>
