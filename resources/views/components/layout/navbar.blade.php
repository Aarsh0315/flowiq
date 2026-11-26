@props([
    'navigation' => [],
    'proposedServices' => [],
    'solutionPillars' => [],
])

<header
    data-navbar
    data-gsap-nav
    class="sticky top-0 z-50 w-full flowiq-glass-nav transition-shadow duration-300"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Brand Identity --}}
        <a
            href="#hero-top"
            class="group inline-flex items-center gap-3 focus:outline-none"
            aria-label="FlowIQ Technologies — Intelligence in Motion"
        >
            <span class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-accent)] bg-[var(--bg-surface)] shadow-sm transition-transform duration-300 group-hover:scale-105">
                {{-- Precision FlowIQ Geometric Mark --}}
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="#22D3EE" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#818CF8" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="2.6" fill="#22D3EE"/>
                    <circle cx="19" cy="4" r="1.8" fill="#22D3EE"/>
                    <circle cx="5" cy="20" r="1.8" fill="#818CF8"/>
                </svg>
            </span>

            <span class="flex flex-col">
                <span class="flex items-center gap-1.5 font-display text-lg font-bold tracking-tight text-[var(--text-primary)]">
                    <span>Flow</span><span class="flowiq-text-gradient">IQ</span>
                </span>
                <span class="text-[10px] font-medium tracking-widest uppercase text-[var(--text-secondary)]">
                    Intelligence in Motion
                </span>
            </span>
        </a>

        {{-- Desktop Navigation Links --}}
        <nav aria-label="Primary Navigation" class="hidden lg:flex lg:items-center lg:gap-1 xl:gap-1.5">
            @foreach ($navigation as $item)
                @if ($item['type'] === 'dropdown-services')
                    <div class="relative" data-dropdown-container>
                        <button
                            type="button"
                            data-dropdown-trigger="nav-services-dropdown"
                            aria-expanded="false"
                            aria-controls="nav-services-dropdown"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                        >
                            <span>{{ $item['label'] }}</span>
                            <i data-lucide="chevron-down" data-dropdown-chevron class="h-3.5 w-3.5 transition-transform duration-200"></i>
                        </button>

                        {{-- Services Mega-Menu Dropdown (10 Proposed Service Categories) --}}
                        <div
                            id="nav-services-dropdown"
                            role="region"
                            aria-label="Services Catalogue Preview"
                            class="hidden absolute left-1/2 top-full mt-3 w-[680px] -translate-x-1/2 rounded-2xl p-5 flowiq-glass-panel-strong"
                        >
                            <div class="mb-3.5 flex items-center justify-between border-b border-[var(--border-subtle)] pb-3">
                                <div>
                                    <p class="font-display text-xs font-semibold uppercase tracking-wider text-[var(--accent-cyan)]">
                                        Proposed Service Catalogue
                                    </p>
                                    <p class="text-xs text-[var(--text-secondary)]">
                                        Technology-independent automation, AI &amp; software engineering capabilities
                                    </p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold flowiq-badge">
                                    Development Preview
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($proposedServices as $service)
                                    <a
                                        href="#services-preview"
                                        data-architecture-focus="services"
                                        class="group flex items-start gap-3 rounded-xl p-2.5 transition-colors hover:bg-[var(--bg-chip)]"
                                    >
                                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-cyan)] transition-colors group-hover:border-[var(--border-accent)]">
                                            <i data-lucide="{{ $service['icon'] }}" class="h-4 w-4"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="flex items-center gap-1.5 text-xs font-semibold text-[var(--text-primary)] group-hover:text-[var(--accent-cyan)]">
                                                <span class="truncate">{{ $service['title'] }}</span>
                                            </span>
                                            <span class="mt-0.5 line-clamp-1 block text-[11px] text-[var(--text-secondary)]">
                                                {{ $service['short_description'] }}
                                            </span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif ($item['type'] === 'dropdown-solutions')
                    <div class="relative" data-dropdown-container>
                        <button
                            type="button"
                            data-dropdown-trigger="nav-solutions-dropdown"
                            aria-expanded="false"
                            aria-controls="nav-solutions-dropdown"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                        >
                            <span>{{ $item['label'] }}</span>
                            <i data-lucide="chevron-down" data-dropdown-chevron class="h-3.5 w-3.5 transition-transform duration-200"></i>
                        </button>

                        {{-- Solutions Dropdown --}}
                        <div
                            id="nav-solutions-dropdown"
                            role="region"
                            aria-label="Solutions Overview"
                            class="hidden absolute left-0 top-full mt-3 w-[440px] rounded-2xl p-4 flowiq-glass-panel-strong"
                        >
                            <div class="mb-3 flex items-center justify-between border-b border-[var(--border-subtle)] pb-2.5">
                                <span class="font-display text-xs font-semibold uppercase tracking-wider text-[var(--accent-violet)]">
                                    Architectural Solutions
                                </span>
                                <span class="text-[11px] font-medium text-[var(--text-secondary)]">
                                    Vendor-Agnostic Systems
                                </span>
                            </div>

                            <div class="space-y-1.5">
                                @foreach ($solutionPillars as $pillar)
                                    <a
                                        href="#solutions-preview"
                                        data-architecture-focus="solutions"
                                        class="group flex items-start gap-3 rounded-xl p-2.5 transition-colors hover:bg-[var(--bg-chip)]"
                                    >
                                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-violet)]">
                                            <i data-lucide="{{ $pillar['icon'] }}" class="h-4 w-4"></i>
                                        </span>
                                        <span>
                                            <span class="block text-xs font-semibold text-[var(--text-primary)] group-hover:text-[var(--accent-cyan)]">
                                                {{ $pillar['title'] }}
                                            </span>
                                            <span class="mt-0.5 block text-[11px] text-[var(--text-secondary)]">
                                                {{ $pillar['summary'] }}
                                            </span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['focus']) data-architecture-focus="{{ $item['focus'] }}" @endif
                        class="rounded-lg px-3 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        {{-- Right Action Controls: Theme Toggle + Consultation CTA + Mobile Trigger --}}
        <div class="flex items-center gap-2.5">
            {{-- Dark / Light Theme Toggle --}}
            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Switch to light theme"
                class="inline-flex h-10 items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:border-[var(--border-accent)] hover:text-[var(--text-primary)]"
            >
                <span data-theme-icon="light" class="inline-flex items-center text-[var(--accent-cyan)]">
                    <i data-lucide="sun" class="h-4 w-4"></i>
                </span>
                <span data-theme-icon="dark" class="hidden items-center text-[var(--accent-violet)]">
                    <i data-lucide="moon" class="h-4 w-4"></i>
                </span>
                <span data-theme-label class="hidden sm:inline">Dark</span>
            </button>

            {{-- Primary Navbar CTA --}}
            <a
                href="#consultation-preview"
                data-architecture-focus="consultation"
                class="hidden sm:inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold tracking-wide flowiq-btn-primary"
            >
                <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                <span>Book a Consultation</span>
            </a>

            {{-- Mobile Drawer Button --}}
            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation-drawer"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] text-[var(--text-primary)] lg:hidden"
            >
                <span data-menu-icon="open">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </span>
                <span data-menu-icon="close" class="hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </span>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div
        id="mobile-navigation-drawer"
        data-mobile-drawer
        aria-hidden="true"
        class="hidden lg:hidden fixed inset-x-0 top-[69px] z-50 max-h-[calc(100vh-69px)] overflow-y-auto border-b border-[var(--border-strong)] flowiq-glass-panel-strong"
    >
        <div class="mx-auto max-w-7xl space-y-4 px-4 py-5 sm:px-6">
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-1">
                <a
                    href="#hero-top"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-chip)]"
                >
                    Home
                </a>

                {{-- Mobile Services Accordion --}}
                <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)]/40">
                    <button
                        type="button"
                        data-mobile-accordion-trigger="mobile-services-list"
                        aria-expanded="false"
                        aria-controls="mobile-services-list"
                        class="flex w-full items-center justify-between px-3.5 py-2.5 text-left text-sm font-medium text-[var(--text-primary)]"
                    >
                        <span class="flex items-center gap-2">
                            <span>Services</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold flowiq-badge">10 Preview</span>
                        </span>
                        <i data-lucide="chevron-down" data-accordion-chevron class="h-4 w-4 transition-transform duration-200"></i>
                    </button>
                    <div id="mobile-services-list" class="hidden space-y-1 border-t border-[var(--border-subtle)] px-3 py-2.5">
                        @foreach ($proposedServices as $service)
                            <a
                                href="#services-preview"
                                data-architecture-focus="services"
                                class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                            >
                                <i data-lucide="{{ $service['icon'] }}" class="h-3.5 w-3.5 text-[var(--accent-cyan)]"></i>
                                <span>{{ $service['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile Solutions Accordion --}}
                <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)]/40">
                    <button
                        type="button"
                        data-mobile-accordion-trigger="mobile-solutions-list"
                        aria-expanded="false"
                        aria-controls="mobile-solutions-list"
                        class="flex w-full items-center justify-between px-3.5 py-2.5 text-left text-sm font-medium text-[var(--text-primary)]"
                    >
                        <span>Solutions</span>
                        <i data-lucide="chevron-down" data-accordion-chevron class="h-4 w-4 transition-transform duration-200"></i>
                    </button>
                    <div id="mobile-solutions-list" class="hidden space-y-1 border-t border-[var(--border-subtle)] px-3 py-2.5">
                        @foreach ($solutionPillars as $pillar)
                            <a
                                href="#solutions-preview"
                                data-architecture-focus="solutions"
                                class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                            >
                                <i data-lucide="{{ $pillar['icon'] }}" class="h-3.5 w-3.5 text-[var(--accent-violet)]"></i>
                                <span>{{ $pillar['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <a
                    href="#industries-preview"
                    data-architecture-focus="industries"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                >
                    Industries
                </a>
                <a
                    href="#about-preview"
                    data-architecture-focus="about"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                >
                    About
                </a>
                <a
                    href="#resources-preview"
                    data-architecture-focus="resources"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                >
                    Resources
                </a>
                <a
                    href="#contact-preview"
                    data-architecture-focus="consultation"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-chip)] hover:text-[var(--text-primary)]"
                >
                    Contact
                </a>
            </nav>

            <div class="border-t border-[var(--border-subtle)] pt-4">
                <a
                    href="#consultation-preview"
                    data-architecture-focus="consultation"
                    class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold flowiq-btn-primary"
                >
                    <i data-lucide="calendar" class="h-4 w-4"></i>
                    <span>Book a Consultation</span>
                </a>
            </div>
        </div>
    </div>
</header>
