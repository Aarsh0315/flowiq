/**
 * FlowIQ Interactive Workflow Demonstration Engine.
 *
 * Drives both:
 *   1. The public-facing 4-step business workflow (Customer Enquiry -> Intelligent Processing -> Automated Action -> Business Result)
 *   2. The expandable 6-node Advanced Technical View (including simulated failure guardrail & JSON payloads)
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

    const businessCards = Array.from(labRoot.querySelectorAll('[data-lab-business-step]'));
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

    let activeScenario = 'success';
    let selectedStep = 1;
    let isSimulating = false;
    let timers = [];

    const clearTimers = () => {
        timers.forEach((t) => window.clearTimeout(t));
        timers = [];
    };

    // Maps technical 6-node step (1..6) to public 4-step business stage (1..4)
    const mapTechnicalToBusinessStep = (techStep) => {
        if (techStep <= 1) return 1;
        if (techStep <= 3) return 2;
        if (techStep <= 5) return 3;
        return 4;
    };

    const updateBusinessCards = (activeBusStep, completedUpTo = 0, haltedAtBusStep = null) => {
        businessCards.forEach((card) => {
            const stepNum = Number(card.getAttribute('data-lab-business-step'));
            const badge = labRoot.querySelector(`[data-lab-business-badge="${stepNum}"]`);
            const isCurrent = stepNum === activeBusStep;
            const isCompleted = stepNum <= completedUpTo;
            const isHalted = haltedAtBusStep !== null && stepNum === haltedAtBusStep;

            card.className = 'flex flex-col justify-between rounded-2xl border p-5 transition-all duration-200 ';
            if (isHalted) {
                card.className += 'border-rose-500 bg-rose-500/5';
            } else if (isCurrent) {
                card.className += 'border-[var(--accent-primary)] bg-[var(--bg-badge)]/40';
            } else {
                card.className += 'border-[var(--border-subtle)] bg-[var(--bg-elevated)]';
            }

            if (badge) {
                if (isHalted) {
                    badge.textContent = 'Halted';
                    badge.className = 'rounded-full bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-600 dark:text-rose-400';
                } else if (isCompleted) {
                    badge.textContent = 'Completed';
                    badge.className = 'rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400';
                } else if (isCurrent) {
                    badge.textContent = isSimulating ? 'Active' : 'Ready';
                    badge.className = 'rounded-full bg-[var(--bg-badge)] px-2.5 py-0.5 text-xs font-semibold text-[var(--accent-primary)]';
                } else {
                    badge.textContent = `Step ${stepNum}`;
                    badge.className = 'rounded-full bg-[var(--bg-subtle)] px-2.5 py-0.5 text-xs font-medium text-[var(--text-secondary)]';
                }
            }
        });
    };

    const appendLog = (message) => {
        if (!logListEl) return;
        const li = document.createElement('li');
        li.textContent = message;
        logListEl.appendChild(li);
        logListEl.scrollTop = logListEl.scrollHeight;
    };

    const setNodeBadgeState = (stepNum, stateLabel, stateTone = 'idle') => {
        const badge = labRoot.querySelector(`[data-lab-node-badge="${stepNum}"]`);
        if (!badge) return;

        badge.textContent = stateLabel;
        badge.className = 'rounded px-1.5 py-0.5 text-[11px] font-semibold ';

        if (stateTone === 'verified') {
            badge.className += 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400';
        } else if (stateTone === 'failed') {
            badge.className += 'bg-rose-500/15 text-rose-600 dark:text-rose-400';
        } else if (stateTone === 'skipped') {
            badge.className += 'bg-amber-500/15 text-amber-600 dark:text-amber-400';
        } else {
            badge.className += 'bg-[var(--bg-subtle)] text-[var(--text-secondary)]';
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
            btn.classList.toggle('border-[var(--accent-primary)]', isSelected && !isFailureAtThisStep);
            btn.classList.toggle('bg-[var(--bg-badge)]/40', isSelected && !isFailureAtThisStep);
            btn.classList.toggle('border-rose-500', isSelected && isFailureAtThisStep);
            btn.classList.toggle('border-[var(--border-subtle)]', !isSelected);
        });

        if (detailStepEl) detailStepEl.textContent = `Stage 0${node.step} · ${node.title}`;
        if (detailLatencyEl) detailLatencyEl.textContent = node.latency;
        if (detailTitleEl) detailTitleEl.textContent = `${node.title} — ${node.subtitle}`;
        if (detailSummaryEl) detailSummaryEl.textContent = node.summary;
        if (inputJsonEl) inputJsonEl.textContent = JSON.stringify(node.input_payload || {}, null, 2);

        const useFailPayload =
            activeScenario === 'failure' &&
            Number(node.step) === 3 &&
            node.failure_output_payload;

        const outPayload = useFailPayload
            ? node.failure_output_payload
            : activeScenario === 'failure' && Number(node.step) > 3
              ? { status: 'SKIPPED', reason: 'Halted at Stage 03 validation check.' }
              : node.output_payload || {};

        if (outputJsonEl) outputJsonEl.textContent = JSON.stringify(outPayload, null, 2);

        if (outputBadgeEl) {
            if (useFailPayload) {
                outputBadgeEl.textContent = '422 HALTED';
                outputBadgeEl.className = 'rounded bg-rose-500/15 px-2 py-0.5 font-mono text-[11px] font-semibold text-rose-600 dark:text-rose-400';
            } else if (activeScenario === 'failure' && Number(node.step) > 3) {
                outputBadgeEl.textContent = 'SKIPPED';
                outputBadgeEl.className = 'rounded bg-amber-500/15 px-2 py-0.5 font-mono text-[11px] font-semibold text-amber-600 dark:text-amber-400';
            } else {
                outputBadgeEl.textContent = '200 OK';
                outputBadgeEl.className = 'rounded bg-emerald-500/15 px-2 py-0.5 font-mono text-[11px] font-semibold text-emerald-600 dark:text-emerald-400';
            }
        }
    };

    const resetSimulation = () => {
        clearTimers();
        isSimulating = false;
        if (startLabel) startLabel.textContent = 'Start Demo';
        if (statusDot) statusDot.className = 'h-2.5 w-2.5 rounded-full bg-[var(--accent-primary)]';
        if (statusText) {
            statusText.textContent =
                activeScenario === 'failure'
                    ? 'Ready · Validation failure scenario selected'
                    : 'Ready to run demonstration';
        }

        nodes.forEach((n, idx) => {
            setNodeBadgeState(n.step, idx === 0 ? 'Active' : 'Idle', 'idle');
        });

        if (logListEl) {
            logListEl.innerHTML = '';
            appendLog('[READY] Simulation reset with fictional example data.');
        }

        updateProgress(25);
        updateBusinessCards(1, 0, null);
        selectNode(1, false);
    };

    const runSimulation = () => {
        clearTimers();
        isSimulating = true;
        if (startLabel) startLabel.textContent = 'Running...';
        if (statusDot) statusDot.className = 'h-2.5 w-2.5 rounded-full bg-[var(--accent-primary)] animate-pulse';

        if (logListEl) logListEl.innerHTML = '';
        appendLog('[START] Running workflow demonstration...');

        nodes.forEach((n) => setNodeBadgeState(n.step, 'Queued', 'idle'));

        const prefersReduced =
            window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const stepDelay = prefersReduced ? 50 : 280;

        nodes.forEach((node, index) => {
            const stepNum = Number(node.step);
            const busStep = mapTechnicalToBusinessStep(stepNum);

            const t = window.setTimeout(() => {
                if (activeScenario === 'failure' && stepNum === 3) {
                    selectNode(3, true);
                    setNodeBadgeState(3, 'Halted', 'failed');
                    updateProgress(50);
                    updateBusinessCards(2, 1, 2);

                    nodes
                        .filter((n) => Number(n.step) > 3)
                        .forEach((downstream) => setNodeBadgeState(downstream.step, 'Skipped', 'skipped'));

                    appendLog('[HALTED] Stage 03 Data Validation blocked incomplete payload.');
                    if (statusDot) statusDot.className = 'h-2.5 w-2.5 rounded-full bg-rose-500';
                    if (statusText) statusText.textContent = 'HALTED AT STAGE 03 · VALIDATION GATE';
                    if (startLabel) startLabel.textContent = 'Run Demo Again';
                    isSimulating = false;
                    return;
                }

                if (activeScenario === 'failure' && stepNum > 3) return;

                selectNode(stepNum, false);
                setNodeBadgeState(stepNum, 'Verified', 'verified');
                updateProgress(((index + 1) / nodes.length) * 100);
                updateBusinessCards(busStep, stepNum === nodes.length ? 4 : busStep - 1, null);

                appendLog(`[0${stepNum}] ${node.title} completed (${node.latency}).`);

                if (statusText) {
                    statusText.textContent =
                        stepNum < nodes.length
                            ? `Running step ${busStep} of 4: ${node.title}...`
                            : 'COMPLETED · ALL 6 STAGES VERIFIED (684 ms)';
                }

                if (stepNum === nodes.length) {
                    if (statusDot) statusDot.className = 'h-2.5 w-2.5 rounded-full bg-emerald-500';
                    if (startLabel) startLabel.textContent = 'Run Demo Again';
                    isSimulating = false;
                }
            }, index * stepDelay);

            timers.push(t);
        });
    };

    scenarioButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-lab-scenario');
            if (mode !== 'success' && mode !== 'failure') return;
            activeScenario = mode;

            scenarioButtons.forEach((b) => {
                const isActive = b.getAttribute('data-lab-scenario') === activeScenario;
                b.setAttribute('aria-pressed', String(isActive));
                b.className = isActive
                    ? 'rounded-lg bg-[var(--bg-badge)] px-3 py-1.5 text-xs font-semibold text-[var(--accent-primary)] transition-colors'
                    : 'rounded-lg px-3 py-1.5 text-xs font-medium text-[var(--text-secondary)] transition-colors hover:text-[var(--text-primary)]';
            });

            resetSimulation();
        });
    });

    nodeButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            const stepNum = Number(btn.getAttribute('data-lab-node'));
            const isFailStep = activeScenario === 'failure' && stepNum === 3;
            selectNode(stepNum, isFailStep);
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

    if (startBtn) startBtn.addEventListener('click', runSimulation);
    if (resetBtn) resetBtn.addEventListener('click', resetSimulation);
}
