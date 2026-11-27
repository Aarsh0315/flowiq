<section
    id="consultation"
    aria-labelledby="home-demo-cta-heading"
    class="border-t border-[#303040] py-24 sm:py-28"
>
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div
            data-gsap-reveal
            style="background: radial-gradient(80% 90% at 85% 15%, rgba(255, 109, 90, 0.14) 0%, rgba(34, 34, 49, 0.92) 52%, #181825 100%);"
            class="relative overflow-hidden rounded-3xl border border-[#303040] px-6 py-12 text-center sm:px-12 sm:py-16"
        >
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#FF6D5A]">
                Book a Demo
            </p>

            <h2
                id="home-demo-cta-heading"
                class="mx-auto mt-3 max-w-2xl font-display text-3xl font-bold tracking-tight text-[#F8F8FC] sm:text-4xl"
            >
                See how FlowIQ can simplify your customer conversations.
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-[#A5A5B8]">
                Request a guided product walkthrough to explore our five automation concepts and discuss what matters most for your business.
            </p>

            <div class="mt-8 flex flex-col items-center justify-center gap-3.5 sm:flex-row">
                <a
                    href="{{ route('demo.show') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl px-7 py-3.5 text-sm font-semibold sm:w-auto flowiq-btn-primary"
                >
                    <span>Book a Demo</span>
                </a>

                <a
                    href="{{ route('contact.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold sm:w-auto flowiq-btn-secondary"
                >
                    <span>Contact Us</span>
                </a>
            </div>
        </div>
    </div>
</section>
