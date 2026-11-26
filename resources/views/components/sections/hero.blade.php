<section
    aria-labelledby="hero-primary-heading"
    style="background: var(--hero-surface);"
    class="relative isolate overflow-hidden py-16 sm:py-20 lg:py-28"
>
    {{-- Preserved Anchor Targets for Backwards Compatibility --}}
    <span id="services-preview" class="sr-only" aria-hidden="true"></span>
    <span id="solutions-preview" class="sr-only" aria-hidden="true"></span>
    <span id="industries-preview" class="sr-only" aria-hidden="true"></span>
    <span id="about-preview" class="sr-only" aria-hidden="true"></span>
    <span id="resources-preview" class="sr-only" aria-hidden="true"></span>
    <span id="contact-preview" class="sr-only" aria-hidden="true"></span>
    <span id="consultation-preview" class="sr-only" aria-hidden="true"></span>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Clear, Confident Brand Messaging & CTAs --}}
            <div class="min-w-0 lg:col-span-6">
                <div
                    data-gsap-hero="badge"
                    class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-pill"
                >
                    <span class="h-2 w-2 rounded-full bg-[var(--accent-primary)]"></span>
                    <span>AI, Automation &amp; Custom Software Solutions</span>
                </div>

                <h1
                    id="hero-primary-heading"
                    data-gsap-hero="headline"
                    class="mt-6 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:text-6xl lg:leading-[1.08]"
                >
                    <span>Intelligence in </span>
                    <span class="flowiq-accent-text">Motion.</span>
                </h1>

                <p
                    data-gsap-hero="description"
                    class="mt-6 max-w-xl text-lg leading-relaxed text-[var(--text-secondary)] sm:text-xl"
                >
                    We build intelligent automation, AI solutions and custom technology that simplify operations and help businesses grow.
                </p>

                <div
                    data-gsap-hero="ctas"
                    class="mt-9 flex flex-col gap-3.5 sm:flex-row sm:items-center"
                >
                    <a
                        href="#services"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold flowiq-btn-primary"
                    >
                        <span>Explore Solutions</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>

                    <a
                        href="#consultation"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold flowiq-btn-secondary"
                    >
                        <span>Let's Talk</span>
                    </a>
                </div>

                {{-- Concise Business Value Highlights --}}
                <div
                    data-gsap-hero="trust-pillars"
                    class="mt-10 grid grid-cols-3 gap-4 border-t border-[var(--border-subtle)] pt-7"
                >
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">Vendor-Independent</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Right tools for your stack</p>
                    </div>
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">Tailored Systems</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Built around your workflow</p>
                    </div>
                    <div>
                        <p class="font-display text-sm font-semibold text-[var(--text-primary)]">Security-First</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Privacy &amp; reliability built in</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Clean Interactive Three.js Visual Stage --}}
            <div class="min-w-0 lg:col-span-6">
                <div
                    data-gsap-hero="stage"
                    data-hero-stage
                    class="relative h-[340px] w-full overflow-hidden rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]/60 sm:h-[420px] lg:h-[460px]"
                >
                    <canvas
                        data-hero-canvas
                        class="block h-full w-full transition-opacity duration-500"
                        aria-label="Interactive 3D visual of flowing ribbons and connected nodes representing Intelligence in Motion"
                    ></canvas>

                    <x-ui.hero-webgl-fallback />

                    <span data-webgl-status-label class="sr-only">Interactive 3D Visual</span>
                </div>
            </div>
        </div>
    </div>
</section>
