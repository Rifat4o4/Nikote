<?php

namespace App\Services\Maps;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeafletFallbackService
{
    /**
     * Compute fallback driving route via OSRM (Open Source Routing Machine).
     */
    public function computeRoute(float $originLat, float $originLng, float $destLat, float $destLng): array
    {
        try {
            // OSRM coordinates format: {lon},{lat};{lon},{lat}
            $url = "https://router.project-osrm.org/route/v1/driving/{$originLng},{$originLat};{$destLng},{$destLat}?overview=full&geometries=geojson";
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['routes'][0])) {
                    $route = $data['routes'][0];
                    $durationMins = round($route['duration'] / 60);

                    return [
                        'distance_meters' => (int) $route['distance'],
                        'distance_text' => round($route['distance'] / 1000, 1) . ' km',
                        'duration_seconds' => (int) $route['duration'],
                        'duration_text' => "{$durationMins} mins",
                        'polyline_geojson' => $route['geometry']['coordinates'] ?? [],
                        'provider' => 'osrm',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::info('OSRM fallback request failed, using straight-line estimate: ' . $e->getMessage());
        }

        // Direct straight-line estimate fallback
        $distMeters = (int) $this->calculateHaversineMeters($originLat, $originLng, $destLat, $destLng);
        $durationMins = max(3, ceil(($distMeters / 1000) / 25 * 60)); // Assumes 25 km/h Dhaka traffic speed

        return [
            'distance_meters' => $distMeters,
            'distance_text' => round($distMeters / 1000, 1) . ' km',
            'duration_seconds' => $durationMins * 60,
            'duration_text' => "{$durationMins} mins",
            'polyline_geojson' => [
                [$originLng, $originLat],
                [$destLng, $destLat],
            ],
            'provider' => 'straight_line_estimate',
        ];
    }

    /**
     * Compute Haversine distance in meters.
     */
    public function calculateHaversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
