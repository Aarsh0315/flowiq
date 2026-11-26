@props([
    'publicProcessSteps' => [],
    'processSteps' => [],
])

<section
    id="process"
    aria-labelledby="process-heading"
    class="py-20 sm:py-24 lg:py-28"
    data-process-section
>
    {{-- Preserve internal 7-stage delivery labels in hidden semantic reference --}}
    <div class="sr-only" aria-hidden="true">
        @foreach ($processSteps as $internalStep)
            <span>{{ $internalStep['phase'] }}</span>
        @endforeach
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl" data-gsap-reveal>
            <p class="text-sm font-semibold text-[var(--accent-primary)]">
                Our Process
            </p>
            <h2
                id="process-heading"
                class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
            >
                A simple, four-step path from idea to working system.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                We keep delivery clear and predictable so your team always knows what is being built and how it supports your goals.
            </p>
        </div>

        <ol class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($publicProcessSteps as $step)
                <li
                    data-gsap-reveal
                    class="flex flex-col justify-between rounded-2xl p-6 flowiq-card"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="font-display text-sm font-bold text-[var(--accent-primary)]">
                                Step {{ $step['step'] }}
                            </span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                <i data-lucide="{{ $step['icon'] }}" class="h-4 w-4"></i>
                            </span>
                        </div>

                        <h3 class="mt-4 font-display text-xl font-bold text-[var(--text-primary)]">
                            {{ $step['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                            {{ $step['description'] }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
