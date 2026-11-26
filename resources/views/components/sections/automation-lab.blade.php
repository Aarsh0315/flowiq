@props([
    'automationLab' => [],
])

@php
    $nodes = $automationLab['nodes'] ?? [];
    $firstNode = $nodes[0] ?? [];
@endphp

<section
    id="automation-lab"
    aria-labelledby="automation-lab-heading"
    class="relative border-t border-[var(--border-subtle)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold flowiq-badge">
                    <i data-lucide="terminal" class="h-3.5 w-3.5"></i>
                    <span>Section 05 · FlowIQ Automation Lab</span>
                </div>
                <h2
                    id="automation-lab-heading"
                    class="mt-4 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    Interactive Workflow Execution Simulator.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Inspect how a business enquiry traverses an event-driven automation pipeline—from inbound webhook capture and AI classification to schema validation, CRM persistence, and follow-up scheduling.
                </p>
            </div>

            {{-- Simulation Notice Badge --}}
            <div class="inline-flex items-center gap-2 rounded-xl border border-amber-500/30 bg-amber-500/10 px-3.5 py-2 text-xs font-medium text-amber-300">
                <i data-lucide="info" class="h-4 w-4 shrink-0"></i>
                <span>Interactive Simulation · Fictional Example Data Only</span>
            </div>
        </div>

        {{-- Main Automation Lab Workbench --}}
        <div
            data-automation-lab
            data-gsap-reveal
            class="mt-10 overflow-hidden rounded-3xl flowiq-glass-panel"
        >
            {{-- Embedded JSON dataset for frontend simulation controller --}}
            <script type="application/json" data-automation-lab-config>
                {!! json_encode($automationLab, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>

            {{-- Top Control Bar: Scenario Selector, Start/Reset Controls & Progress Status --}}
            <div class="flex flex-col justify-between gap-4 border-b border-[var(--border-subtle)] bg-[var(--bg-surface)]/80 px-5 py-4 lg:flex-row lg:items-center">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)]">
                        Simulation Mode:
                    </span>

                    <div class="inline-flex rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] p-1" role="group" aria-label="Select Simulation Scenario">
                        <button
                            type="button"
                            data-lab-scenario="success"
                            aria-pressed="true"
                            class="rounded-lg bg-[#22D3EE]/15 px-3 py-1.5 text-xs font-semibold text-[var(--accent-cyan)] transition-colors"
                        >
                            Standard Success Flow
                        </button>
                        <button
                            type="button"
                            data-lab-scenario="failure"
                            aria-pressed="false"
                            class="rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                        >
                            Validation Failure State
                        </button>
                    </div>
                </div>

                {{-- Action Buttons & Status Pill --}}
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] px-3 py-1.5">
                        <span data-lab-status-dot class="h-2 w-2 rounded-full bg-[#22D3EE]"></span>
                        <span class="font-mono text-[11px] font-semibold text-[var(--text-primary)]" data-lab-status-text>
                            READY · STEP 1 OF 6 SELECTED
                        </span>
                    </div>

                    <button
                        type="button"
                        data-lab-start
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-semibold flowiq-btn-primary"
                    >
                        <i data-lucide="play" class="h-3.5 w-3.5"></i>
                        <span data-lab-start-label>Start Simulation</span>
                    </button>

                    <button
                        type="button"
                        data-lab-reset
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold flowiq-btn-secondary"
                    >
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            {{-- Progress Bar Track --}}
            <div class="relative h-1.5 w-full bg-[var(--bg-canvas)]">
                <div
                    data-lab-progress-bar
                    class="h-full bg-gradient-to-r from-[#22D3EE] to-[#818CF8] transition-all duration-300"
                    style="width: 16%;"
                    role="progressbar"
                    aria-valuenow="16"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Workflow simulation execution progress"
                ></div>
            </div>

            {{-- 6-Node Interactive Pipeline Graph --}}
            <div class="p-5 sm:p-6 lg:p-8">
                <div
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6"
                    role="tablist"
                    aria-label="Automation pipeline nodes"
                >
                    @foreach ($nodes as $index => $node)
                        @php
                            $isFirst = $index === 0;
                        @endphp
                        <div class="relative flex flex-col">
                            <button
                                type="button"
                                role="tab"
                                id="lab-node-tab-{{ $node['step'] }}"
                                aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                                aria-controls="lab-node-inspector"
                                data-lab-node="{{ $node['step'] }}"
                                class="group relative flex h-full w-full flex-col justify-between rounded-2xl border {{ $isFirst ? 'border-[#22D3EE] bg-[#22D3EE]/10' : 'border-[var(--border-subtle)] bg-[var(--bg-surface)]/80' }} p-4 text-left transition-all duration-200 hover:border-[var(--border-accent)]"
                            >
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-[11px] font-bold text-[var(--accent-cyan)]">
                                            0{{ $node['step'] }}
                                        </span>
                                        <span
                                            data-lab-node-badge="{{ $node['step'] }}"
                                            class="rounded-md border border-[var(--border-subtle)] bg-[var(--bg-chip)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]"
                                        >
                                            {{ $isFirst ? 'Active' : 'Idle' }}
                                        </span>
                                    </div>

                                    <div class="mt-3 flex h-9 w-9 items-center justify-center rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] text-[var(--accent-cyan)]">
                                        <i data-lucide="{{ $node['icon'] }}" class="h-4 w-4"></i>
                                    </div>

                                    <h3 class="mt-3 font-display text-sm font-bold text-[var(--text-primary)]">
                                        {{ $node['title'] }}
                                    </h3>
                                    <p class="mt-0.5 text-[11px] text-[var(--text-secondary)]">
                                        {{ $node['subtitle'] }}
                                    </p>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-[var(--border-subtle)] pt-2.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                    <span>Sim Latency</span>
                                    <span class="text-[var(--text-primary)]">{{ $node['latency'] }}</span>
                                </div>
                            </button>
                        </div>
                    @endforeach
                </div>

                {{-- Dual-Pane Node Details & Simulated Payload Inspector --}}
                <div
                    id="lab-node-inspector"
                    role="tabpanel"
                    aria-live="polite"
                    class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12"
                >
                    {{-- Left Pane: Active Node Details & Execution Stream (5 Cols) --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/90 p-5 lg:col-span-5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span
                                    data-lab-detail-step
                                    class="rounded-full px-2.5 py-0.5 font-mono text-xs font-semibold flowiq-badge"
                                >
                                    Stage 01 · Customer Enquiry
                                </span>
                                <span
                                    data-lab-detail-latency
                                    class="font-mono text-xs text-[var(--text-secondary)]"
                                >
                                    Simulated Latency: {{ $firstNode['latency'] ?? '45 ms' }}
                                </span>
                            </div>

                            <h4
                                data-lab-detail-title
                                class="mt-3 font-display text-lg font-bold text-[var(--text-primary)]"
                            >
                                {{ $firstNode['title'] ?? 'Customer Enquiry' }} — {{ $firstNode['subtitle'] ?? '' }}
                            </h4>

                            <p
                                data-lab-detail-summary
                                class="mt-2 text-xs leading-relaxed text-[var(--text-secondary)]"
                            >
                                {{ $firstNode['summary'] ?? '' }}
                            </p>
                        </div>

                        {{-- Step-by-Step Execution Log Console --}}
                        <div class="mt-5 border-t border-[var(--border-subtle)] pt-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[var(--text-secondary)]">
                                    Simulated Execution Log
                                </span>
                                <span class="font-mono text-[10px] text-[var(--accent-cyan)]">
                                    Fictional Sandbox
                                </span>
                            </div>
                            <ul
                                data-lab-log
                                class="mt-2.5 max-h-36 space-y-1.5 overflow-y-auto rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-canvas)] p-3 font-mono text-[11px] text-[var(--text-secondary)]"
                            >
                                <li class="text-[var(--accent-cyan)]">[READY] FlowIQ Automation Lab initialized with fictional dataset.</li>
                                <li>[INFO] Click "Start Simulation" or select any node (01–06) to inspect payload state.</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Right Pane: Simulated Input & Output JSON Payloads (7 Cols) --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-7">
                        {{-- Simulated Input Payload --}}
                        <div class="flex flex-col rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/90 p-4">
                            <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-2.5">
                                <span class="font-mono text-xs font-semibold text-[var(--accent-cyan)]">
                                    INBOUND PAYLOAD (SIMULATED)
                                </span>
                                <span class="rounded bg-[var(--bg-chip)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--text-secondary)]">
                                    JSON
                                </span>
                            </div>
                            <pre
                                data-lab-input-json
                                class="mt-3 flex-1 overflow-x-auto rounded-xl bg-[var(--bg-canvas)] p-3.5 font-mono text-[11px] leading-relaxed text-[var(--text-primary)]"
                            >{{ json_encode($firstNode['input_payload'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>

                        {{-- Simulated Output Payload --}}
                        <div class="flex flex-col rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-surface)]/90 p-4">
                            <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-2.5">
                                <span
                                    data-lab-output-heading
                                    class="font-mono text-xs font-semibold text-[var(--accent-violet)]"
                                >
                                    STAGE OUTPUT (SIMULATED)
                                </span>
                                <span
                                    data-lab-output-badge
                                    class="rounded bg-emerald-500/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-emerald-400"
                                >
                                    200 OK
                                </span>
                            </div>
                            <pre
                                data-lab-output-json
                                class="mt-3 flex-1 overflow-x-auto rounded-xl bg-[var(--bg-canvas)] p-3.5 font-mono text-[11px] leading-relaxed text-[var(--text-primary)]"
                            >{{ json_encode($firstNode['output_payload'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
