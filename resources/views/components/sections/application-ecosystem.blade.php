@props(['applications'])

<section class="marketing-ecosystem marketing-section marketing-dots" aria-labelledby="ecosystem-heading" data-viewport-motion>
    <div class="marketing-wrap ecosystem-layout">
        <div class="ecosystem-copy">
            <p class="marketing-kicker">Potential integrations</p>
            <h2 id="ecosystem-heading">Everything works<br>better together.</h2>
            <p class="marketing-lede">Explore how intelligent automation could connect the applications your business uses every day.</p>
            <p class="ecosystem-instructions">Select an app to see how it could fit.</p>
        </div>
        <svg class="ecosystem-paths" viewBox="0 0 1060 470" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M20 200c200 0 165 35 510 35S840 200 1040 200M70 345c185 0 240-85 460-110S850 100 980 100M95 80c230 0 190 155 435 155s265 110 430 110M240 15c65 150 135 220 290 220s255 130 260 220M240 455c65-150 135-220 290-220s255-130 260-220"/>
        </svg>
        <div class="ecosystem-apps">
            @foreach ($applications as [$slug, $name, $use, $color])
                <button type="button" class="ecosystem-app" style="--app-color: {{ $color }}; --app-index: {{ $loop->index }}"
                    aria-label="{{ $name }}" aria-describedby="ecosystem-use-{{ $slug }}" aria-pressed="false" data-ecosystem-app>
                    <span class="ecosystem-icon">
                        <img src="{{ asset('images/ecosystem/' . $slug . '.svg') }}" alt="" width="28" height="28" loading="lazy" decoding="async">
                    </span>
                    <span class="ecosystem-tooltip" id="ecosystem-use-{{ $slug }}"><strong>{{ $name }}</strong> {{ $use }}</span>
                </button>
            @endforeach
        </div>
        <p class="ecosystem-disclosure">App marks identify potential integrations. FlowIQ is independent of the listed providers.</p>
    </div>
</section>
