@props([
    'automationLab' => [],
])

@php
    $businessSteps = $automationLab['business_steps'] ?? [];
    $nodes = $automationLab['nodes'] ?? [];
    $firstNode = $nodes[0] ?? [];
@endphp

<section
    id="automation-lab"
    aria-labelledby="automation-lab-heading"
    class="border-t border-[var(--border-subtle)] bg-[var(--bg-secondary)] py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Heading --}}
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-gsap-reveal>
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-[var(--accent-primary)]">
                    Interactive Workflow Demonstration
                </p>
                <h2
                    id="automation-lab-heading"
                    class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl"
                >
                    See how an automated workflow handles a customer request.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[var(--text-secondary)]">
                    Run a quick simulation to watch how an incoming enquiry is organized, routed to your CRM, and followed up automatically.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-3.5 py-1.5 text-xs font-medium text-[var(--text-secondary)]">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[var(--accent-primary)]"></i>
                <span>Interactive Simulation · Fictional Example Data</span>
            </div>
        </div>

        {{-- Interactive Demonstration Card --}}
        <div
            data-automation-lab
            data-gsap-reveal
            class="mt-10 overflow-hidden rounded-3xl flowiq-card"
        >
            <script type="application/json" data-automation-lab-config>
                {!! json_encode($automationLab, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>

            {{-- Simple Control Header --}}
            <div class="flex flex-col justify-between gap-4 border-b border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-6 py-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-2.5">
                    <span data-lab-status-dot class="h-2.5 w-2.5 rounded-full bg-[var(--accent-primary)]"></span>
                    <span data-lab-status-text class="text-sm font-semibold text-[var(--text-primary)]">
                        Ready to run demonstration
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        data-lab-start
                        class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold flowiq-btn-primary"
                    >
                        <i data-lucide="play" class="h-4 w-4"></i>
                        <span data-lab-start-label>Start Demo</span>
                    </button>

                    <button
                        type="button"
                        data-lab-reset
                        class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-sm font-medium flowiq-btn-secondary"
                    >
                        <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            {{-- Progress Bar --}}
            <div class="relative h-1.5 w-full bg-[var(--bg-subtle)]">
                <div
                    data-lab-progress-bar
                    class="h-full bg-[var(--accent-primary)] transition-all duration-300"
                    style="width: 25%;"
                    role="progressbar"
                    aria-valuenow="25"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Workflow demonstration progress"
                ></div>
            </div>

            {{-- Public-Facing 4-Step Business Workflow --}}
            <div class="p-6 sm:p-8">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($businessSteps as $index => $bStep)
                        @php
                            $isFirst = $index === 0;
                        @endphp
                        <div
                            data-lab-business-step="{{ $bStep['step'] }}"
                            class="flex flex-col justify-between rounded-2xl border {{ $isFirst ? 'border-[var(--accent-primary)] bg-[var(--bg-badge)]/40' : 'border-[var(--border-subtle)] bg-[var(--bg-elevated)]' }} p-5 transition-all duration-200"
                        >
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[var(--bg-badge)] text-[var(--accent-primary)]">
                                        <i data-lucide="{{ $bStep['icon'] }}" class="h-4 w-4"></i>
                                    </span>
                                    <span
                                        data-lab-business-badge="{{ $bStep['step'] }}"
                                        class="rounded-full bg-[var(--bg-subtle)] px-2.5 py-0.5 text-xs font-medium text-[var(--text-secondary)]"
                                    >
                                        {{ $isFirst ? 'Ready' : 'Step ' . $bStep['step'] }}
                                    </span>
                                </div>

                                <h3 class="mt-4 font-display text-base font-bold text-[var(--text-primary)]">
                                    {{ $bStep['title'] }}
                                </h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                                    {{ $bStep['description'] }}
                                </p>
                            </div>

                            <div class="mt-4 border-t border-[var(--border-subtle)] pt-3">
                                <p class="text-xs font-medium text-[var(--accent-primary)]">
                                    {{ $bStep['outcome'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Expandable Advanced Technical View (Preserves 6-Node Engine, Failure Mode & JSON Payloads) --}}
                <details data-lab-advanced class="group mt-6 rounded-2xl border border-[var(--border-subtle)] bg-[var(--bg-secondary)]">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-3.5 text-xs font-semibold text-[var(--text-secondary)] hover:text-[var(--text-primary)]">
                        <span class="flex items-center gap-2">
                            <i data-lucide="terminal" class="h-4 w-4 text-[var(--accent-primary)]"></i>
                            <span>Advanced View: Inspect 6-Stage Pipeline, Failure Guardrail &amp; Simulated Payloads</span>
                        </span>
                        <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open:rotate-180"></i>
                    </summary>

                    <div class="border-t border-[var(--border-subtle)] p-5 space-y-5">
                        {{-- Scenario Switcher --}}
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="inline-flex rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-1" role="group" aria-label="Select Simulation Scenario">
                                <button
                                    type="button"
                                    data-lab-scenario="success"
                                    aria-pressed="true"
                                    class="rounded-lg bg-[var(--bg-badge)] px-3 py-1.5 text-xs font-semibold text-[var(--accent-primary)] transition-colors"
                                >
                                    Standard Success Flow
                                </button>
                                <button
                                    type="button"
                                    data-lab-scenario="failure"
                                    aria-pressed="false"
                                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]"
                                >
                                    Validation Failure Guardrail
                                </button>
                            </div>

                            <span class="text-xs text-[var(--text-secondary)]">
                                Select any technical node below to inspect simulated JSON payloads:
                            </span>
                        </div>

                        {{-- 6 Technical Nodes --}}
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-6" role="tablist" aria-label="Technical pipeline nodes">
                            @foreach ($nodes as $index => $node)
                                @php $isFirst = $index === 0; @endphp
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                                    data-lab-node="{{ $node['step'] }}"
                                    class="flex flex-col justify-between rounded-xl border {{ $isFirst ? 'border-[var(--accent-primary)] bg-[var(--bg-badge)]/40' : 'border-[var(--border-subtle)] bg-[var(--bg-elevated)]' }} p-3 text-left transition-colors"
                                >
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="text-xs font-bold text-[var(--accent-primary)]">0{{ $node['step'] }}</span>
                                        <span
                                            data-lab-node-badge="{{ $node['step'] }}"
                                            class="rounded px-1.5 py-0.5 text-[11px] font-medium bg-[var(--bg-subtle)] text-[var(--text-secondary)]"
                                        >
                                            {{ $isFirst ? 'Active' : 'Idle' }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-xs font-semibold text-[var(--text-primary)]">{{ $node['title'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-[var(--text-secondary)]">{{ $node['latency'] }}</p>
                                </button>
                            @endforeach
                        </div>

                        {{-- Technical Inspector & JSON Panes --}}
                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                            <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4 lg:col-span-4">
                                <div class="flex items-center justify-between">
                                    <span data-lab-detail-step class="text-xs font-semibold text-[var(--accent-primary)]">
                                        Stage 01 · Customer Enquiry
                                    </span>
                                    <span data-lab-detail-latency class="text-xs text-[var(--text-secondary)]">
                                        {{ $firstNode['latency'] ?? '45 ms' }}
                                    </span>
                                </div>
                                <h4 data-lab-detail-title class="mt-2 font-display text-sm font-bold text-[var(--text-primary)]">
                                    {{ $firstNode['title'] ?? '' }} — {{ $firstNode['subtitle'] ?? '' }}
                                </h4>
                                <p data-lab-detail-summary class="mt-1 text-xs text-[var(--text-secondary)]">
                                    {{ $firstNode['summary'] ?? '' }}
                                </p>
                                <ul
                                    data-lab-log
                                    class="mt-3 max-h-28 space-y-1 overflow-y-auto rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-secondary)] p-2.5 font-mono text-[11px] text-[var(--text-secondary)]"
                                >
                                    <li>[READY] Simulation initialized with fictional dataset.</li>
                                </ul>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-8">
                                <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4">
                                    <span class="text-xs font-semibold text-[var(--text-primary)]">Simulated Input JSON</span>
                                    <pre
                                        data-lab-input-json
                                        class="mt-2 overflow-x-auto rounded-lg bg-[var(--bg-secondary)] p-3 font-mono text-[11px] text-[var(--text-primary)]"
                                    >{{ json_encode($firstNode['input_payload'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                </div>

                                <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-semibold text-[var(--text-primary)]">Simulated Output JSON</span>
                                        <span
                                            data-lab-output-badge
                                            class="rounded bg-emerald-500/15 px-2 py-0.5 font-mono text-[11px] font-semibold text-emerald-600 dark:text-emerald-400"
                                        >
                                            200 OK
                                        </span>
                                    </div>
                                    <pre
                                        data-lab-output-json
                                        class="mt-2 overflow-x-auto rounded-lg bg-[var(--bg-secondary)] p-3 font-mono text-[11px] text-[var(--text-primary)]"
                                    >{{ json_encode($firstNode['output_payload'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>
