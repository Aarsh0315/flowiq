<section
    aria-labelledby="hero-primary-heading"
    style="background: var(--hero-surface);"
    class="relative isolate overflow-hidden py-16 sm:py-20 lg:py-24"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Product-Focused Brand Statement & Headline --}}
            <div class="min-w-0 lg:col-span-6">
                {{-- Brand Statement Pill --}}
                <div
                    data-gsap-hero="badge"
                    class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill"
                >
                    <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                    <span>Intelligence in Motion.</span>
                </div>

                {{-- Main Headline --}}
                <h1
                    id="hero-primary-heading"
                    data-gsap-hero="headline"
                    class="mt-6 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:text-[3.6rem] lg:leading-[1.08]"
                >
                    <span>Less manual work. </span>
                    <span class="flowiq-accent-text">More possibilities.</span>
                </h1>

                {{-- Supporting Description --}}
                <p
                    data-gsap-hero="description"
                    class="mt-6 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)] sm:text-xl"
                >
                    Discover intelligent automation, AI-powered products and custom technology designed to transform the way businesses operate.
                </p>

                {{-- Primary & Secondary CTAs --}}
                <div
                    data-gsap-hero="ctas"
                    class="mt-9 flex flex-col gap-3.5 sm:flex-row sm:items-center"
                >
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold flowiq-btn-primary"
                    >
                        <span>Explore Products</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>

                    <a
                        href="#consultation"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold flowiq-btn-secondary"
                    >
                        <span>Let's Talk</span>
                    </a>
                </div>

                {{-- Concise Product & Engineering Highlights --}}
                <div
                    data-gsap-hero="trust-pillars"
                    class="mt-10 grid grid-cols-3 gap-4 border-t border-[var(--border-subtle)] pt-7"
                >
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">10 Product Concepts</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">AI, voice, chat &amp; workflow tools</p>
                    </div>
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">Vendor-Independent</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Built for your existing stack</p>
                    </div>
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">Custom Engineering</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Tailored to how you operate</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Interactive Sculptural Three.js Experience --}}
            <div class="min-w-0 lg:col-span-6">
                <div
                    data-gsap-hero="stage"
                    data-hero-stage
                    class="relative h-[360px] w-full overflow-hidden rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]/65 sm:h-[440px] lg:h-[480px]"
                >
                    <canvas
                        data-hero-canvas
                        class="block h-full w-full transition-opacity duration-500"
                        aria-label="Interactive 3D sculptural visualization of flowing ribbons, orbital rings, and connected intelligence nodes"
                    ></canvas>

                    <x-ui.hero-webgl-fallback />

                    <span data-webgl-status-label class="sr-only">Interactive 3D Visual</span>
                </div>
            </div>
        </div>
    </div>
</section>
