/**
 * Section 05 — FlowIQ Automation Lab Interactive Frontend Simulator.
 *
 * Simulates a 6-stage automation pipeline:
 *   01 Customer Enquiry -> 02 AI Processing -> 03 Data Validation -> 04 CRM Update -> 05 Notification -> 06 Follow-up
 *
 * Supports:
 *   - Standard Success Flow (all 6 stages complete)
 *   - Simulated Validation Failure State (halted at Stage 03 Data Validation)
 *   - Interactive node selection & keyboard navigation (ArrowLeft / ArrowRight / Home / End)
 *   - Step-by-step execution status, progress bar, live log stream, and simulated JSON input/output inspector
 *   - Respects prefers-reduced-motion
 */
export function initAutomationLab() {
    const labRoot = document.querySelector('[data-automation-lab]');
    if (!labRoot) return;

    const configScript = labRoot.querySelector('[data-automation-lab-config]');
    if (!configScript) return;

    let config = {};
    try {
        config = JSON.parse(configScript.textContent || '{}');
    } catch {
        return;
    }

    const nodes = Array.isArray(config.nodes) ? config.nodes : [];
    if (nodes.length === 0) return;

    const nodeButtons = Array.from(labRoot.querySelectorAll('[data-lab-node]'));
    const scenarioButtons = Array.from(labRoot.querySelectorAll('[data-lab-scenario]'));
    const startBtn = labRoot.querySelector('[data-lab-start]');
    const startLabel = labRoot.querySelector('[data-lab-start-label]');
    const resetBtn = labRoot.querySelector('[data-lab-reset]');
    const progressBar = labRoot.querySelector('[data-lab-progress-bar]');
    const statusDot = labRoot.querySelector('[data-lab-status-dot]');
    const statusText = labRoot.querySelector('[data-lab-status-text]');

    const detailStepEl = labRoot.querySelector('[data-lab-detail-step]');
    const detailLatencyEl = labRoot.querySelector('[data-lab-detail-latency]');
    const detailTitleEl = labRoot.querySelector('[data-lab-detail-title]');
    const detailSummaryEl = labRoot.querySelector('[data-lab-detail-summary]');
    const logListEl = labRoot.querySelector('[data-lab-log]');
    const inputJsonEl = labRoot.querySelector('[data-lab-input-json]');
    const outputJsonEl = labRoot.querySelector('[data-lab-output-json]');
    const outputBadgeEl = labRoot.querySelector('[data-lab-output-badge]');

    let activeScenario = 'success'; // 'success' | 'failure'
    let selectedStep = 1;
    let isSimulating = false;
    let timers = [];

    const clearTimers = () => {
        timers.forEach((t) => window.clearTimeout(t));
        timers = [];
    };

    const appendLog = (message, tone = 'default') => {
        if (!logListEl) return;
        const li = document.createElement('li');
        if (tone === 'cyan') li.className = 'text-[var(--accent-cyan)]';
        else if (tone === 'emerald') li.className = 'text-emerald-400';
        else if (tone === 'amber') li.className = 'text-amber-300 font-semibold';
        else if (tone === 'rose') li.className = 'text-rose-400 font-semibold';

        li.textContent = message;
        logListEl.appendChild(li);
        logListEl.scrollTop = logListEl.scrollHeight;
    };

    const setNodeBadgeState = (stepNum, stateLabel, stateTone = 'idle') => {
        const badge = labRoot.querySelector(`[data-lab-node-badge="${stepNum}"]`);
        const btn = labRoot.querySelector(`[data-lab-node="${stepNum}"]`);
        if (!badge || !btn) return;

        badge.textContent = stateLabel;
        badge.className = 'rounded-md border px-1.5 py-0.5 font-mono text-[10px] ';

        if (stateTone === 'verified') {
            badge.className += 'border-emerald-500/40 bg-emerald-500/15 text-emerald-400';
        } else if (stateTone === 'running') {
            badge.className += 'border-[#22D3EE] bg-[#22D3EE]/20 text-[var(--accent-cyan)]';
        } else if (stateTone === 'failed') {
            badge.className += 'border-rose-500/40 bg-rose-500/15 text-rose-400';
        } else if (stateTone === 'skipped') {
            badge.className += 'border-amber-500/30 bg-amber-500/10 text-amber-300';
        } else {
            badge.className += 'border-[var(--border-subtle)] bg-[var(--bg-chip)] text-[var(--text-secondary)]';
        }
    };

    const updateProgress = (percent) => {
        if (!progressBar) return;
        const clamped = Math.max(0, Math.min(100, Math.round(percent)));
        progressBar.style.width = `${clamped}%`;
        progressBar.setAttribute('aria-valuenow', String(clamped));
    };

    const selectNode = (stepNum, isFailureAtThisStep = false) => {
        const node = nodes.find((n) => Number(n.step) === Number(stepNum));
        if (!node) return;
        selectedStep = Number(node.step);

        nodeButtons.forEach((btn) => {
            const s = Number(btn.getAttribute('data-lab-node'));
            const isSelected = s === selectedStep;
            btn.setAttribute('aria-selected', String(isSelected));
            btn.classList.toggle('border-[#22D3EE]', isSelected && !isFailureAtThisStep);
            btn.classList.toggle('bg-[#22D3EE]/10', isSelected && !isFailureAtThisStep);
            btn.classList.toggle('border-rose-500', isSelected && isFailureAtThisStep);
            btn.classList.toggle('bg-rose-500/10', isSelected && isFailureAtThisStep);
            btn.classList.toggle('border-[var(--border-subtle)]', !isSelected);
            btn.classList.toggle('bg-[var(--bg-surface)]/80', !isSelected);
        });

        if (detailStepEl) {
            detailStepEl.textContent = `Stage 0${node.step} · ${node.title}`;
        }
        if (detailLatencyEl) {
            detailLatencyEl.textContent = `Simulated Latency: ${node.latency}`;
        }
        if (detailTitleEl) {
            detailTitleEl.textContent = `${node.title} — ${node.subtitle}`;
        }
        if (detailSummaryEl) {
            detailSummaryEl.textContent = node.summary;
        }
        if (inputJsonEl) {
            inputJsonEl.textContent = JSON.stringify(node.input_payload || {}, null, 2);
        }

        const useFailPayload =
            activeScenario === 'failure' &&
            Number(node.step) === 3 &&
            node.failure_output_payload;

        const outPayload = useFailPayload
            ? node.failure_output_payload
            : activeScenario === 'failure' && Number(node.step) > 3
              ? {
                    status: 'SKIPPED_BY_UPSTREAM_GUARDRAIL',
                    reason: 'Execution halted at Stage 03 (Data Validation). Downstream writes prevented.',
                }
              : node.output_payload || {};

        if (outputJsonEl) {
            outputJsonEl.textContent = JSON.stringify(outPayload, null, 2);
        }

        if (outputBadgeEl) {
            if (useFailPayload) {
                outputBadgeEl.textContent = '422 HALTED';
                outputBadgeEl.className =
                    'rounded bg-rose-500/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-rose-400';
            } else if (activeScenario === 'failure' && Number(node.step) > 3) {
                outputBadgeEl.textContent = 'SKIPPED';
                outputBadgeEl.className =
                    'rounded bg-amber-500/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-amber-300';
            } else {
                outputBadgeEl.textContent = '200 OK';
                outputBadgeEl.className =
                    'rounded bg-emerald-500/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-emerald-400';
            }
        }
    };

    const resetSimulation = () => {
        clearTimers();
        isSimulating = false;
        if (startLabel) startLabel.textContent = 'Start Simulation';
        if (statusDot) statusDot.className = 'h-2 w-2 rounded-full bg-[#22D3EE]';
        if (statusText) {
            statusText.textContent =
                activeScenario === 'failure'
                    ? 'READY · FAILURE GUARDRAIL SCENARIO'
                    : 'READY · STEP 1 OF 6 SELECTED';
        }

        nodes.forEach((n, idx) => {
            setNodeBadgeState(n.step, idx === 0 ? 'Active' : 'Idle', 'idle');
        });

        if (logListEl) {
            logListEl.innerHTML = '';
            appendLog(
                `[READY] Scenario set to "${activeScenario === 'failure' ? 'Validation Failure State' : 'Standard Success Flow'}".`,
                'cyan'
            );
            appendLog('[INFO] Click "Start Simulation" to execute the fictional pipeline.');
        }

        updateProgress(16);
        selectNode(1, false);
    };

    const runSimulation = () => {
        clearTimers();
        isSimulating = true;
        if (startLabel) startLabel.textContent = 'Running...';
        if (statusDot) statusDot.className = 'h-2 w-2 rounded-full bg-[#22D3EE] animate-ping';

        if (logListEl) {
            logListEl.innerHTML = '';
        }
        appendLog(
            `[START] Executing simulated workflow (${activeScenario === 'failure' ? 'Failure Guardrail Path' : 'Standard Success Path'})...`,
            'cyan'
        );

        nodes.forEach((n) => setNodeBadgeState(n.step, 'Queued', 'idle'));

        const prefersReduced =
            window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const stepDelay = prefersReduced ? 60 : 320;

        nodes.forEach((node, index) => {
            const stepNum = Number(node.step);

            const t = window.setTimeout(() => {
                // In failure scenario, halt at Stage 03 (Data Validation)
                if (activeScenario === 'failure' && stepNum === 3) {
                    selectNode(3, true);
                    setNodeBadgeState(3, 'Halted', 'failed');
                    updateProgress(50);

                    // Mark stages 4, 5, 6 as Skipped
                    nodes
                        .filter((n) => Number(n.step) > 3)
                        .forEach((downstream) => {
                            setNodeBadgeState(downstream.step, 'Skipped', 'skipped');
                        });

                    appendLog(
                        `[03 · ${node.title}] 422 ERR_SCHEMA_CONSENT_MISSING — Validation gate blocked malformed payload.`,
                        'rose'
                    );
                    appendLog(
                        '[GUARDRAIL] Stages 04–06 skipped automatically to prevent invalid CRM writes.',
                        'amber'
                    );

                    if (statusDot) statusDot.className = 'h-2 w-2 rounded-full bg-rose-400';
                    if (statusText) statusText.textContent = 'HALTED AT STAGE 03 · VALIDATION GATE';
                    if (startLabel) startLabel.textContent = 'Re-run Simulation';
                    isSimulating = false;
                    return;
                }

                if (activeScenario === 'failure' && stepNum > 3) {
                    return;
                }

                // Normal execution step
                selectNode(stepNum, false);
                setNodeBadgeState(stepNum, 'Verified', 'verified');
                updateProgress(((index + 1) / nodes.length) * 100);

                appendLog(
                    `[0${stepNum} · ${node.title}] Verified (${node.latency}) — ${node.subtitle}.`,
                    'emerald'
                );

                if (statusText) {
                    statusText.textContent =
                        stepNum < nodes.length
                            ? `EXECUTING · STAGE 0${stepNum} OF 0${nodes.length}`
                            : 'COMPLETED · ALL 6 STAGES VERIFIED (684 ms)';
                }

                if (stepNum === nodes.length) {
                    if (statusDot) statusDot.className = 'h-2 w-2 rounded-full bg-emerald-400';
                    if (startLabel) startLabel.textContent = 'Re-run Simulation';
                    appendLog(
                        '[COMPLETE] Fictional enquiry processed end-to-end in 684 ms (Simulated).',
                        'cyan'
                    );
                    isSimulating = false;
                }
            }, index * stepDelay);

            timers.push(t);
        });
    };

    // Event bindings: Scenario toggle buttons
    scenarioButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-lab-scenario');
            if (mode !== 'success' && mode !== 'failure') return;
            activeScenario = mode;

            scenarioButtons.forEach((b) => {
                const isActive = b.getAttribute('data-lab-scenario') === activeScenario;
                b.setAttribute('aria-pressed', String(isActive));
                b.className = isActive
                    ? 'rounded-lg bg-[#22D3EE]/15 px-3 py-1.5 text-xs font-semibold text-[var(--accent-cyan)] transition-colors'
                    : 'rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]';
            });

            resetSimulation();
        });
    });

    // Event bindings: Individual node tabs + keyboard navigation
    nodeButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            const stepNum = Number(btn.getAttribute('data-lab-node'));
            const isFailStep = activeScenario === 'failure' && stepNum === 3;
            selectNode(stepNum, isFailStep);
            if (!isSimulating && statusText) {
                statusText.textContent = `INSPECTING · STAGE 0${stepNum} (${nodes[idx]?.title || ''})`;
            }
        });

        btn.addEventListener('keydown', (event) => {
            let targetIndex = null;
            if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                targetIndex = (idx + 1) % nodeButtons.length;
            } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                targetIndex = (idx - 1 + nodeButtons.length) % nodeButtons.length;
            } else if (event.key === 'Home') {
                targetIndex = 0;
            } else if (event.key === 'End') {
                targetIndex = nodeButtons.length - 1;
            }

            if (targetIndex !== null) {
                event.preventDefault();
                nodeButtons[targetIndex].focus();
                nodeButtons[targetIndex].click();
            }
        });
    });

    if (startBtn) {
        startBtn.addEventListener('click', () => {
            runSimulation();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            resetSimulation();
        });
    }
}
