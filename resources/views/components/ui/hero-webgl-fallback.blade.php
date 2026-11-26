{{--
    WebGL / Reduced-Motion Vector Fallback Schematic
    Renders a crisp 3-tier cognitive workflow diagram whenever WebGL is unavailable
    or when ?webgl=fallback is requested. Adapts cleanly to both dark and light themes.
--}}
<div
    data-hero-fallback
    class="hidden relative h-full w-full flex-col items-center justify-center p-6 select-none"
    role="img"
    aria-label="FlowIQ Cognitive Automation Topology Illustration showing connected systems flowing through an AI reasoning hub to automated business outcomes"
>
    <svg
        class="h-full w-full max-h-[420px]"
        viewBox="0 0 680 420"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="flowiq-conduit-grad" x1="60" y1="210" x2="620" y2="210" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="var(--accent-cyan)" stop-opacity="0.8" />
                <stop offset="50%" stop-color="var(--accent-violet)" stop-opacity="0.95" />
                <stop offset="100%" stop-color="var(--accent-cyan)" stop-opacity="0.8" />
            </linearGradient>
            <radialGradient id="flowiq-core-glow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="var(--accent-cyan)" stop-opacity="0.28" />
                <stop offset="60%" stop-color="var(--accent-violet)" stop-opacity="0.12" />
                <stop offset="100%" stop-color="var(--bg-canvas)" stop-opacity="0" />
            </radialGradient>
        </defs>

        {{-- Central Ambient Halo --}}
        <circle cx="340" cy="210" r="145" fill="url(#flowiq-core-glow)" />
        <circle cx="340" cy="210" r="105" stroke="var(--accent-cyan)" stroke-opacity="0.32" stroke-dasharray="5 5" />
        <circle cx="340" cy="210" r="76" stroke="var(--accent-violet)" stroke-opacity="0.4" />

        {{-- Tier 1 -> Tier 2 Bezier Conduits --}}
        <path d="M110 95 C 200 95, 220 185, 340 210" stroke="url(#flowiq-conduit-grad)" stroke-width="2" />
        <path d="M90 210 C 180 210, 240 210, 340 210" stroke="url(#flowiq-conduit-grad)" stroke-width="2.2" />
        <path d="M110 325 C 200 325, 220 235, 340 210" stroke="url(#flowiq-conduit-grad)" stroke-width="2" />

        {{-- Tier 2 -> Tier 3 Bezier Conduits --}}
        <path d="M340 210 C 460 185, 480 95, 570 95" stroke="url(#flowiq-conduit-grad)" stroke-width="2" />
        <path d="M340 210 C 440 210, 500 210, 590 210" stroke="url(#flowiq-conduit-grad)" stroke-width="2.2" />
        <path d="M340 210 C 460 235, 480 325, 570 325" stroke="url(#flowiq-conduit-grad)" stroke-width="2" />

        {{-- Secondary Satellite Cross-Links --}}
        <path d="M225 135 L 340 115 L 455 135" stroke="var(--accent-violet)" stroke-opacity="0.45" stroke-width="1.5" />
        <path d="M225 285 L 340 305 L 455 285" stroke="var(--accent-cyan)" stroke-opacity="0.45" stroke-width="1.5" />

        {{-- Tier 1 Ingress Nodes (Left) --}}
        <g>
            <circle cx="110" cy="95" r="14" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2.2" />
            <circle cx="110" cy="95" r="4.5" fill="var(--accent-cyan)" />
            <circle cx="90" cy="210" r="16" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2.2" />
            <circle cx="90" cy="210" r="5" fill="var(--accent-cyan)" />
            <circle cx="110" cy="325" r="14" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2.2" />
            <circle cx="110" cy="325" r="4.5" fill="var(--accent-cyan)" />
        </g>

        {{-- Tier 2 Cognitive Relay Nodes --}}
        <g>
            <circle cx="225" cy="135" r="11" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2" />
            <circle cx="225" cy="285" r="11" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2" />
            <circle cx="340" cy="115" r="10" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2" />
            <circle cx="340" cy="305" r="10" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2" />
            <circle cx="455" cy="135" r="11" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2" />
            <circle cx="455" cy="285" r="11" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2" />
        </g>

        {{-- Central FlowIQ Reasoning Hub --}}
        <g>
            <polygon points="340,164 380,187 380,233 340,256 300,233 300,187" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2.5" />
            <polygon points="340,178 368,194 368,226 340,242 312,226 312,194" fill="var(--bg-canvas)" stroke="var(--accent-violet)" stroke-width="1.5" />
            <circle cx="340" cy="210" r="8" fill="var(--accent-cyan)" />
        </g>

        {{-- Tier 3 Execution Nodes (Right) --}}
        <g>
            <circle cx="570" cy="95" r="14" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2.2" />
            <circle cx="570" cy="95" r="4.5" fill="var(--accent-violet)" />
            <circle cx="590" cy="210" r="16" fill="var(--bg-surface)" stroke="var(--accent-cyan)" stroke-width="2.2" />
            <circle cx="590" cy="210" r="5" fill="var(--accent-cyan)" />
            <circle cx="570" cy="325" r="14" fill="var(--bg-surface)" stroke="var(--accent-violet)" stroke-width="2.2" />
            <circle cx="570" cy="325" r="4.5" fill="var(--accent-violet)" />
        </g>
    </svg>
</div>
