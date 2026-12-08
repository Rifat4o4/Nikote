<x-layouts.app>
    <div class="max-w-4xl mx-auto px-4 py-6 sm:py-8 space-y-6">
        <!-- Back & Title -->
        <div class="flex items-center justify-between">
            <a href="{{ route('booking.success', ['code' => $booking->code]) }}" class="text-xs font-bold text-gray-400 hover:text-[#19D3C5] flex items-center gap-1">
                ← Back to Pass
            </a>
            <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30">
                {{ $booking->code }}
            </span>
        </div>

        <!-- Route & ETA KPI Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="glass-card p-4 rounded-xl border border-cyan-500/20">
                <span class="text-xs text-gray-400">Driving ETA</span>
                <div class="text-xl sm:text-2xl font-black text-[#19D3C5] mt-0.5">
                    {{ $routeInfo['duration_text'] ?? '12 mins' }}
                </div>
            </div>
            <div class="glass-card p-4 rounded-xl border border-cyan-500/20">
                <span class="text-xs text-gray-400">Distance</span>
                <div class="text-xl sm:text-2xl font-black text-white mt-0.5">
                    {{ $routeInfo['distance_text'] ?? '2.4 km' }}
                </div>
            </div>
            <div class="glass-card p-4 rounded-xl border border-cyan-500/20">
                <span class="text-xs text-gray-400">Parking Space</span>
                <div class="text-sm font-bold text-white truncate mt-1">
                    {{ $booking->parkingSpace->title }}
                </div>
            </div>
            <div class="glass-card p-4 rounded-xl border border-cyan-500/20 flex items-center justify-center">
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->parkingSpace->latitude }},{{ $booking->parkingSpace->longitude }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full py-2.5 px-3 rounded-lg btn-primary font-bold text-xs text-center shadow">
                    Google Maps App ↗
                </a>
            </div>
        </div>

        <!-- Interactive Map Container (Leaflet / Google Maps Fallback) -->
        <div class="relative w-full h-[480px] sm:h-[560px] rounded-2xl overflow-hidden border border-cyan-500/30 shadow-2xl bg-[#061527]"
             x-data="navigationMap({
                 originLat: 23.7800,
                 originLng: 90.4100,
                 destLat: {{ $booking->parkingSpace->latitude }},
                 destLng: {{ $booking->parkingSpace->longitude }},
                 destTitle: '{{ addslashes($booking->parkingSpace->title) }}',
                 geoJsonCoords: {{ Js::from($routeInfo['polyline_geojson'] ?? []) }}
             })"
             x-init="initNav()">
            
            <div id="nav-map-container" class="w-full h-full"></div>

            <div class="absolute bottom-3 left-3 z-[1000] px-3 py-1.5 rounded-xl bg-[#061527]/90 text-xs font-semibold text-cyan-300 border border-cyan-500/30 shadow backdrop-blur-md">
                Route Provider: {{ $routeInfo['provider'] ?? 'OSRM / Google Routes' }}
            </div>
        </div>
    </div>

    <script>
    function navigationMap(data) {
        return {
            initNav() {
                // Initialize Leaflet map
                const map = L.map('nav-map-container', {
                    zoomControl: true,
                    attributionControl: false
                }).setView([data.destLat, data.destLng], 14);

                // Dark Tile Layer
                L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    maxZoom: 19
                }).addTo(map);

                // Origin Marker (Driver)
                const originIcon = L.divIcon({
                    className: 'custom-driver-pin',
                    html: '<div style="width: 16px; height: 16px; background-color: #F59E2B; border: 3px solid #061527; border-radius: 50%; box-shadow: 0 0 10px #F59E2B;"></div>',
                    iconSize: [16, 16]
                });
                L.marker([data.originLat, data.originLng], { icon: originIcon }).addTo(map)
                    .bindPopup('<b>Your Start Location</b>');

                // Destination Marker (Pin-with-P)
                const destIcon = L.divIcon({
                    className: 'custom-p-pin',
                    html: '<div style="background: linear-gradient(135deg, #19D3C5, #1E90FF); width: 32px; height: 32px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; border: 2px solid #0B2545; box-shadow: 0 4px 10px rgba(0,0,0,0.5);"><span style="transform: rotate(45deg); font-weight: 900; font-family: sans-serif; color: #0B2545; font-size: 15px;">P</span></div>',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32]
                });
                L.marker([data.destLat, data.destLng], { icon: destIcon }).addTo(map)
                    .bindPopup(`<b>${data.destTitle}</b><br>Destination Parking`).openPopup();

                // Draw Route Polyline if coords exist
                if (data.geoJsonCoords && data.geoJsonCoords.length > 0) {
                    // GeoJSON coordinates are [lon, lat], Leaflet expects [lat, lon]
                    const latLngs = data.geoJsonCoords.map(c => [c[1], c[0]]);
                    const polyline = L.polyline(latLngs, {
                        color: '#19D3C5',
                        weight: 5,
                        opacity: 0.9,
                        dashArray: '1, 8',
                        lineCap: 'round'
                    }).addTo(map);
                    map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
                } else {
                    // Straight line connecting origin and destination
                    const straight = L.polyline([
                        [data.originLat, data.originLng],
                        [data.destLat, data.destLng]
                    ], { color: '#19D3C5', weight: 4, dashArray: '6, 6' }).addTo(map);
                    map.fitBounds(straight.getBounds(), { padding: [50, 50] });
                }
            }
        }
    }
    </script>
</x-layouts.app>
