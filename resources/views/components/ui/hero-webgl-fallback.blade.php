{{--
    Dark-Theme Connected Five-Channel SVG Fallback for Non-WebGL Browsers or Reduced Motion
--}}
<div
    data-hero-fallback
    class="hidden relative h-full w-full items-center justify-center p-6 select-none"
    role="img"
    aria-label="Connected automation channels flowing through FlowIQ into simplified business actions"
>
    <svg
        class="h-full w-full max-h-[420px]"
        viewBox="0 0 640 440"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <radialGradient id="flowiq-coral-glow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#FF6D5A" stop-opacity="0.16" />
                <stop offset="100%" stop-color="#10101C" stop-opacity="0" />
            </radialGradient>
        </defs>

        <circle cx="320" cy="220" r="175" fill="url(#flowiq-coral-glow)" />

        {{-- Connection Curves from 5 Channels -> Central Hub -> Outcomes --}}
        <path d="M158 104 C 220 104, 240 202, 286 212" stroke="#434358" stroke-width="2" />
        <path d="M158 164 C 218 164, 242 208, 286 216" stroke="#FF6D5A" stroke-width="2.2" />
        <path d="M158 224 C 215 224, 245 220, 286 220" stroke="#434358" stroke-width="2" />
        <path d="M158 284 C 218 284, 242 232, 286 224" stroke="#434358" stroke-width="2" />
        <path d="M158 344 C 220 344, 240 238, 286 228" stroke="#434358" stroke-width="2" />

        <path d="M354 214 C 400 206, 424 148, 476 148" stroke="#FF6D5A" stroke-width="2.2" />
        <path d="M354 220 C 402 220, 428 220, 476 220" stroke="#434358" stroke-width="2" />
        <path d="M354 226 C 400 234, 424 292, 476 292" stroke="#434358" stroke-width="2" />

        {{-- 5 Left Channel Tiles --}}
        <rect x="46" y="84" width="112" height="40" rx="10" fill="#222231" stroke="#303040" />
        <circle cx="66" cy="104" r="4" fill="#10B981" />
        <text x="78" y="108" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">WhatsApp</text>

        <rect x="46" y="144" width="112" height="40" rx="10" fill="#222231" stroke="#FF6D5A" stroke-opacity="0.55" />
        <circle cx="66" cy="164" r="4" fill="#FF6D5A" />
        <text x="78" y="168" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Instagram</text>

        <rect x="46" y="204" width="112" height="40" rx="10" fill="#222231" stroke="#303040" />
        <circle cx="66" cy="224" r="4" fill="#60A5FA" />
        <text x="78" y="228" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">AI Chatbots</text>

        <rect x="46" y="264" width="112" height="40" rx="10" fill="#222231" stroke="#303040" />
        <circle cx="66" cy="284" r="4" fill="#F59E0B" />
        <text x="78" y="288" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Email</text>

        <rect x="46" y="324" width="112" height="40" rx="10" fill="#222231" stroke="#303040" />
        <circle cx="66" cy="344" r="4" fill="#818CF8" />
        <text x="78" y="348" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Voice Agents</text>

        {{-- Central FlowIQ Hub --}}
        <rect x="282" y="182" width="76" height="76" rx="18" fill="#181825" stroke="#FF6D5A" stroke-width="2" />
        <circle cx="320" cy="220" r="14" stroke="#FF6D5A" stroke-width="2.5" />
        <circle cx="320" cy="220" r="4" fill="#F8F8FC" />

        {{-- Right Connected Outcome Tiles --}}
        <rect x="476" y="126" width="118" height="44" rx="10" fill="#222231" stroke="#303040" />
        <text x="494" y="152" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Instant Replies</text>

        <rect x="476" y="198" width="118" height="44" rx="10" fill="#222231" stroke="#303040" />
        <text x="494" y="224" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Captured Leads</text>

        <rect x="476" y="270" width="118" height="44" rx="10" fill="#222231" stroke="#303040" />
        <text x="494" y="296" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#F8F8FC">Team Handover</text>
    </svg>
</div>
