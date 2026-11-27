<section
    aria-labelledby="hero-primary-heading"
    style="background: var(--hero-surface);"
    class="relative isolate overflow-hidden border-b border-[#303040] py-12 sm:py-24 lg:py-28"
>
    {{-- Subtle architectural background grid accent --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.18]"
        style="background-image: linear-gradient(to right, #303040 1px, transparent 1px), linear-gradient(to bottom, #303040 1px, transparent 1px); background-size: 64px 64px; mask-image: radial-gradient(ellipse 75% 70% at 50% 42%, #000 35%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 42%, #000 35%, transparent 100%);"
    ></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Concise Editorial Value Proposition --}}
            <div class="min-w-0 lg:col-span-6">
                {{-- Eyebrow --}}
                <div
                    data-gsap-hero="badge"
                    class="inline-flex items-center gap-2.5 text-sm font-semibold uppercase tracking-[0.16em] text-[#A5A5B8]"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-[#FF6D5A]"></span>
                    <span>INTELLIGENCE IN MOTION</span>
                </div>

                {{-- Main Headline --}}
                <h1
                    id="hero-primary-heading"
                    data-gsap-hero="headline"
                    class="mt-6 font-display text-[clamp(2.625rem,6.1vw,5.25rem)] font-bold leading-[0.98] tracking-[-0.065em] text-[#F8F8FC]"
                >
                    Automate what <span class="block text-[#FF6D5A]">matters.</span>
                </h1>

                {{-- Supporting Headline --}}
                <p
                    data-gsap-hero="subheadline"
                    class="mt-5 font-display text-xl font-medium leading-snug text-[#F8F8FC]/90 sm:text-2xl"
                >
                    Smarter conversations. Simpler business. Connected possibilities.
                </p>

                {{-- Description --}}
                <p
                    data-gsap-hero="description"
                    class="mt-4 max-w-xl text-base leading-relaxed text-[#A5A5B8] sm:text-lg"
                >
                    Discover intelligent automation solutions designed to simplify customer communication and everyday business operations.
                </p>

                {{-- Primary & Secondary CTAs --}}
                <div
                    data-gsap-hero="ctas"
                    class="mt-9 flex flex-col gap-3.5 sm:flex-row sm:items-center"
                >
                    <a
                        href="#products"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-sm font-semibold sm:text-base flowiq-btn-primary"
                    >
                        <span>Explore Products</span>
                    </a>

                    <a
                        href="{{ route('demo.show') }}"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-sm font-semibold sm:text-base flowiq-btn-secondary"
                    >
                        <span>Book a Demo</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: Five-Channel Architectural 3D Stage --}}
            <div class="min-w-0 lg:col-span-6">
                <div
                    data-gsap-hero="stage"
                    data-hero-stage
                    class="relative h-[285px] w-full overflow-hidden rounded-3xl border border-[#303040] bg-[#181825]/85 shadow-2xl sm:h-[430px] lg:h-[470px]"
                >
                    <canvas
                        data-hero-canvas
                        class="block h-full w-full transition-opacity duration-500"
                        aria-label="Interactive 3D visualization connecting WhatsApp, Instagram, AI Chatbots, Email, and Voice channels through the FlowIQ hub into calmer business operations"
                    ></canvas>

                    <x-ui.hero-webgl-fallback />

                    {{-- Subtle Architectural Channel Strip --}}
                    <div class="pointer-events-none absolute inset-x-4 bottom-3.5 flex items-center justify-between rounded-2xl border border-[#303040]/85 bg-[#10101C]/80 px-4 py-2 text-[11px] text-[#A5A5B8] backdrop-blur-md">
                        <span class="font-medium text-[#F8F8FC]">Five Connected Channels</span>
                        <span class="hidden sm:inline">WhatsApp · Instagram · Web Chat · Email · Voice</span>
                    </div>

                    <span data-webgl-status-label class="sr-only">Interactive 3D Visual</span>
                </div>
            </div>
        </div>
    </div>
</section>
