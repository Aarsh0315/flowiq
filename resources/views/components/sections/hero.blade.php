@props([
    'proposedServices' => [],
    'solutionPillars' => [],
])

<section
    aria-labelledby="hero-primary-heading"
    class="relative isolate overflow-hidden pt-8 pb-16 sm:pt-12 sm:pb-20 lg:pt-16 lg:pb-24"
>
    {{-- Architectural Background Grid & Ambient Lighting --}}
    <div class="pointer-events-none absolute inset-0 -z-10 flowiq-grid-backdrop" aria-hidden="true"></div>
    <div
        class="pointer-events-none absolute -top-28 left-1/4 -z-10 h-[440px] w-[440px] -translate-x-1/2 rounded-full blur-[130px]"
        style="background: var(--hero-glow-cyan);"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute top-1/3 right-10 -z-10 h-[420px] w-[420px] rounded-full blur-[140px]"
        style="background: var(--hero-glow-violet);"
        aria-hidden="true"
    ></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Main 12-Column Hero Grid --}}
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Brand Messaging, Typography & Primary CTAs (6 Cols on lg) --}}
            <div class="min-w-0 lg:col-span-6 xl:col-span-6">
                {{-- Brand Eyebrow Badge --}}
                <div data-gsap-hero="badge" class="inline-flex max-w-full items-center gap-2.5 rounded-full px-3.5 py-1.5 text-xs font-semibold flowiq-badge">
                    <span class="relative flex h-2 w-2 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#22D3EE] opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#22D3EE]"></span>
                    </span>
                    <span class="truncate">FlowIQ Technologies · AI, Automation &amp; Custom Software</span>
                </div>

                {{-- Primary Headline: Tagline --}}
                <h1
                    id="hero-primary-heading"
                    data-gsap-hero="headline"
                    class="mt-6 font-display text-4xl font-bold tracking-tight text-[var(--text-primary)] sm:text-5xl lg:text-[3.5rem] lg:leading-[1.08]"
                >
                    <span>Intelligence in </span>
                    <span class="flowiq-text-gradient">Motion.</span>
                </h1>

                {{-- Supporting Headline --}}
                <p
                    data-gsap-hero="subheadline"
                    class="mt-4 font-display text-xl font-semibold tracking-tight text-[var(--text-primary)]/90 sm:text-2xl"
                >
                    Transform Your Business with Intelligent Automation.
                </p>

                {{-- Description --}}
                <p
                    data-gsap-hero="description"
                    class="mt-5 max-w-xl text-base leading-relaxed text-[var(--text-secondary)] sm:text-lg"
                >
                    FlowIQ designs intelligent automation systems, AI-powered solutions and custom digital technologies that help businesses simplify operations, connect systems and scale efficiently.
                </p>

                {{-- Primary & Secondary CTAs --}}
                <div
                    data-gsap-hero="ctas"
                    class="mt-8 flex flex-col gap-3.5 sm:flex-row sm:items-center"
                >
                    <a
                        href="#solutions-preview"
                        data-architecture-focus="solutions"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-primary"
                    >
                        <span>Explore Our Solutions</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>

                    <a
                        href="#consultation-preview"
                        data-architecture-focus="consultation"
                        class="inline-flex items-center justify-center gap-2.5 rounded-xl px-6 py-3.5 text-sm font-semibold flowiq-btn-secondary"
                    >
                        <i data-lucide="calendar" class="h-4 w-4 text-[var(--accent-cyan)]"></i>
                        <span>Book a Consultation</span>
                    </a>
                </div>

                {{-- Architectural Trust Pillars (No Fabricated Metrics or Unverified Claims) --}}
                <div
                    data-gsap-hero="trust-pillars"
                    class="mt-10 grid grid-cols-1 gap-3 border-t border-[var(--border-subtle)] pt-7 sm:grid-cols-3"
                >
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-cyan)]">
                            <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-[var(--text-primary)]">Technology Independent</p>
                            <p class="mt-0.5 text-[11px] leading-snug text-[var(--text-secondary)]">
                                Tailored stacks selected for your architecture—never tied to one vendor.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-violet)]">
                            <i data-lucide="cpu" class="h-3.5 w-3.5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-[var(--text-primary)]">Responsible AI Systems</p>
                            <p class="mt-0.5 text-[11px] leading-snug text-[var(--text-secondary)]">
                                Structured reasoning, human-in-the-loop controls &amp; validation gates.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--accent-cyan)]">
                            <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-[var(--text-primary)]">Security-First Design</p>
                            <p class="mt-0.5 text-[11px] leading-snug text-[var(--text-secondary)]">
                                Encrypted credentials, least-privilege access &amp; auditable workflows.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Interactive Three.js 3D Workflow Topology Stage (6 Cols on lg) --}}
            <div class="min-w-0 lg:col-span-6 xl:col-span-6">
                <div
                    data-gsap-hero="stage"
                    class="relative overflow-hidden rounded-3xl p-1.5 flowiq-glass-panel"
                >
                    {{-- Stage Header Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] px-3.5 py-2.5 sm:px-4 sm:py-3">
                        <div class="flex min-w-0 items-center gap-2">
                            <span class="flex shrink-0 items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#22D3EE]/80"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#818CF8]/80"></span>
                            </span>
                            <span class="truncate font-mono text-[10px] sm:text-[11px] font-medium tracking-wide text-[var(--text-secondary)]">
                                FLOWIQ://COGNITIVE-TOPOLOGY-ENGINE
                            </span>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                            <span
                                data-webgl-status-label
                                class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]"
                            >
                                Initializing 3D Engine...
                            </span>

                            <button
                                type="button"
                                data-hero-motion-toggle
                                aria-pressed="false"
                                aria-label="Pause 3D workflow animation"
                                class="inline-flex items-center gap-1 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-2 py-0.5 text-[10px] font-medium text-[var(--text-secondary)] transition-colors hover:border-[var(--border-accent)] hover:text-[var(--text-primary)]"
                            >
                                <i data-lucide="pause" class="h-3 w-3"></i>
                                <span data-motion-label>Pause Motion</span>
                            </button>
                        </div>
                    </div>

                    {{-- Interactive 3D Canvas & SVG Fallback Viewport --}}
                    <div
                        data-hero-stage
                        style="background: var(--stage-viewport-bg);"
                        class="relative h-[340px] w-full overflow-hidden rounded-2xl sm:h-[420px] lg:h-[460px]"
                    >
                        <canvas
                            data-hero-canvas
                            class="block h-full w-full cursor-grab active:cursor-grabbing transition-opacity duration-500"
                            aria-label="Interactive 3D visualization of FlowIQ connected system nodes and flowing automation data packets"
                        ></canvas>

                        {{-- Crisp Vector Fallback for Non-WebGL Devices --}}
                        <x-ui.hero-webgl-fallback />

                        {{-- Floating Tier Legend Overlay --}}
                        <div class="pointer-events-none absolute inset-x-4 top-3 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-[var(--text-secondary)]">
                            <span class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 px-2 py-1 backdrop-blur-md">
                                01 · Connected Systems
                            </span>
                            <span class="hidden sm:inline-block rounded-md border border-[var(--border-accent)] bg-[var(--bg-surface)]/85 px-2.5 py-1 text-[var(--accent-cyan)] backdrop-blur-md">
                                02 · Cognitive AI &amp; Logic Hub
                            </span>
                            <span class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 px-2 py-1 backdrop-blur-md">
                                03 · Automated Scale
                            </span>
                        </div>

                        {{-- Floating Telemetry Pipeline Card (Simulated Example State) --}}
                        <div class="pointer-events-none absolute inset-x-2.5 bottom-2.5 sm:inset-x-4 sm:bottom-3">
                            <div class="grid grid-cols-3 gap-1.5 sm:gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/90 p-2 sm:p-2.5 backdrop-blur-md">
                                <div class="flex min-w-0 items-center gap-1.5 sm:gap-2">
                                    <span class="hidden sm:flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#22D3EE]/10 text-[var(--accent-cyan)]">
                                        <i data-lucide="database" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[10px] font-semibold text-[var(--text-primary)]">Signal Ingress</p>
                                        <p class="truncate text-[9px] sm:text-[10px] text-[var(--text-secondary)]">APIs · Webhooks · ERP</p>
                                    </div>
                                </div>

                                <div class="flex min-w-0 items-center gap-1.5 sm:gap-2 border-x border-[var(--border-subtle)] px-1.5 sm:px-2">
                                    <span class="hidden sm:flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#818CF8]/15 text-[var(--accent-violet)]">
                                        <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[10px] font-semibold text-[var(--text-primary)]">IQ Orchestration</p>
                                        <p class="truncate text-[9px] sm:text-[10px] text-[var(--text-secondary)]">Reasoning &amp; Validation</p>
                                    </div>
                                </div>

                                <div class="flex min-w-0 items-center gap-1.5 sm:gap-2">
                                    <span class="hidden sm:flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#22D3EE]/10 text-[var(--accent-cyan)]">
                                        <i data-lucide="zap" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[10px] font-semibold text-[var(--text-primary)]">Flow Execution</p>
                                        <p class="truncate text-[9px] sm:text-[10px] text-[var(--text-secondary)]">Synced Business State</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--
            Interactive Architecture & Section Preview Dock
            Provides valid, interactive anchor targets for all navigation links and CTAs in Milestone 1
            so there are zero broken links while remaining sections await Milestone 2 approval.
        --}}
        <div
            id="solutions-preview"
            data-gsap-hero="telemetry-card"
            class="mt-12 rounded-2xl p-5 sm:p-6 flowiq-glass-panel"
        >
            {{-- Hidden Anchor Targets for Navigation Links in Milestone 1 --}}
            <span id="services-preview" class="sr-only" aria-hidden="true"></span>
            <span id="industries-preview" class="sr-only" aria-hidden="true"></span>
            <span id="about-preview" class="sr-only" aria-hidden="true"></span>
            <span id="resources-preview" class="sr-only" aria-hidden="true"></span>
            <span id="contact-preview" class="sr-only" aria-hidden="true"></span>
            <span id="consultation-preview" class="sr-only" aria-hidden="true"></span>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            data-telemetry-focus-tag
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold flowiq-badge"
                        >
                            Solutions Architecture
                        </span>
                        <span class="text-xs text-[var(--text-secondary)]">
                            Interactive Capability Overview · Click any navigation domain to inspect
                        </span>
                    </div>

                    <h2
                        data-telemetry-focus-title
                        class="mt-2 font-display text-lg font-bold text-[var(--text-primary)] sm:text-xl"
                    >
                        Connected Enterprise Workflows &amp; Custom Platforms
                    </h2>

                    <p
                        data-telemetry-focus-desc
                        class="mt-1 text-sm text-[var(--text-secondary)]"
                    >
                        Technology-independent orchestration connecting ERPs, CRMs, internal databases, and AI agents into one resilient digital backbone.
                    </p>
                </div>

                {{-- Interactive Domain Switcher Pills --}}
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="FlowIQ Capability Domains">
                    <button
                        type="button"
                        role="tab"
                        aria-selected="true"
                        data-telemetry-pill="solutions"
                        data-architecture-focus="solutions"
                        class="rounded-xl border border-[#22D3EE] bg-[#22D3EE]/10 px-3.5 py-2 text-xs font-semibold text-[var(--text-primary)] transition-colors"
                    >
                        Solutions
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-telemetry-pill="services"
                        data-architecture-focus="services"
                        class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3.5 py-2 text-xs font-semibold text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                    >
                        10 Proposed Services
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-telemetry-pill="industries"
                        data-architecture-focus="industries"
                        class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3.5 py-2 text-xs font-semibold text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                    >
                        8 Target Industries
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-telemetry-pill="about"
                        data-architecture-focus="about"
                        class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3.5 py-2 text-xs font-semibold text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                    >
                        About FlowIQ
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-telemetry-pill="consultation"
                        data-architecture-focus="consultation"
                        class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-3.5 py-2 text-xs font-semibold text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                    >
                        Consultation Scope
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
