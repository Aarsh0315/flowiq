@props(['products', 'workflows'])

<section class="marketing-hero marketing-dots" aria-labelledby="hero-primary-heading">
    <div class="marketing-wrap">
        <div class="marketing-hero-copy">
            <p class="marketing-kicker"><span class="marketing-status-dot"></span> {{ $website['brand_tagline'] }}</p>
            @php([$headline, $emphasis] = array_pad(explode("\n", $website['homepage_headline'], 2), 2, null))
            <h1 id="hero-primary-heading" class="break-words">{{ trim($headline) }}@if ($emphasis)<br><em>{{ trim($emphasis) }}</em>@endif</h1>
            <p class="marketing-lede">{{ $website['homepage_description'] }}</p>
            <div class="marketing-actions">
                <a href="#products" class="marketing-button marketing-button--pink">Explore Products</a>
                <a href="{{ route('demo.show') }}" class="marketing-button marketing-button--outline">{{ $website['cta_text'] }}</a>
            </div>
        </div>

        @if ($products)
            <div class="workflow-canvas" data-tab-group data-workflow data-playback="idle">
                <div class="workflow-toolbar">
                    <div role="tablist" aria-label="Workflow scenarios" class="marketing-tabs workflow-tabs">
                        @foreach ($products as $product)
                            @php($workflow = $workflows[$product['slug']])
                            <button type="button" role="tab" id="workflow-tab-{{ $product['slug'] }}"
                                aria-controls="workflow-{{ $product['slug'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                tabindex="{{ $loop->first ? '0' : '-1' }}">
                                <i data-lucide="{{ $product['icon'] }}"></i> {{ $workflow['label'] }}
                            </button>
                        @endforeach
                    </div>
                    <span class="marketing-kicker workflow-simulation"><span class="marketing-status-dot"></span> Simulation</span>
                </div>

                <div class="workflow-stage">
                    <div>
                        @foreach ($products as $product)
                            @php($workflow = $workflows[$product['slug']])
                            <div id="workflow-{{ $product['slug'] }}" role="tabpanel" aria-labelledby="workflow-tab-{{ $product['slug'] }}"
                                class="workflow-panel" @if (! $loop->first) hidden @endif>
                                <div class="workflow-board">
                                    <blockquote>{{ $workflow['sample'] }}</blockquote>
                                    <ol class="workflow-nodes">
                                        @foreach ($workflow['steps'] as $step)
                                            <li data-workflow-step>
                                                <button type="button" class="workflow-node" data-workflow-node
                                                    aria-label="{{ $step }}" aria-expanded="false"
                                                    aria-controls="context-{{ $product['slug'] }}-{{ $loop->index }}">
                                                    <span class="workflow-node-icon">
                                                        @if ($loop->first && isset($workflow['app_icon']))
                                                            <img src="{{ asset('images/ecosystem/' . $workflow['app_icon'] . '.svg') }}" width="28" height="28" alt="">
                                                        @else
                                                            <i data-lucide="{{ [$product['icon'], 'sparkles', 'layers', 'check-circle-2'][$loop->index] }}"></i>
                                                        @endif
                                                    </span>
                                                    <span class="workflow-node-label">{{ $step }}</span>
                                                </button>
                                                @unless ($loop->last)
                                                    <svg class="workflow-wire" viewBox="0 0 100 64" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                                        <path d="M0 8C50 8 50 56 100 56"/>
                                                        <path class="workflow-signal" pathLength="100" d="M0 8C50 8 50 56 100 56"/>
                                                    </svg>
                                                @endunless
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                                <div class="workflow-outcome" aria-live="polite">
                                    <p data-workflow-summary><strong>Sample outcome</strong> {{ $workflow['result'] }}</p>
                                    @foreach ($workflow['details'] as $detail)
                                        <p id="context-{{ $product['slug'] }}-{{ $loop->index }}" data-workflow-context hidden>
                                            <strong>{{ $workflow['steps'][$loop->index] }}</strong> {{ $detail }}
                                        </p>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if (count($products) > 1)
                        <button type="button" class="workflow-next" data-workflow-next aria-label="Show next workflow" title="Show next workflow" hidden>
                            <span aria-hidden="true">+</span>
                        </button>
                    @endif
                </div>
                <span class="sr-only" role="status" data-workflow-announcement></span>
            </div>
        @endif
    </div>
</section>
