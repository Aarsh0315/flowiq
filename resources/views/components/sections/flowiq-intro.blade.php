@props([
    'intro' => [],
])

<section
    id="about-intro"
    aria-labelledby="flowiq-intro-heading"
    class="border-b border-[#303040] bg-[#181825]/55 py-20 sm:py-24"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12" data-gsap-reveal>
            <div class="lg:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#FF6D5A]">
                    {{ $intro['eyebrow'] ?? 'About FlowIQ' }}
                </p>
                <h2
                    id="flowiq-intro-heading"
                    class="mt-3 font-display text-3xl font-bold tracking-tight text-[#F8F8FC] sm:text-4xl"
                >
                    {{ $intro['heading'] ?? 'Making automation simpler.' }}
                </h2>
            </div>

            <div class="lg:col-span-8 lg:pt-6">
                <p class="max-w-3xl text-lg leading-relaxed text-[#A5A5B8] sm:text-xl">
                    {{ $intro['description'] ?? 'FlowIQ is developing intelligent automation solutions that help businesses connect with customers, simplify repetitive tasks and create more efficient operations.' }}
                </p>

                <div class="mt-6">
                    <a
                        href="{{ route('about.index') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-[#F8F8FC] transition-colors hover:text-[#FF6D5A]"
                    >
                        <span>Learn more about our vision</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
