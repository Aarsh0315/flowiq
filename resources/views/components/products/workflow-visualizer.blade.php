@props([
    'workflow' => [],
])

@php
    $steps = $workflow['steps'] ?? [];
    $branches = $workflow['branches'] ?? [];
@endphp

<div class="rounded-3xl p-5 sm:p-6 flowiq-card" data-workflow-visualizer>
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-4">
        <div>
            <p class="font-display text-xs font-bold uppercase tracking-wider text-[var(--accent-primary)]">
                Automated Execution Pipeline
            </p>
            <p class="mt-0.5 text-xs text-[var(--text-secondary)]">
                {{ $workflow['subtitle'] ?? 'Watch how each scenario progresses step by step from trigger to completed business outcome' }}
            </p>
        </div>
        <span
            data-wf-progress-pill
            class="inline-flex items-center gap-1.5 rounded-full bg-[var(--bg-badge)] px-3 py-1 text-[11px] font-semibold text-[var(--accent-primary)]"
        >
            <span class="h-1.5 w-1.5 rounded-full bg-[#10B981]"></span>
            <span data-wf-progress-text>Step 1 of {{ count($steps) }} Ready</span>
        </span>
    </div>

    {{-- 5 Sequential Workflow Stages --}}
    <ol class="mt-5 space-y-2.5" aria-label="Automated workflow stages">
        @foreach ($steps as $index => $step)
            @php
                $stepNum = (int) ($step['step'] ?? ($index + 1));
                $isFirst = $stepNum === 1;
                $isBranchStep = $stepNum === 3;
            @endphp
            <li class="relative">
                <div
                    data-wf-step="{{ $stepNum }}"
                    data-state="{{ $isFirst ? 'active' : 'idle' }}"
                    class="flex items-start gap-3.5 rounded-2xl border p-3.5 transition-all duration-300 {{ $isFirst ? 'border-[#10B981]/50 bg-[#10B981]/[0.06]' : 'border-[var(--border-subtle)] bg-[var(--bg-secondary)]/55' }}"
                >
                    <div
                        data-wf-icon-box
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-xs font-bold transition-colors duration-300 {{ $isFirst ? 'border-[#10B981] bg-[#10B981] text-white' : 'border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-secondary)]' }}"
                    >
                        <i data-lucide="{{ $step['icon'] ?? 'zap' }}" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-display text-sm font-bold text-[var(--text-primary)]">
                                <span class="mr-1 text-xs font-semibold text-[var(--text-secondary)]">0{{ $stepNum }}.</span>
                                {{ $step['title'] }}
                            </p>
                            <span
                                data-wf-step-badge
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $isFirst ? 'bg-[#10B981]/15 text-[#10B981]' : 'bg-[var(--bg-subtle)] text-[var(--text-secondary)]' }}"
                            >
                                {{ $isFirst ? 'Ready' : 'Queued' }}
                            </span>
                        </div>

                        <p class="mt-0.5 text-xs text-[var(--text-secondary)]">
                            {{ $step['subtitle'] }}
                        </p>

                        {{-- Branching Capability Paths under Step 3 --}}
                        @if ($isBranchStep && ! empty($branches))
                            <div class="mt-2.5 flex flex-wrap gap-1.5" aria-label="Supported workflow branches">
                                @foreach ($branches as $bIndex => $branch)
                                    @php $isInitialBranch = $bIndex === 0; @endphp
                                    <span
                                        data-wf-branch="{{ $branch['key'] }}"
                                        class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition-all duration-200 {{ $isInitialBranch ? 'border-[#2563EB] bg-[#2563EB]/10 text-[var(--accent-primary)]' : 'border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-secondary)]' }}"
                                    >
                                        <i data-lucide="git-branch" class="h-3 w-3"></i>
                                        <span>{{ $branch['label'] }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </li>
        @endforeach
    </ol>
</div>
