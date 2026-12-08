<?php

namespace App\Services\Maps;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleMapsService
{
    protected string $serverKey;
    protected string $browserKey;

    public function __construct(
        protected LeafletFallbackService $fallbackService
    ) {
        $this->serverKey = config('maps.google.server_key', '');
        $this->browserKey = config('maps.google.browser_key', '');
    }

    public function hasServerKey(): bool
    {
        return !empty($this->serverKey);
    }

    /**
     * Modern Google Routes API: computeRoutes
     * Requests only distanceMeters, duration, and encodedPolyline via X-Goog-FieldMask.
     */
    public function computeRoutes(float $originLat, float $originLng, float $destLat, float $destLng): array
    {
        if (!$this->hasServerKey()) {
            return $this->fallbackService->computeRoute($originLat, $originLng, $destLat, $destLng);
        }

        $cacheKey = "route_google_{$originLat}_{$originLng}_{$destLat}_{$destLng}";

        return Cache::remember($cacheKey, 900, function () use ($originLat, $originLng, $destLat, $destLng) {
            try {
                $url = 'https://routes.googleapis.com/directions/v2:computeRoutes';

                $payload = [
                    'origin' => [
                        'location' => [
                            'latLng' => [
                                'latitude' => $originLat,
                                'longitude' => $originLng,
                            ],
                        ],
                    ],
                    'destination' => [
                        'location' => [
                            'latLng' => [
                                'latitude' => $destLat,
                                'longitude' => $destLng,
                            ],
                        ],
                    ],
                    'travelMode' => 'DRIVE',
                    'routingPreference' => 'TRAFFIC_AWARE',
                    'languageCode' => app()->getLocale() === 'bn' ? 'bn' : 'en',
                    'units' => 'METRIC',
                ];

                $response = Http::timeout(6)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Goog-Api-Key' => $this->serverKey,
                        'X-Goog-FieldMask' => 'routes.duration,routes.distanceMeters,routes.polyline.encodedPolyline',
                    ])
                    ->post($url, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['routes'][0])) {
                        $route = $data['routes'][0];
                        $seconds = (int) filter_var($route['duration'] ?? '0s', FILTER_SANITIZE_NUMBER_INT);
                        $meters = (int) ($route['distanceMeters'] ?? 0);
                        $mins = ceil($seconds / 60);

                        return [
                            'distance_meters' => $meters,
                            'distance_text' => round($meters / 1000, 1) . ' km',
                            'duration_seconds' => $seconds,
                            'duration_text' => "{$mins} mins",
                            'encoded_polyline' => $route['polyline']['encodedPolyline'] ?? '',
                            'provider' => 'google_routes_v2',
                        ];
                    }
                }
            } catch (Exception $e) {
                Log::warning('Google Routes API computeRoutes failed, falling back: ' . $e->getMessage());
            }

            return $this->fallbackService->computeRoute($originLat, $originLng, $destLat, $destLng);
        });
    }

    /**
     * Modern Google Routes API: computeRouteMatrix
     */
    public function computeRouteMatrix(array $origin, array $destinations): array
    {
        if (!$this->hasServerKey() || empty($destinations)) {
            // Fallback estimation
            $res = [];
            foreach ($destinations as $d) {
                $dist = (int) $this->fallbackService->calculateHaversineMeters($origin['lat'], $origin['lng'], $d['lat'], $d['lng']);
                $mins = max(3, ceil(($dist / 1000) / 25 * 60));
                $res[$d['id']] = [
                    'distance_meters' => $dist,
                    'duration_seconds' => $mins * 60,
                    'duration_text' => "{$mins} mins",
                ];
            }
            return $res;
        }

        try {
            $url = 'https://routes.googleapis.com/distanceMatrix/v2:computeRouteMatrix';

            $destElements = array_map(function ($d) {
                return [
                    'waypoint' => [
                        'location' => [
                            'latLng' => [
                                'latitude' => $d['lat'],
                                'longitude' => $d['lng'],
                            ],
                        ],
                    ],
                ];
            }, $destinations);

            $payload = [
                'origins' => [
                    [
                        'waypoint' => [
                            'location' => [
                                'latLng' => [
                                    'latitude' => $origin['lat'],
                                    'longitude' => $origin['lng'],
                                ],
                            ],
                        ],
                    ],
                ],
                'destinations' => $destElements,
                'travelMode' => 'DRIVE',
                'routingPreference' => 'TRAFFIC_AWARE',
            ];

            $response = Http::timeout(6)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-Goog-Api-Key' => $this->serverKey,
                    'X-Goog-FieldMask' => 'originIndex,destinationIndex,status,condition,distanceMeters,duration',
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                $matrix = $response->json();
                $output = [];
                foreach ($matrix as $item) {
                    $destIndex = $item['destinationIndex'] ?? null;
                    if ($destIndex !== null && isset($destinations[$destIndex])) {
                        $spaceId = $destinations[$destIndex]['id'];
                        $meters = (int) ($item['distanceMeters'] ?? 0);
                        $seconds = (int) filter_var($item['duration'] ?? '0s', FILTER_SANITIZE_NUMBER_INT);
                        $mins = ceil($seconds / 60);

                        $output[$spaceId] = [
                            'distance_meters' => $meters,
                            'duration_seconds' => $seconds,
                            'duration_text' => "{$mins} mins",
                        ];
                    }
                }
                return $output;
            }
        } catch (Exception $e) {
            Log::warning('Google Routes API computeRouteMatrix failed: ' . $e->getMessage());
        }

        // Return fallback if API fails
        $res = [];
        foreach ($destinations as $d) {
            $dist = (int) $this->fallbackService->calculateHaversineMeters($origin['lat'], $origin['lng'], $d['lat'], $d['lng']);
            $mins = max(3, ceil(($dist / 1000) / 25 * 60));
            $res[$d['id']] = [
                'distance_meters' => $dist,
                'duration_seconds' => $mins * 60,
                'duration_text' => "{$mins} mins",
            ];
        }
        return $res;
    }

    /**
     * Geocode an address to lat/lng and place_id.
     */
    public function geocode(string $address): ?array
    {
        if (!$this->hasServerKey()) {
            return null;
        }

        return Cache::remember('geocode_' . md5($address), 86400, function () use ($address) {
            try {
                $response = Http::timeout(5)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'address' => $address,
                    'region' => 'bd',
                    'key' => $this->serverKey,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['results'][0])) {
                        $first = $data['results'][0];
                        return [
                            'lat' => (float) $first['geometry']['location']['lat'],
                            'lng' => (float) $first['geometry']['location']['lng'],
                            'formatted_address' => $first['formatted_address'],
                            'place_id' => $first['place_id'],
                        ];
                    }
                }
            } catch (Exception $e) {
                Log::warning('Geocoding failed: ' . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * Reverse geocode lat/lng to formatted address.
     */
    public function reverseGeocode(float $lat, float $lng): ?array
    {
        if (!$this->hasServerKey()) {
            return null;
        }

        return Cache::remember("rev_geocode_{$lat}_{$lng}", 86400, function () use ($lat, $lng) {
            try {
                $response = Http::timeout(5)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'latlng' => "{$lat},{$lng}",
                    'key' => $this->serverKey,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['results'][0])) {
                        return [
                            'formatted_address' => $data['results'][0]['formatted_address'],
                            'place_id' => $data['results'][0]['place_id'],
                        ];
                    }
                }
            } catch (Exception $e) {
                Log::warning('Reverse geocoding failed: ' . $e->getMessage());
            }

            return null;
        });
    }
}
