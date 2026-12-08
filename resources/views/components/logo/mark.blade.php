@props([
    'size' => 48,
    'class' => '',
    'pulse' => false,
])

<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="{{ $class }} {{ $pulse ? 'animate-pulse' : '' }}">
    <defs>
        <linearGradient id="nikoteGradMark" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#19D3C5" />
            <stop offset="100%" stop-color="#1E90FF" />
        </linearGradient>
        <radialGradient id="nikoteGlowMark" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#19D3C5" stop-opacity="0.4" />
            <stop offset="100%" stop-color="#19D3C5" stop-opacity="0" />
        </radialGradient>
        <filter id="markGlowFilter" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="3" result="blur" />
            <feComposite in="SourceGraphic" in2="blur" operator="over" />
        </filter>
    </defs>

    <!-- Radar glow background -->
    <circle cx="50" cy="50" r="46" fill="url(#nikoteGlowMark)" />
    
    <!-- Outer radar dashed ring -->
    <circle cx="50" cy="50" r="44" stroke="#19D3C5" stroke-width="2" stroke-dasharray="4 3" opacity="0.85" />
    <circle cx="50" cy="50" r="34" stroke="#1E90FF" stroke-width="1.5" stroke-dasharray="2 2" opacity="0.6" />

    <!-- Map pin with P -->
    <g filter="url(#markGlowFilter)">
        <path d="M50 16 C37 16 28 25 28 38 C28 54 48 76 50 78 C52 76 72 54 72 38 C72 25 63 16 50 16 Z" fill="url(#nikoteGradMark)" />
        <circle cx="50" cy="37" r="14" fill="#0B2545" />
        <text x="50" y="44" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="19" fill="#19D3C5">P</text>
    </g>

    <!-- Small radar indicator ring -->
    <circle cx="50" cy="50" r="4" fill="#F59E2B" opacity="0.9" />
</svg>
