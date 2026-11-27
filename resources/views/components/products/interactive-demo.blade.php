@props([
    'product' => [],
])

@php
    $scenarios = $product['demo_scenarios'] ?? [];
    $initialScenario = $scenarios[0] ?? [
        'key' => 'enquiry',
        'label' => 'Customer Enquiry',
        'branch_badge' => 'Branch: Lead Capture & Qualification',
        'customer_name' => 'Rohan Deshmukh (Fictional)',
        'customer_org' => 'Crestline Interiors',
        'incoming_message' => 'Hi! We want to automate client quote requests across our 3 showrooms. Can someone share details?',
        'processing_note' => 'Intent classified as Commercial Sales Enquiry · Extracted entity: 3 showrooms.',
        'business_action' => 'Created qualified lead record for Crestline Interiors and assigned to Solutions Team.',
        'automated_response' => 'Thanks for reaching out, Rohan! I have shared your 3-showroom requirement with our solutions team. Would you like to pick a time for a quick walkthrough, or share your work email for an overview?',
        'system_update' => 'CRM Lead Created · Sales Channel Notified',
        'final_outcome' => 'High-intent prospect engaged immediately and logged in CRM without manual entry.',
    ];
@endphp

<section
    id="interactive-demo"
    aria-labelledby="interactive-demo-heading"
    data-product-demo-root
    class="scroll-mt-24 border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    <script type="application/json" data-product-demo-config>{!! json_encode($scenarios, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Header & Simulation Disclosure --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#10B981]/30 bg-[#10B981]/10 px-3.5 py-1 text-xs font-semibold text-[#059669] dark:text-[#34D399]">
                    <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                    <span>Interactive Product Simulation · Fictional Example Data</span>
                </div>

                <h2
                    id="interactive-demo-heading"
                    class="mt-3 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    See how a conversation becomes a completed business action.
                </h2>

                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Select any scenario below and press <strong>Start Demo</strong> to watch how incoming WhatsApp messages are analyzed, routed across business rules, answered clearly, and synced with your systems.
                </p>
            </div>

            {{-- Primary Simulation Controls --}}
            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    data-demo-start
                    class="inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold flowiq-btn-primary"
                >
                    <i data-lucide="play" class="h-4 w-4"></i>
                    <span data-demo-start-label>Start Demo</span>
                </button>

                <button
                    type="button"
                    data-demo-reset
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold flowiq-btn-secondary"
                >
                    <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>

        {{-- 4 Scenario Selector Tabs --}}
        <div
            data-gsap-reveal
            class="mt-8 flex flex-wrap items-center gap-2 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-1.5"
            role="tablist"
            aria-label="WhatsApp automation simulation scenarios"
        >
            @foreach ($scenarios as $idx => $scenario)
                @php $isSelected = $idx === 0; @endphp
                <button
                    type="button"
                    role="tab"
                    id="demo-tab-{{ $scenario['key'] }}"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                    aria-controls="demo-stage-panel"
                    tabindex="{{ $isSelected ? '0' : '-1' }}"
                    data-demo-scenario="{{ $scenario['key'] }}"
                    class="rounded-xl px-4 py-2.5 text-xs font-semibold transition-all duration-200 sm:text-sm {{ $isSelected ? 'bg-[var(--accent-primary)] text-white shadow-sm' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
                >
                    {{ $scenario['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Side-by-Side Interactive Stage --}}
        <div
            id="demo-stage-panel"
            role="tabpanel"
            aria-labelledby="demo-tab-{{ $initialScenario['key'] }}"
            class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-12"
        >
            {{-- Left Column (5 Cols): Realistic Smartphone WhatsApp Conversation Preview --}}
            <div class="min-w-0 lg:col-span-5" data-gsap-reveal>
                <div class="mx-auto max-w-md overflow-hidden rounded-[2rem] border-2 border-[var(--border-strong)] bg-[#0F172A] shadow-xl">
                    {{-- Top Speaker Notch Bar --}}
                    <div class="flex items-center justify-between bg-[#0B1120] px-5 py-2.5 text-[11px] font-medium text-slate-400">
                        <span>09:41</span>
                        <span class="h-1.5 w-14 rounded-full bg-slate-800"></span>
                        <span>Simulated Chat</span>
                    </div>

                    {{-- WhatsApp Business Header --}}
                    <div class="flex items-center justify-between border-b border-slate-800 bg-[#111827] px-5 py-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#10B981]/20 text-[#34D399]">
                                <i data-lucide="message-square" class="h-5 w-5"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-display text-sm font-bold text-white" data-demo-customer-name>
                                    {{ $initialScenario['customer_name'] }}
                                </p>
                                <p class="truncate text-xs text-slate-400" data-demo-customer-org>
                                    {{ $initialScenario['customer_org'] }}
                                </p>
                            </div>
                        </div>

                        <span
                            data-demo-sim-state
                            class="shrink-0 rounded-full border border-[#10B981]/40 bg-[#10B981]/15 px-2.5 py-1 text-[10px] font-semibold text-[#34D399]"
                        >
                            Ready
                        </span>
                    </div>

                    {{-- Simulated Conversation Feed --}}
                    <div
                        data-demo-chat-feed
                        aria-live="polite"
                        class="min-h-[340px] space-y-3.5 bg-gradient-to-b from-[#0B1120] to-[#111827] p-5"
                    >
                        {{-- Customer Incoming Bubble (Step 1) --}}
                        <div data-chat-incoming class="max-w-[88%] rounded-2xl rounded-tl-sm border border-slate-700/80 bg-slate-800/90 p-3.5 text-slate-100 shadow-sm transition-all duration-300">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                Incoming Customer Message
                            </p>
                            <p data-chat-incoming-text class="mt-1 text-xs leading-relaxed sm:text-sm">
                                {{ $initialScenario['incoming_message'] }}
                            </p>
                        </div>

                        {{-- Processing / Intent Pill (Step 2) --}}
                        <div
                            data-chat-processing
                            class="hidden items-center gap-2 rounded-xl border border-[#2563EB]/40 bg-[#2563EB]/15 px-3 py-2 text-[11px] font-medium text-[#93C5FD]"
                        >
                            <i data-lucide="sparkles" class="h-3.5 w-3.5 shrink-0"></i>
                            <span data-chat-processing-text>{{ $initialScenario['processing_note'] }}</span>
                        </div>

                        {{-- Automated Business Reply Bubble (Step 4) --}}
                        <div
                            data-chat-reply
                            class="ml-auto hidden max-w-[88%] rounded-2xl rounded-tr-sm border border-[#10B981]/40 bg-[#065F46]/65 p-3.5 text-emerald-50 shadow-sm transition-all duration-300"
                        >
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#6EE7B7]">
                                FlowIQ Automated Reply
                            </p>
                            <p data-chat-reply-text class="mt-1 text-xs leading-relaxed sm:text-sm">
                                {{ $initialScenario['automated_response'] }}
                            </p>
                        </div>

                        {{-- Business System Update Pill (Step 5) --}}
                        <div
                            data-chat-sync
                            class="hidden items-center justify-between gap-2 rounded-xl border border-[#10B981]/40 bg-[#10B981]/15 px-3.5 py-2.5 text-[11px] font-semibold text-[#6EE7B7]"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="check-circle-2" class="h-3.5 w-3.5 shrink-0"></i>
                                <span data-chat-sync-text>{{ $initialScenario['system_update'] }}</span>
                            </span>
                            <span class="rounded bg-[#10B981]/20 px-1.5 py-0.5 text-[10px]">Synced</span>
                        </div>

                        {{-- Ready Hint (Hidden while running/completed) --}}
                        <div
                            data-chat-ready-hint
                            class="rounded-xl border border-dashed border-slate-700 bg-slate-900/70 p-3 text-center text-xs text-slate-400"
                        >
                            Click <strong class="text-white">Start Demo</strong> above or switch scenarios to run the step-by-step workflow simulation.
                        </div>
                    </div>

                    {{-- Bottom Phone Input Bar Decoration --}}
                    <div class="flex items-center justify-between border-t border-slate-800 bg-[#0B1120] px-4 py-3 text-xs text-slate-500">
                        <span>Official WhatsApp Business Platform Flow</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#10B981]/20 text-[#34D399]">
                            <i data-lucide="send" class="h-3.5 w-3.5"></i>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Right Column (7 Cols): Animated Workflow Visualizer + Outcome Telemetry --}}
            <div class="min-w-0 space-y-5 lg:col-span-7" data-gsap-reveal>
                <x-products.workflow-visualizer :workflow="$product['workflow']" />

                {{-- Scenario Processing, Action & Outcome Summary Cards --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl p-5 flowiq-card">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[var(--accent-primary)]">
                                Business Logic &amp; Routing
                            </span>
                            <span
                                data-demo-branch-badge
                                class="rounded-full bg-[var(--bg-badge)] px-2.5 py-0.5 text-[10px] font-semibold text-[var(--accent-primary)]"
                            >
                                {{ $initialScenario['branch_badge'] }}
                            </span>
                        </div>
                        <p data-demo-processing class="mt-2.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                            {{ $initialScenario['processing_note'] }}
                        </p>
                        <p data-demo-action class="mt-2 border-t border-[var(--border-subtle)] pt-2 text-xs font-medium text-[var(--text-primary)]">
                            {{ $initialScenario['business_action'] }}
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 flowiq-card">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#059669] dark:text-[#34D399]">
                                Final Business Outcome
                            </span>
                            <span
                                data-demo-system-update
                                class="rounded-full bg-[#10B981]/10 px-2.5 py-0.5 text-[10px] font-semibold text-[#059669] dark:text-[#34D399]"
                            >
                                {{ $initialScenario['system_update'] }}
                            </span>
                        </div>
                        <p data-demo-outcome class="mt-2.5 text-sm font-medium leading-relaxed text-[var(--text-primary)]">
                            {{ $initialScenario['final_outcome'] }}
                        </p>
                        <p class="mt-2 text-[11px] text-[var(--text-secondary)]">
                            Simulated preview — tailored around your actual CRM, calendar, or order system.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
