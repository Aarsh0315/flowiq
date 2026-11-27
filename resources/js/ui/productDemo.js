/**
 * Configurable Multi-Product Interactive Demonstration & Workflow Controller (Milestones C & D).
 *
 * Supports all 10 FlowIQ product simulation modes (`whatsapp`, `voice`, `chatbot`, `email`,
 * `crm`, `document`, `appointment`, `ecommerce`, `bi`, `workflow`) with:
 *   - Incrementing `runToken` + timer queue teardown preventing overlapping animations
 *   - Accessible WAI-ARIA tabs with Left/Right/Home/End keyboard navigation
 *   - `prefers-reduced-motion` instant execution support
 *   - Strictly local fictional simulation data (zero network requests or hardware access)
 */
export function initProductDemo(prefersReducedMotion = false) {
    const root = document.querySelector('[data-product-demo-root]');
    if (!root) return;

    const compact = root.hasAttribute('data-product-demo-compact');
    const delays = compact ? [560, 1120, 1680, 2240] : [240, 500, 760, 1020];
    const configEl = root.querySelector('[data-product-demo-config]');
    if (!configEl) return;

    let scenarios = [];
    try {
        scenarios = JSON.parse(configEl.textContent || '[]');
    } catch {
        return;
    }

    if (!Array.isArray(scenarios) || scenarios.length === 0) return;

    const tabButtons = Array.from(root.querySelectorAll('[data-demo-scenario]'));
    const stagePanel = root.querySelector('#demo-stage-panel');
    const startBtn = root.querySelector('[data-demo-start]');
    const startLabel = root.querySelector('[data-demo-start-label]');
    const resetBtn = root.querySelector('[data-demo-reset]');

    // Primary simulation interface elements
    const customerNameEl = root.querySelector('[data-demo-customer-name]');
    const customerOrgEl = root.querySelector('[data-demo-customer-org]');
    const simSubjectEl = root.querySelector('[data-sim-subject]');
    const simBadgeListEl = root.querySelector('[data-sim-badge-list]');
    const simWaveformEl = root.querySelector('[data-sim-waveform]');
    const simChartBars = Array.from(root.querySelectorAll('[data-sim-chart-bar]'));
    const simStateEl = root.querySelector('[data-demo-sim-state]');
    const incomingTextEl = root.querySelector('[data-chat-incoming-text]');
    const processingPill = root.querySelector('[data-chat-processing]');
    const processingTextEl = root.querySelector('[data-chat-processing-text]');
    const replyBubble = root.querySelector('[data-chat-reply]');
    const replyTextEl = root.querySelector('[data-chat-reply-text]');
    const syncPill = root.querySelector('[data-chat-sync]');
    const syncTextEl = root.querySelector('[data-chat-sync-text]');
    const readyHint = root.querySelector('[data-chat-ready-hint]');

    // Workflow & outcome elements
    const stepNodes = Array.from(root.querySelectorAll('[data-wf-step]'));
    const branchPills = Array.from(root.querySelectorAll('[data-wf-branch]'));
    const wfProgressText = root.querySelector('[data-wf-progress-text]');
    const branchBadgeEl = root.querySelector('[data-demo-branch-badge]');
    const demoProcessingEl = root.querySelector('[data-demo-processing]');
    const demoActionEl = root.querySelector('[data-demo-action]');
    const demoSystemUpdateEl = root.querySelector('[data-demo-system-update]');
    const demoOutcomeEl = root.querySelector('[data-demo-outcome]');

    let activeIndex = 0;
    let runToken = 0;
    let pendingTimers = [];

    const clearPendingTimers = () => {
        pendingTimers.forEach((id) => window.clearTimeout(id));
        pendingTimers = [];
    };

    const scheduleStep = (token, delayMs, fn) => {
        const timerId = window.setTimeout(() => {
            if (token !== runToken) return;
            fn();
        }, delayMs);
        pendingTimers.push(timerId);
    };

    const setWaveformActive = (active) => {
        if (!simWaveformEl) return;
        const bars = Array.from(simWaveformEl.querySelectorAll('[data-wave-bar]'));
        bars.forEach((bar, i) => {
            if (active && !prefersReducedMotion) {
                bar.classList.add('animate-pulse');
                bar.style.height = `${16 + ((i * 11) % 24)}px`;
            } else {
                bar.classList.remove('animate-pulse');
                bar.style.height = `${8 + ((i * 7) % 14)}px`;
            }
        });
    };

    const updateTabAppearance = (selectedIndex) => {
        const activeScenario = scenarios[selectedIndex];
        tabButtons.forEach((btn, idx) => {
            const isSelected = idx === selectedIndex;
            btn.setAttribute('aria-selected', String(isSelected));
            btn.setAttribute('tabindex', isSelected ? '0' : '-1');
            btn.className = isSelected
                ? 'rounded-xl px-4 py-2.5 text-xs font-semibold transition-all duration-200 sm:text-sm bg-[var(--accent-primary)] text-white shadow-sm'
                : 'rounded-xl px-4 py-2.5 text-xs font-semibold transition-all duration-200 sm:text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]';
        });

        if (stagePanel && activeScenario) {
            stagePanel.setAttribute('aria-labelledby', `demo-tab-${activeScenario.key}`);
        }
    };

    const highlightBranch = (branchKey, emphasized = false) => {
        branchPills.forEach((pill) => {
            const matches = pill.getAttribute('data-wf-branch') === branchKey;
            if (matches) {
                pill.className = emphasized
                    ? 'inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition-all duration-200 border-[#10B981] bg-[#10B981]/15 text-[#059669] dark:text-[#34D399]'
                    : 'inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition-all duration-200 border-[#2563EB] bg-[#2563EB]/10 text-[var(--accent-primary)]';
            } else {
                pill.className =
                    'inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition-all duration-200 border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-secondary)]';
            }
        });
    };

    const applyWorkflowSteps = (activeStep, mode = 'running') => {
        const total = stepNodes.length || 5;

        stepNodes.forEach((node) => {
            const num = Number(node.getAttribute('data-wf-step'));
            const iconBox = node.querySelector('[data-wf-icon-box]');
            const badge = node.querySelector('[data-wf-step-badge]');

            let state = 'idle';
            if (mode === 'completed' || num < activeStep) {
                state = 'completed';
            } else if (num === activeStep) {
                state = mode === 'ready' ? 'ready' : 'active';
            }

            node.setAttribute('data-state', state);
            if (compact) {
                if (state === 'active') node.setAttribute('aria-current', 'step');
                else node.removeAttribute('aria-current');
                return;
            }

            if (state === 'completed') {
                node.className =
                    'flex items-start gap-3.5 rounded-2xl border p-3.5 transition-all duration-300 border-[#10B981]/45 bg-[#10B981]/[0.07]';
                if (iconBox) {
                    iconBox.className =
                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-xs font-bold transition-colors duration-300 border-[#10B981] bg-[#10B981] text-white';
                }
                if (badge) {
                    badge.textContent = 'Completed';
                    badge.className = 'rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#10B981]/15 text-[#059669] dark:text-[#34D399]';
                }
            } else if (state === 'active') {
                node.className =
                    'flex items-start gap-3.5 rounded-2xl border p-3.5 transition-all duration-300 border-[#2563EB] bg-[#2563EB]/[0.07] shadow-sm';
                if (iconBox) {
                    iconBox.className =
                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-xs font-bold transition-colors duration-300 border-[#2563EB] bg-[#2563EB] text-white';
                }
                if (badge) {
                    badge.textContent = 'Running';
                    badge.className = 'rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#2563EB]/15 text-[var(--accent-primary)]';
                }
            } else if (state === 'ready') {
                node.className =
                    'flex items-start gap-3.5 rounded-2xl border p-3.5 transition-all duration-300 border-[#10B981]/50 bg-[#10B981]/[0.06]';
                if (iconBox) {
                    iconBox.className =
                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-xs font-bold transition-colors duration-300 border-[#10B981] bg-[#10B981] text-white';
                }
                if (badge) {
                    badge.textContent = 'Ready';
                    badge.className = 'rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#10B981]/15 text-[#10B981]';
                }
            } else {
                node.className =
                    'flex items-start gap-3.5 rounded-2xl border p-3.5 transition-all duration-300 border-[var(--border-subtle)] bg-[var(--bg-secondary)]/55';
                if (iconBox) {
                    iconBox.className =
                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-xs font-bold transition-colors duration-300 border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-secondary)]';
                }
                if (badge) {
                    badge.textContent = 'Queued';
                    badge.className = 'rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[var(--bg-subtle)] text-[var(--text-secondary)]';
                }
            }
        });

        if (wfProgressText) {
            if (mode === 'completed') {
                wfProgressText.textContent = `All ${total} Steps Completed`;
            } else if (mode === 'ready') {
                wfProgressText.textContent = `Step 1 of ${total} Ready`;
            } else {
                wfProgressText.textContent = `Step ${activeStep} of ${total} Active`;
            }
        }
    };

    const populateScenarioText = (scenario) => {
        if (!scenario) return;
        if (customerNameEl) customerNameEl.textContent = scenario.customer_name || '';
        if (customerOrgEl) customerOrgEl.textContent = scenario.customer_org || '';
        if (simSubjectEl && scenario.subject) simSubjectEl.textContent = scenario.subject;
        if (incomingTextEl) incomingTextEl.textContent = scenario.incoming_message || '';
        if (processingTextEl) processingTextEl.textContent = scenario.processing_note || '';
        if (replyTextEl) replyTextEl.textContent = scenario.automated_response || '';
        if (syncTextEl) syncTextEl.textContent = scenario.system_update || '';
        if (branchBadgeEl) branchBadgeEl.textContent = scenario.branch_badge || '';
        if (demoProcessingEl) demoProcessingEl.textContent = scenario.processing_note || '';
        if (demoActionEl) demoActionEl.textContent = scenario.business_action || '';
        if (demoSystemUpdateEl) demoSystemUpdateEl.textContent = scenario.system_update || '';
        if (demoOutcomeEl) demoOutcomeEl.textContent = scenario.final_outcome || '';

        if (simBadgeListEl && Array.isArray(scenario.meta_pills)) {
            simBadgeListEl.innerHTML = '';
            scenario.meta_pills.forEach((pillText) => {
                const span = document.createElement('span');
                span.className =
                    'rounded-lg border border-slate-700 bg-slate-800/90 px-2.5 py-1 text-[10px] font-semibold text-slate-200';
                span.textContent = pillText;
                simBadgeListEl.appendChild(span);
            });
        }

        if (simChartBars.length > 0 && Array.isArray(scenario.chart_bars)) {
            simChartBars.forEach((barEl, idx) => {
                const pct = scenario.chart_bars[idx] ?? 50;
                const fill = barEl.querySelector('[data-bar-fill]');
                const label = barEl.querySelector('[data-bar-label]');
                if (fill) fill.style.height = `${Math.max(18, Math.min(96, Number(pct)))}%`;
                if (label && Array.isArray(scenario.chart_labels) && scenario.chart_labels[idx]) {
                    label.textContent = scenario.chart_labels[idx];
                }
            });
        }
    };

    const setChatVisibility = ({ showProcessing, showReply, showSync, showHint }) => {
        if (processingPill) {
            processingPill.classList.toggle('hidden', !showProcessing);
            processingPill.classList.toggle('flex', showProcessing);
        }
        if (replyBubble) {
            replyBubble.classList.toggle('hidden', !showReply);
        }
        if (syncPill) {
            syncPill.classList.toggle('hidden', !showSync);
            syncPill.classList.toggle('flex', showSync);
        }
        if (readyHint) {
            readyHint.classList.toggle('hidden', !showHint);
        }
    };

    const resetToReady = () => {
        runToken += 1;
        clearPendingTimers();
        setWaveformActive(false);

        const scenario = scenarios[activeIndex];
        updateTabAppearance(activeIndex);
        populateScenarioText(scenario);
        highlightBranch(scenario.key, false);
        applyWorkflowSteps(1, 'ready');
        setChatVisibility({
            showProcessing: false,
            showReply: false,
            showSync: false,
            showHint: true,
        });

        if (simStateEl) {
            simStateEl.textContent = 'Ready';
        }
        if (startLabel) {
            startLabel.textContent = compact ? 'Start preview' : 'Start Demo';
        }
        if (compact) {
            startBtn.disabled = false;
            startBtn.removeAttribute('aria-disabled');
        }
    };

    const runActiveScenario = () => {
        if (compact && startBtn.getAttribute('aria-disabled') === 'true') return;
        const token = ++runToken;
        clearPendingTimers();

        const scenario = scenarios[activeIndex];
        const totalSteps = stepNodes.length || 5;
        updateTabAppearance(activeIndex);
        populateScenarioText(scenario);

        if (prefersReducedMotion) {
            setWaveformActive(false);
            highlightBranch(scenario.key, true);
            applyWorkflowSteps(totalSteps, 'completed');
            setChatVisibility({
                showProcessing: true,
                showReply: true,
                showSync: true,
                showHint: false,
            });
            if (simStateEl) simStateEl.textContent = 'Completed';
            if (startLabel) startLabel.textContent = compact ? 'Replay' : 'Replay Demo';
            return;
        }

        // Step 1: Trigger / Input received
        setWaveformActive(true);
        highlightBranch(scenario.key, false);
        applyWorkflowSteps(1, 'running');
        setChatVisibility({
            showProcessing: false,
            showReply: false,
            showSync: false,
            showHint: false,
        });
        if (simStateEl) simStateEl.textContent = 'Simulating...';
        if (startLabel) startLabel.textContent = compact ? 'Playing preview' : 'Replay Demo';
        if (compact) startBtn.setAttribute('aria-disabled', 'true');

        // Step 2: Intelligent Processing / Validation
        scheduleStep(token, delays[0], () => {
            applyWorkflowSteps(2, 'running');
            setChatVisibility({
                showProcessing: true,
                showReply: false,
                showSync: false,
                showHint: false,
            });
        });

        // Step 3: Branching Decision / Action
        scheduleStep(token, delays[1], () => {
            highlightBranch(scenario.key, true);
            applyWorkflowSteps(3, 'running');
        });

        // Step 4: Output / Draft / Reply Prepared
        scheduleStep(token, delays[2], () => {
            applyWorkflowSteps(4, 'running');
            setChatVisibility({
                showProcessing: true,
                showReply: true,
                showSync: false,
                showHint: false,
            });
        });

        // Step 5: System Sync & Completion
        scheduleStep(token, delays[3], () => {
            setWaveformActive(false);
            applyWorkflowSteps(totalSteps, 'completed');
            setChatVisibility({
                showProcessing: true,
                showReply: true,
                showSync: true,
                showHint: false,
            });
            if (simStateEl) simStateEl.textContent = 'Completed';
            if (compact) {
                startBtn.removeAttribute('aria-disabled');
                if (startLabel) startLabel.textContent = 'Replay';
            }
        });
    };

    // Bind Scenario Tabs (Click + Keyboard Arrow/Home/End)
    tabButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            activeIndex = idx;
            runActiveScenario();
        });

        btn.addEventListener('keydown', (event) => {
            let nextIdx = null;
            if (event.key === 'ArrowRight') {
                nextIdx = (idx + 1) % tabButtons.length;
            } else if (event.key === 'ArrowLeft') {
                nextIdx = (idx - 1 + tabButtons.length) % tabButtons.length;
            } else if (event.key === 'Home') {
                nextIdx = 0;
            } else if (event.key === 'End') {
                nextIdx = tabButtons.length - 1;
            }

            if (nextIdx !== null) {
                event.preventDefault();
                activeIndex = nextIdx;
                tabButtons[nextIdx].focus();
                runActiveScenario();
            }
        });
    });

    if (startBtn) {
        startBtn.addEventListener('click', () => {
            runActiveScenario();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            resetToReady();
        });
    }
    if (compact) {
        resetToReady();
        resetBtn.disabled = false;
    }
}
