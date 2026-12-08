@props([
    'height' => 64,
    'class' => '',
    'theme' => 'dark', // 'dark' or 'light'
])

@php
    $niColor = $theme === 'light' ? '#0B2545' : '#FFFFFF';
    $banglaColor = $theme === 'light' ? '#1E3A8A' : '#E2E8F0';
@endphp

<svg height="{{ $height }}" viewBox="0 0 340 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="{{ $class }}">
    <defs>
        <linearGradient id="nikoteGradFull" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#19D3C5" />
            <stop offset="100%" stop-color="#1E90FF" />
        </linearGradient>
        <radialGradient id="nikoteRadarRing" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#19D3C5" stop-opacity="0.25" />
            <stop offset="100%" stop-color="#19D3C5" stop-opacity="0" />
        </radialGradient>
        <filter id="logoGlow" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="2.5" result="blur" />
            <feComposite in="SourceGraphic" in2="blur" operator="over" />
        </filter>
    </defs>

    <!-- Radar circle behind Pin -->
    <g transform="translate(142, 45)">
        <circle cx="0" cy="0" r="42" fill="url(#nikoteRadarRing)" />
        <circle cx="0" cy="0" r="38" stroke="#19D3C5" stroke-width="1.5" stroke-dasharray="3 3" opacity="0.7" />
        <circle cx="0" cy="0" r="26" stroke="#1E90FF" stroke-width="1" stroke-dasharray="2 2" opacity="0.4" />
        
        <!-- 1km radar label -->
        <rect x="-14" y="-36" width="28" height="11" rx="4" fill="#0B2545" opacity="0.8" />
        <text x="0" y="-28" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="8.5" fill="#19D3C5">1km</text>
    </g>

    <!-- Wordmark: Ni -->
    <text x="32" y="58" font-family="'Plus Jakarta Sans', system-ui, sans-serif" font-weight="900" font-size="46" fill="{{ $niColor }}" letter-spacing="-1">Ni</text>
    
    <!-- Wordmark: K -->
    <text x="96" y="58" font-family="'Plus Jakarta Sans', system-ui, sans-serif" font-weight="900" font-size="46" fill="url(#nikoteGradFull)" letter-spacing="-1">K</text>

    <!-- Pin-with-P replacing O -->
    <g transform="translate(142, 45)" filter="url(#logoGlow)">
        <!-- Teardrop Pin -->
        <path d="M0 -24 C-14 -24 -22 -14 -22 1 C-22 18 -2 33 0 35 C2 33 22 18 22 1 C22 -14 14 -24 0 -24 Z" fill="url(#nikoteGradFull)" />
        <circle cx="0" cy="0" r="12" fill="#0B2545" />
        <text x="0" y="6" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="16" fill="#19D3C5">P</text>
        
        <!-- Two small cars under the pin -->
        <g transform="translate(-14, 28) scale(0.65)">
            <rect x="0" y="3" width="14" height="6" rx="2" fill="#1E90FF" />
            <path d="M2 3 L4 0 L10 0 L12 3 Z" fill="#19D3C5" />
            <circle cx="3" cy="9" r="1.8" fill="#0B2545" />
            <circle cx="11" cy="9" r="1.8" fill="#0B2545" />
        </g>
        <g transform="translate(4, 28) scale(0.65)">
            <rect x="0" y="3" width="14" height="6" rx="2" fill="#1E90FF" />
            <path d="M2 3 L4 0 L10 0 L12 3 Z" fill="#19D3C5" />
            <circle cx="3" cy="9" r="1.8" fill="#0B2545" />
            <circle cx="11" cy="9" r="1.8" fill="#0B2545" />
        </g>
    </g>

    <!-- Wordmark: Te -->
    <text x="172" y="58" font-family="'Plus Jakarta Sans', system-ui, sans-serif" font-weight="900" font-size="46" fill="url(#nikoteGradFull)" letter-spacing="-1">Te</text>

    <!-- Bangla Wordmark below: নিকটে -->
    <text x="142" y="94" text-anchor="middle" font-family="'Hind Siliguri', 'Noto Sans Bengali', sans-serif" font-weight="700" font-size="25" fill="{{ $banglaColor }}" letter-spacing="1">নিকটে</text>
</svg>
