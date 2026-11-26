@props([
    'navigation' => [],
    'primaryServices' => [],
    'solutionPillars' => [],
])

<header
    data-navbar
    data-gsap-nav
    class="sticky top-0 z-50 w-full flowiq-nav transition-shadow duration-200"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Brand Logo --}}
        <a
            href="#hero-top"
            class="group inline-flex items-center gap-2.5 focus:outline-none"
            aria-label="FlowIQ Technologies — Intelligence in Motion"
        >
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#2563EB] text-white shadow-sm transition-transform duration-200 group-hover:scale-105">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 12C4 7.58172 7.58172 4 12 4H19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M20 12C20 16.4183 16.4183 20 12 20H5" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="2.4" fill="currentColor"/>
                </svg>
            </span>

            <span class="font-display text-xl font-bold tracking-tight text-[var(--text-primary)]">
                Flow<span class="text-[var(--accent-primary)]">IQ</span>
            </span>
        </a>

        {{-- Primary Desktop Navigation: Home, Services, Solutions, About, Contact --}}
        <nav aria-label="Primary Navigation" class="hidden md:flex md:items-center md:gap-1 lg:gap-2">
            <a
                href="#hero-top"
                class="rounded-lg px-3.5 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
            >
                Home
            </a>

            {{-- Simple Services Dropdown --}}
            <div class="relative" data-dropdown-container>
                <button
                    type="button"
                    data-dropdown-trigger="nav-services-dropdown"
                    aria-expanded="false"
                    aria-controls="nav-services-dropdown"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
                >
                    <span>Services</span>
                    <i data-lucide="chevron-down" data-dropdown-chevron class="h-4 w-4 transition-transform duration-200"></i>
                </button>

                <div
                    id="nav-services-dropdown"
                    role="region"
                    aria-label="Services Menu"
                    class="hidden absolute left-0 top-full mt-2 w-80 rounded-2xl p-2.5 flowiq-dropdown"
                >
                    <div class="space-y-1">
                        @foreach ($primaryServices as $service)
                            <a
                                href="#services"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-[var(--text-primary)] transition-colors hover:bg-[var(--bg-subtle)]"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $service['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span>{{ $service['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Simple Solutions Dropdown --}}
            <div class="relative" data-dropdown-container>
                <button
                    type="button"
                    data-dropdown-trigger="nav-solutions-dropdown"
                    aria-expanded="false"
                    aria-controls="nav-solutions-dropdown"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
                >
                    <span>Solutions</span>
                    <i data-lucide="chevron-down" data-dropdown-chevron class="h-4 w-4 transition-transform duration-200"></i>
                </button>

                <div
                    id="nav-solutions-dropdown"
                    role="region"
                    aria-label="Solutions Menu"
                    class="hidden absolute left-0 top-full mt-2 w-80 rounded-2xl p-2.5 flowiq-dropdown"
                >
                    <div class="space-y-1">
                        @foreach ($solutionPillars as $pillar)
                            <a
                                href="{{ $pillar['href'] }}"
                                class="flex items-start gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-[var(--bg-subtle)]"
                            >
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                    <i data-lucide="{{ $pillar['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-[var(--text-primary)]">
                                        {{ $pillar['title'] }}
                                    </span>
                                    <span class="mt-0.5 block text-xs text-[var(--text-secondary)]">
                                        {{ $pillar['summary'] }}
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a
                href="#about"
                class="rounded-lg px-3.5 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
            >
                About
            </a>

            <a
                href="#consultation"
                class="rounded-lg px-3.5 py-2 text-sm font-medium text-[var(--text-secondary)] transition-colors hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]"
            >
                Contact
            </a>
        </nav>

        {{-- Right Actions: Theme Switcher + Let's Talk CTA + Mobile Menu Toggle --}}
        <div class="flex items-center gap-2.5">
            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Switch to dark theme"
                class="inline-flex h-10 items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-3 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--text-primary)]"
            >
                <span data-theme-icon="dark" class="inline-flex items-center text-[var(--text-secondary)]">
                    <i data-lucide="moon" class="h-4 w-4"></i>
                </span>
                <span data-theme-icon="light" class="hidden items-center text-[var(--accent-primary)]">
                    <i data-lucide="sun" class="h-4 w-4"></i>
                </span>
                <span data-theme-label class="hidden sm:inline">Light</span>
            </button>

            <a
                href="#consultation"
                class="hidden sm:inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold flowiq-btn-primary"
            >
                <span>Let's Talk</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation-drawer"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-primary)] md:hidden"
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

    {{-- Clean Mobile Navigation Drawer --}}
    <div
        id="mobile-navigation-drawer"
        data-mobile-drawer
        aria-hidden="true"
        class="hidden md:hidden fixed inset-x-0 top-[65px] z-50 max-h-[calc(100vh-65px)] overflow-y-auto border-b border-[var(--border-subtle)] bg-[var(--bg-elevated)] shadow-xl"
    >
        <div class="mx-auto max-w-7xl space-y-4 px-4 py-5 sm:px-6">
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-1">
                <a
                    href="#hero-top"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Home
                </a>
                <a
                    href="#services"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Services
                </a>
                <a
                    href="#solutions"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Solutions
                </a>
                <a
                    href="#about"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    About
                </a>
                <a
                    href="#consultation"
                    class="rounded-xl px-3.5 py-2.5 text-base font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]"
                >
                    Contact
                </a>
            </nav>

            <div class="border-t border-[var(--border-subtle)] pt-4">
                <a
                    href="#consultation"
                    class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold flowiq-btn-primary"
                >
                    <span>Let's Talk</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>
    </div>
</header>
