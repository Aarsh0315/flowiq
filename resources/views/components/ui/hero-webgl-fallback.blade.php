{{--
    Clean Flowing Curve SVG Fallback for Non-WebGL Browsers or Reduced Motion
--}}
<div
    data-hero-fallback
    class="hidden relative h-full w-full items-center justify-center p-6 select-none"
    role="img"
    aria-label="Abstract flowing lines and connected nodes representing FlowIQ Intelligence in Motion"
>
    <svg
        class="h-full w-full max-h-[420px]"
        viewBox="0 0 640 440"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="flowiq-ribbon-primary" x1="40" y1="260" x2="600" y2="140" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#2563EB" stop-opacity="0.15" />
                <stop offset="50%" stop-color="#2563EB" stop-opacity="0.85" />
                <stop offset="100%" stop-color="#60A5FA" stop-opacity="0.25" />
            </linearGradient>
            <linearGradient id="flowiq-ribbon-secondary" x1="60" y1="150" x2="580" y2="290" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.2" />
                <stop offset="50%" stop-color="#3B82F6" stop-opacity="0.7" />
                <stop offset="100%" stop-color="#2563EB" stop-opacity="0.2" />
            </linearGradient>
            <radialGradient id="flowiq-soft-glow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#2563EB" stop-opacity="0.14" />
                <stop offset="100%" stop-color="#2563EB" stop-opacity="0" />
            </radialGradient>
        </defs>

        <circle cx="320" cy="220" r="170" fill="url(#flowiq-soft-glow)" />

        {{-- Smooth Flowing Ribbon Curves --}}
        <path
            d="M40 275 C 165 340, 235 110, 355 190 C 455 255, 510 135, 600 165"
            stroke="url(#flowiq-ribbon-primary)"
            stroke-width="3.5"
            stroke-linecap="round"
        />
        <path
            d="M55 170 C 175 115, 250 315, 370 235 C 470 170, 520 275, 595 255"
            stroke="url(#flowiq-ribbon-secondary)"
            stroke-width="2.5"
            stroke-linecap="round"
        />
        <path
            d="M70 225 C 190 245, 275 175, 360 215 C 445 255, 515 200, 585 210"
            stroke="#60A5FA"
            stroke-opacity="0.4"
            stroke-width="1.75"
            stroke-dasharray="6 6"
        />

        {{-- Minimal Connected Intelligence Nodes --}}
        <g>
            <circle cx="175" cy="235" r="9" fill="var(--bg-elevated)" stroke="#2563EB" stroke-width="2.5" />
            <circle cx="175" cy="235" r="3.5" fill="#2563EB" />

            <circle cx="355" cy="190" r="14" fill="var(--bg-elevated)" stroke="#2563EB" stroke-width="3" />
            <circle cx="355" cy="190" r="5.5" fill="#2563EB" />

            <circle cx="370" cy="235" r="10" fill="var(--bg-elevated)" stroke="#60A5FA" stroke-width="2.5" />
            <circle cx="370" cy="235" r="4" fill="#60A5FA" />

            <circle cx="495" cy="190" r="9" fill="var(--bg-elevated)" stroke="#2563EB" stroke-width="2.5" />
            <circle cx="495" cy="190" r="3.5" fill="#2563EB" />
        </g>
    </svg>
</div>
