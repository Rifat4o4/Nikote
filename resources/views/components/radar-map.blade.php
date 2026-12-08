@props([
    'spaces' => [],
    'centerLat' => 23.7925,
    'centerLng' => 90.4078,
    'radius' => 1000,
    'interactive' => true,
    'selectedId' => null,
])

<div class="relative w-full h-full min-h-[420px] rounded-2xl overflow-hidden bg-[#061527] border border-cyan-500/20 select-none shadow-2xl flex items-center justify-center"
     x-data="radarMapComponent({
         spaces: {{ Js::from($spaces) }},
         centerLat: {{ $centerLat }},
         centerLng: {{ $centerLng }},
         radius: {{ $radius }},
         selectedId: '{{ $selectedId }}'
     })"
     x-init="initMap()">

    <!-- Dhaka Street Grid Background Pattern -->
    <svg class="absolute inset-0 w-full h-full opacity-25 pointer-events-none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="streetGrid" width="60" height="60" patternUnits="userSpaceOnUse">
                <path d="M 60 0 L 0 0 0 60" fill="none" stroke="#19D3C5" stroke-width="0.75" opacity="0.3" />
                <path d="M 0 30 L 60 30 M 30 0 L 30 60" fill="none" stroke="#1E90FF" stroke-width="0.5" opacity="0.2" />
            </pattern>
            <linearGradient id="beamGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#F59E2B" stop-opacity="0.55" />
                <stop offset="100%" stop-color="#F59E2B" stop-opacity="0" />
            </linearGradient>
        </defs>
        <rect width="100%" height="100%" fill="url(#streetGrid)" />
        
        <!-- Diagonal arterial roads (resembling Dhaka map) -->
        <line x1="0" y1="20%" x2="100%" y2="80%" stroke="#19D3C5" stroke-width="1.5" opacity="0.4" />
        <line x1="15%" y1="0" x2="85%" y2="100%" stroke="#1E90FF" stroke-width="1.5" opacity="0.3" />
        <line x1="0" y1="70%" x2="100%" y2="30%" stroke="#19D3C5" stroke-width="1.2" opacity="0.3" />
    </svg>

    <!-- Radar Rings (500m, 1km, 2km) -->
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
        <!-- 500m ring -->
        <div class="absolute w-[220px] h-[220px] sm:w-[260px] sm:h-[260px] rounded-full border border-dashed border-[#19D3C5]/40 flex items-start justify-center pt-1">
            <span class="text-[10px] font-mono text-[#19D3C5] bg-[#061527]/90 px-1.5 py-0.5 rounded border border-[#19D3C5]/30">500m</span>
        </div>

        <!-- 1km ring (active benchmark) -->
        <div class="absolute w-[360px] h-[360px] sm:w-[440px] sm:h-[440px] rounded-full border border-dashed border-[#19D3C5]/60 flex items-start justify-center pt-2">
            <span class="text-xs font-mono font-bold text-[#19D3C5] bg-[#061527]/95 px-2 py-0.5 rounded-full border border-[#19D3C5]/50 shadow-sm shadow-[#19D3C5]/30">1 km</span>
        </div>

        <!-- 2km outer ring -->
        <div class="absolute w-[500px] h-[500px] sm:w-[620px] sm:h-[620px] rounded-full border border-[#1E90FF]/25"></div>

        <!-- Rotating Radar Sweep Cone -->
        <div class="absolute w-[440px] h-[440px] rounded-full animate-radar-sweep pointer-events-none"
             style="background: conic-gradient(from 0deg, rgba(245, 158, 43, 0.4) 0deg, rgba(25, 211, 197, 0.15) 35deg, transparent 75deg);">
        </div>

        <!-- Pulsing radar wave from center -->
        <div class="absolute w-20 h-20 rounded-full border-2 border-[#19D3C5] animate-radar-ping pointer-events-none"></div>

        <!-- User Center Location Pin (Orange dot with glow) -->
        <div class="absolute w-6 h-6 rounded-full bg-[#F59E2B] border-4 border-[#061527] shadow-lg shadow-[#F59E2B]/80 z-20 flex items-center justify-center">
            <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
        </div>
    </div>

    <!-- Parking Space P-Markers on Radar Coordinates -->
    <div class="absolute inset-0 z-30 overflow-hidden pointer-events-auto">
        <template x-for="space in mappedSpaces" :key="space.id">
            <div class="absolute transform -translate-x-1/2 -translate-y-1/2 cursor-pointer transition-all duration-300 hover:scale-125 group"
                 :style="`left: ${space.x}%; top: ${space.y}%;`"
                 @click="selectSpace(space)">
                
                <!-- Pin with P -->
                <div class="relative flex flex-col items-center">
                    <!-- Tooltip pill on hover/active -->
                    <div class="absolute -top-10 px-2.5 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap shadow-xl border transition-all"
                         :class="selectedId == space.id ? 'bg-[#F59E2B] text-[#061527] border-[#F59E2B] scale-110 z-30' : 'bg-[#0B2545]/95 text-cyan-300 border-cyan-500/40 opacity-0 group-hover:opacity-100 z-20'">
                        <span x-text="space.title"></span>
                        <span class="ml-1 text-[#061527] font-extrabold" x-show="selectedId == space.id" x-text="`• BDT ${space.price_per_hour}/hr`"></span>
                    </div>

                    <!-- Custom Cyan Pin Shape with P -->
                    <svg width="34" height="42" viewBox="0 0 34 42" fill="none" class="filter drop-shadow-md">
                        <path d="M17 0 C7.6 0 0 7.6 0 17 C0 29.8 17 42 17 42 C17 42 34 29.8 34 17 C34 7.6 26.4 0 17 0 Z"
                              :fill="selectedId == space.id ? '#F59E2B' : 'url(#nikoteGradPin)'" />
                        <circle cx="17" cy="16" r="10" fill="#0B2545" />
                        <text x="17" y="21" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="13"
                              :fill="selectedId == space.id ? '#F59E2B' : '#19D3C5'">P</text>
                        <defs>
                            <linearGradient id="nikoteGradPin" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#19D3C5" />
                                <stop offset="100%" stop-color="#1E90FF" />
                            </linearGradient>
                        </defs>
                    </svg>

                    <!-- Pulse ring for selected pin -->
                    <div x-show="selectedId == space.id" class="absolute -bottom-1 w-6 h-2 rounded-full bg-[#F59E2B]/50 animate-ping"></div>
                </div>
            </div>
        </template>
    </div>

    <!-- Provider & Status Badge -->
    <div class="absolute bottom-3 left-3 z-30 flex items-center gap-2">
        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#0B2545]/90 text-cyan-300 border border-cyan-500/30 backdrop-blur-md flex items-center gap-1.5 shadow">
            <span class="w-2 h-2 rounded-full bg-[#19D3C5] animate-pulse"></span>
            <span>Radar Active ({{ count($spaces) }} Nearby)</span>
        </span>
    </div>
</div>

<script>
function radarMapComponent(config) {
    return {
        spaces: config.spaces || [],
        centerLat: config.centerLat,
        centerLng: config.centerLng,
        radius: config.radius,
        selectedId: config.selectedId,
        mappedSpaces: [],

        initMap() {
            this.computeCoordinates();
        },

        computeCoordinates() {
            // Map lat/lng relative to center onto percentage coordinates (0% to 100%)
            // 1 degree lat is ~111,000 meters. Radius covers half the width/height with margin.
            const maxMeters = Math.max(this.radius * 1.35, 1200);

            this.mappedSpaces = this.spaces.map(space => {
                const dLat = (parseFloat(space.latitude) - this.centerLat) * 111000;
                const dLng = (parseFloat(space.longitude) - this.centerLng) * (111000 * Math.cos(this.centerLat * Math.PI / 180));

                // Center is (50%, 50%)
                const x = 50 + (dLng / maxMeters) * 40;
                const y = 50 - (dLat / maxMeters) * 40;

                // Clamp to visible container
                return {
                    ...space,
                    x: Math.max(8, Math.min(92, x)),
                    y: Math.max(10, Math.min(90, y))
                };
            });
        },

        selectSpace(space) {
            this.selectedId = space.id;
            this.$dispatch('space-selected', { spaceId: space.id });
        }
    }
}
</script>
