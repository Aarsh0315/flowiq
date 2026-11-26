@props([
    'navigation' => [],
    'proposedServices' => [],
    'solutionPillars' => [],
    'footer' => [],
])

<footer
    aria-labelledby="footer-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 pt-16 pb-12"
>
    <h2 id="footer-heading" class="sr-only">FlowIQ Technologies Footer</h2>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
            {{-- Col 1: Brand Identity & Positioning (4 Cols) --}}
            <div class="lg:col-span-4">
                <a href="#hero-top" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-accent)] bg-[var(--bg-canvas)]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="#22D3EE" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#818CF8" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="2.6" fill="#22D3EE"/>
                            <circle cx="19" cy="4" r="1.8" fill="#22D3EE"/>
                            <circle cx="5" cy="20" r="1.8" fill="#818CF8"/>
                        </svg>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-display text-lg font-bold tracking-tight text-[var(--text-primary)]">
                            Flow<span class="flowiq-text-gradient">IQ</span> Technologies
                        </span>
                        <span class="text-[10px] font-medium uppercase tracking-widest text-[var(--text-secondary)]">
                            Intelligence in Motion.
                        </span>
                    </span>
                </a>

                <p class="mt-4 max-w-sm text-xs leading-relaxed text-[var(--text-secondary)]">
                    Technology-independent AI, workflow automation, API integration, and custom Laravel software solutions engineered to help businesses simplify operations and scale reliably.
                </p>

                <div class="mt-5 inline-flex items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] px-3 py-1.5 text-[11px] text-[var(--text-secondary)]">
                    <span class="h-2 w-2 rounded-full bg-[#22D3EE]"></span>
                    <span>Target Market: Indian &amp; International Businesses</span>
                </div>
            </div>

            {{-- Col 2: Proposed Service Catalogue Links (3 Cols) --}}
            <div class="lg:col-span-3">
                <div class="flex items-center gap-2">
                    <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                        Service Catalogue
                    </h3>
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold flowiq-badge">Preview</span>
                </div>
                <ul class="mt-4 space-y-2 text-xs text-[var(--text-secondary)]">
                    @foreach (array_slice($proposedServices, 0, 7) as $service)
                        <li>
                            <a href="#services" class="transition-colors hover:text-[var(--accent-cyan)]">
                                {{ $service['title'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="#services" class="font-semibold text-[var(--accent-cyan)] hover:underline">
                            View All 10 Proposed Categories →
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Col 3: Solutions, Lab & Sections (2 Cols) --}}
            <div class="lg:col-span-2">
                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                    Platform &amp; Sections
                </h3>
                <ul class="mt-4 space-y-2 text-xs text-[var(--text-secondary)]">
                    <li><a href="#ecosystem" class="hover:text-[var(--accent-cyan)]">Technology Ecosystem</a></li>
                    <li><a href="#automation-lab" class="hover:text-[var(--accent-cyan)]">Automation Lab Simulator</a></li>
                    <li><a href="#industries" class="hover:text-[var(--accent-cyan)]">Industries (8 Sectors)</a></li>
                    <li><a href="#why-flowiq" class="hover:text-[var(--accent-cyan)]">Why FlowIQ</a></li>
                    <li><a href="#process" class="hover:text-[var(--accent-cyan)]">How We Work (7 Stages)</a></li>
                    <li><a href="#demonstrations" class="hover:text-[var(--accent-cyan)]">Reference Blueprints</a></li>
                    <li><a href="#about" class="hover:text-[var(--accent-cyan)]">About FlowIQ</a></li>
                    <li><a href="#faq" class="hover:text-[var(--accent-cyan)]">FAQ</a></li>
                    <li><a href="#consultation" class="hover:text-[var(--accent-cyan)]">Consultation Preview</a></li>
                </ul>
            </div>

            {{-- Col 4: Legal, Licensing & Governance (3 Cols) --}}
            <div class="lg:col-span-3">
                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-primary)]">
                    Legal, Licensing &amp; Privacy
                </h3>
                <p class="mt-2 text-[11px] leading-relaxed text-[var(--text-secondary)]">
                    Dedicated legal routes are scheduled for Phase 8 publication. Select any item below to review active security &amp; licensing controls:
                </p>
                <ul class="mt-3 space-y-2 text-xs">
                    @foreach (($footer['legal_links'] ?? []) as $legal)
                        <li class="flex items-center justify-between gap-2">
                            <a href="{{ $legal['href'] }}" class="text-[var(--text-secondary)] transition-colors hover:text-[var(--accent-cyan)]">
                                {{ $legal['label'] }}
                            </a>
                            <span class="rounded border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                {{ $legal['status'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Bottom Copyright & Transparency Bar --}}
        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-[var(--border-subtle)] pt-8 text-xs text-[var(--text-secondary)] sm:flex-row sm:items-center">
            <p>
                &copy; {{ date('Y') }} FlowIQ Technologies. All rights reserved. Fonts licensed under SIL OFL-1.1 (<a href="/fonts/OFL-LICENSES.txt" class="text-[var(--accent-cyan)] hover:underline">View Font Licenses</a>).
            </p>
            <p class="font-mono text-[11px]">
                Phase 3 · Milestone 2 Landing Page Preview · Zero Unverified Claims
            </p>
        </div>
    </div>
</footer>
