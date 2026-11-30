@props([
    'product' => [],
])

@php
    $demoUi = $product['demo_ui'] ?? 'whatsapp';
    $demoMeta = $product['demo_meta'] ?? [];
    $scenarios = $product['demo_scenarios'] ?? [];
    $initialScenario = $scenarios[0] ?? [
        'key' => 'default',
        'label' => 'Scenario 1',
        'branch_badge' => 'Branch: Primary Flow',
        'customer_name' => 'Sample User (Fictional)',
        'customer_org' => 'Sample Organization',
        'subject' => 'Fictional Simulation Item',
        'meta_pills' => [],
        'chart_bars' => [52, 68, 74, 62, 84],
        'chart_labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
        'incoming_message' => '',
        'processing_note' => '',
        'business_action' => '',
        'automated_response' => '',
        'system_update' => '',
        'final_outcome' => '',
    ];

    $heading = $demoMeta['heading'] ?? 'See how a conversation becomes a completed business action.';
    $description = $demoMeta['description'] ?? 'Select any scenario below and press Start Demo to watch how incoming requests are analyzed, routed across business rules, answered clearly, and synced with your systems.';
    $consoleTitle = $demoMeta['console_title'] ?? 'FlowIQ Simulation Console';
    $consoleFooter = $demoMeta['console_footer'] ?? 'Frontend Simulation · Fictional Example Data';
    $inputLabel = $demoMeta['input_label'] ?? 'Incoming Customer Message';
    $outputLabel = $demoMeta['output_label'] ?? 'FlowIQ Automated Output';
@endphp

<section
    id="interactive-demo"
    aria-labelledby="interactive-demo-heading"
    data-product-demo-root
    data-product-demo-mode="{{ $demoUi }}"
    class="scroll-mt-24 border-y border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    <script type="application/json" data-product-demo-config>{!! json_encode($scenarios, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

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
                    {{ $heading }}
                </h2>

                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    {{ $description }}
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

        {{-- Scenario Selector Tabs --}}
        <div
            data-gsap-reveal
            class="mt-8 flex flex-wrap items-center gap-2 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-1.5"
            role="tablist"
            aria-label="{{ $product['name'] }} simulation scenarios"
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
            {{-- Left Column (5 Cols): Product-Specific Interactive Simulation Interface --}}
            <div class="min-w-0 lg:col-span-5" data-gsap-reveal>
                @if ($demoUi === 'whatsapp')
                    {{-- Flagship Smartphone WhatsApp Mockup (Preserved from Milestone C) --}}
                    <div class="mx-auto max-w-md overflow-hidden rounded-[2rem] border-2 border-[var(--border-strong)] bg-[#0F172A] shadow-xl">
                        <div class="flex items-center justify-between bg-[#0B1120] px-5 py-2.5 text-[11px] font-medium text-slate-400">
                            <span>09:41</span>
                            <span class="h-1.5 w-14 rounded-full bg-slate-800"></span>
                            <span>Simulated Chat</span>
                        </div>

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

                        <div
                            data-demo-chat-feed
                            aria-live="polite"
                            class="min-h-[340px] space-y-3.5 bg-gradient-to-b from-[#0B1120] to-[#111827] p-5"
                        >
                            <div data-chat-incoming class="max-w-[88%] rounded-2xl rounded-tl-sm border border-slate-700/80 bg-slate-800/90 p-3.5 text-slate-100 shadow-sm transition-all duration-300">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    Incoming Customer Message
                                </p>
                                <p data-chat-incoming-text class="mt-1 text-xs leading-relaxed sm:text-sm">
                                    {{ $initialScenario['incoming_message'] }}
                                </p>
                            </div>

                            <div
                                data-chat-processing
                                class="hidden items-center gap-2 rounded-xl border border-[#2563EB]/40 bg-[#2563EB]/15 px-3 py-2 text-[11px] font-medium text-[#93C5FD]"
                            >
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 shrink-0"></i>
                                <span data-chat-processing-text>{{ $initialScenario['processing_note'] }}</span>
                            </div>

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

                            <div
                                data-chat-ready-hint
                                class="rounded-xl border border-dashed border-slate-700 bg-slate-900/70 p-3 text-center text-xs text-slate-400"
                            >
                                Click <strong class="text-white">Start Demo</strong> above or switch scenarios to run the step-by-step workflow simulation.
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-800 bg-[#0B1120] px-4 py-3 text-xs text-slate-500">
                            <span>Official WhatsApp Business Platform Flow</span>
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#10B981]/20 text-[#34D399]">
                                <i data-lucide="send" class="h-3.5 w-3.5"></i>
                            </span>
                        </div>
                    </div>
                @else
                    {{-- Domain-Specific Product Simulation Console (Voice, Chatbot, Email, CRM, Document, Appointment, E-commerce, BI, Workflow) --}}
                    <div class="overflow-hidden rounded-3xl border-2 border-[var(--border-strong)] bg-[#0F172A] shadow-xl">
                        {{-- Window Chrome Top Bar --}}
                        <div class="flex items-center justify-between border-b border-slate-800 bg-[#0B1120] px-5 py-3 text-[11px] font-medium text-slate-400">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-700"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-700"></span>
                                <span class="ml-1 font-semibold text-slate-300">{{ $consoleTitle }}</span>
                            </div>
                            <span
                                data-demo-sim-state
                                class="shrink-0 rounded-full border border-[#10B981]/40 bg-[#10B981]/15 px-2.5 py-0.5 text-[10px] font-semibold text-[#34D399]"
                            >
                                Ready
                            </span>
                        </div>

                        {{-- Domain Header Strip --}}
                        <div class="border-b border-slate-800 bg-[#111827] px-5 py-3.5">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#2563EB]/20 text-[#60A5FA]">
                                        <i data-lucide="{{ $product['icon'] ?? 'sparkles' }}" class="h-5 w-5"></i>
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
                            </div>

                            {{-- Optional Subject / Reference Line (Email, Document, E-commerce, BI, Workflow) --}}
                            @if (! empty($initialScenario['subject']))
                                <div class="mt-3 rounded-xl border border-slate-800 bg-[#0B1120]/80 px-3 py-2 text-xs text-slate-300">
                                    <span class="font-semibold text-slate-400">{{ $demoMeta['subject_prefix'] ?? 'Reference:' }}</span>
                                    <span class="ml-1 font-medium text-white" data-sim-subject>{{ $initialScenario['subject'] }}</span>
                                </div>
                            @endif

                            {{-- Voice Agent Animated Audio Waveform --}}
                            @if ($demoUi === 'voice')
                                <div
                                    data-sim-waveform
                                    aria-hidden="true"
                                    class="mt-3 flex h-11 items-center justify-center gap-1.5 rounded-xl border border-indigo-500/25 bg-[#0B1120] px-4"
                                >
                                    @for ($w = 0; $w < 18; $w++)
                                        <span
                                            data-wave-bar
                                            style="height: {{ 8 + (($w * 7) % 14) }}px;"
                                            class="w-1.5 rounded-full bg-gradient-to-t from-[#4F46E5] to-[#60A5FA] transition-all duration-300"
                                        ></span>
                                    @endfor
                                </div>
                            @endif

                            {{-- BI Sample Visual Chart Bars --}}
                            @if ($demoUi === 'bi')
                                <div class="mt-3 rounded-xl border border-slate-800 bg-[#0B1120] p-3">
                                    <div class="mb-2 flex items-center justify-between text-[10px] text-slate-400">
                                        <span>Sample Metric Trend (Fictional Dataset)</span>
                                        <span class="text-[#60A5FA]">Simulated</span>
                                    </div>
                                    <div class="grid h-20 grid-cols-5 items-end gap-2 pt-2">
                                        @foreach (($initialScenario['chart_bars'] ?? [48, 62, 74, 68, 86]) as $bIdx => $barHeight)
                                            <div data-sim-chart-bar class="flex h-full flex-col items-center justify-end gap-1">
                                                <div class="flex h-14 w-full items-end rounded-md bg-slate-800/70 p-0.5">
                                                    <div
                                                        data-bar-fill
                                                        style="height: {{ $barHeight }}%;"
                                                        class="w-full rounded-sm bg-gradient-to-t from-[#2563EB] to-[#60A5FA] transition-all duration-300"
                                                    ></div>
                                                </div>
                                                <span data-bar-label class="text-[9px] text-slate-400">
                                                    {{ $initialScenario['chart_labels'][$bIdx] ?? ('P' . ($bIdx + 1)) }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Domain Metadata Pills (Knowledge Sources, Time Slots, Pipeline Stages, Connected Apps) --}}
                            @if (! empty($initialScenario['meta_pills']))
                                <div data-sim-badge-list class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($initialScenario['meta_pills'] as $pill)
                                        <span class="rounded-lg border border-slate-700 bg-slate-800/90 px-2.5 py-1 text-[10px] font-semibold text-slate-200">
                                            {{ $pill }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Step-by-Step Interactive Feed --}}
                        <div
                            data-demo-chat-feed
                            aria-live="polite"
                            class="min-h-[300px] space-y-3.5 bg-gradient-to-b from-[#0B1120] to-[#111827] p-5"
                        >
                            {{-- Step 1 Input Card --}}
                            <div data-chat-incoming class="rounded-2xl border border-slate-700/80 bg-slate-800/90 p-3.5 text-slate-100 shadow-sm">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    {{ $inputLabel }}
                                </p>
                                <p data-chat-incoming-text class="mt-1 text-xs leading-relaxed sm:text-sm">
                                    {{ $initialScenario['incoming_message'] }}
                                </p>
                            </div>

                            {{-- Step 2 Processing Pill --}}
                            <div
                                data-chat-processing
                                class="hidden items-center gap-2 rounded-xl border border-[#2563EB]/40 bg-[#2563EB]/15 px-3 py-2.5 text-[11px] font-medium text-[#93C5FD]"
                            >
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 shrink-0"></i>
                                <span data-chat-processing-text>{{ $initialScenario['processing_note'] }}</span>
                            </div>

                            {{-- Step 4 Output / Action Card --}}
                            <div
                                data-chat-reply
                                class="hidden rounded-2xl border border-[#10B981]/40 bg-[#065F46]/60 p-3.5 text-emerald-50 shadow-sm"
                            >
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#6EE7B7]">
                                    {{ $outputLabel }}
                                </p>
                                <p data-chat-reply-text class="mt-1 text-xs leading-relaxed sm:text-sm">
                                    {{ $initialScenario['automated_response'] }}
                                </p>
                            </div>

                            {{-- Step 5 System Sync / Completion Pill --}}
                            <div
                                data-chat-sync
                                class="hidden items-center justify-between gap-2 rounded-xl border border-[#10B981]/40 bg-[#10B981]/15 px-3.5 py-2.5 text-[11px] font-semibold text-[#6EE7B7]"
                            >
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="check-circle-2" class="h-3.5 w-3.5 shrink-0"></i>
                                    <span data-chat-sync-text>{{ $initialScenario['system_update'] }}</span>
                                </span>
                                <span class="rounded bg-[#10B981]/20 px-1.5 py-0.5 text-[10px]">Completed</span>
                            </div>

                            {{-- Ready Hint --}}
                            <div
                                data-chat-ready-hint
                                class="rounded-xl border border-dashed border-slate-700 bg-slate-900/70 p-3 text-center text-xs text-slate-400"
                            >
                                Click <strong class="text-white">Start Demo</strong> above or switch scenarios to step through the simulated workflow.
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-800 bg-[#0B1120] px-4 py-3 text-[11px] text-slate-400">
                            <span>{{ $consoleFooter }}</span>
                            <span class="font-semibold text-[#60A5FA]">Preview Only</span>
                        </div>
                    </div>
                @endif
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
                            Simulated preview — tailored around your actual software stack and business rules.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
