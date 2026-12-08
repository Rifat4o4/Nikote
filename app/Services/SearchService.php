<?php

namespace App\Services;

use App\Enums\ParkingStatus;
use App\Models\ParkingSpace;
use App\Services\Maps\GoogleMapsService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class SearchService
{
    public function __construct(
        protected GoogleMapsService $googleMapsService
    ) {}

    /**
     * Search available parking spaces in Dhaka based on geolocation, radius and time slot.
     */
    public function search(array $filters): Collection
    {
        $lat = (float) ($filters['lat'] ?? 23.7925); // Default to Gulshan-1, Dhaka
        $lng = (float) ($filters['lng'] ?? 90.4078);
        $radius = (float) ($filters['radius'] ?? 1000); // meters (500, 1000, or custom up to 5000)

        $query = ParkingSpace::with(['photos', 'owner'])
            ->approved()
            ->nearby($lat, $lng, $radius);

        // Filter by vehicle type
        if (!empty($filters['vehicle_type']) && $filters['vehicle_type'] !== 'all') {
            $query->where(function ($q) use ($filters) {
                $q->where('vehicle_type', $filters['vehicle_type'])
                  ->orWhere('vehicle_type', 'all');
            });
        }

        // Filter by price range
        if (!empty($filters['min_price'])) {
            $query->where('price_per_hour', '>=', (float) $filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $query->where('price_per_hour', '<=', (float) $filters['max_price']);
        }

        // Filter by area
        if (!empty($filters['area'])) {
            $query->where('area', 'like', '%' . $filters['area'] . '%');
        }

        $results = $query->get();

        // If date/time slot specified, filter available spaces
        if (!empty($filters['date']) && !empty($filters['start_time']) && !empty($filters['end_time'])) {
            $start = Carbon::parse($filters['date'] . ' ' . $filters['start_time']);
            $end = Carbon::parse($filters['date'] . ' ' . $filters['end_time']);

            $results = $results->filter(function (ParkingSpace $space) use ($start, $end) {
                return $space->isAvailableAt($start, $end);
            })->values();
        }

        // Enhance top 5 results with Google Routes API real driving distance and ETA if available
        $results = $this->enrichWithDrivingMatrix($results, $lat, $lng);

        return $results;
    }

    /**
     * Call computeRouteMatrix for the top 5 nearest results to display real driving ETA.
     */
    protected function enrichWithDrivingMatrix(Collection $spaces, float $originLat, float $originLng): Collection
    {
        if ($spaces->isEmpty()) {
            return $spaces;
        }

        $topSpaces = $spaces->take(5);
        $destinations = $topSpaces->map(fn ($s) => [
            'id' => $s->id,
            'lat' => (float) $s->latitude,
            'lng' => (float) $s->longitude,
        ])->toArray();

        // Cache matrix calls for 10 minutes to minimize Google Cloud cost
        $cacheKey = "route_matrix_" . md5("{$originLat}_{$originLng}_" . json_encode($destinations));
        $matrixData = Cache::remember($cacheKey, 600, function () use ($originLat, $originLng, $destinations) {
            return $this->googleMapsService->computeRouteMatrix([
                'lat' => $originLat,
                'lng' => $originLng,
            ], $destinations);
        });

        if ($matrixData) {
            foreach ($spaces as $space) {
                if (isset($matrixData[$space->id])) {
                    $space->driving_distance_meters = $matrixData[$space->id]['distance_meters'] ?? null;
                    $space->driving_duration_text = $matrixData[$space->id]['duration_text'] ?? null;
                    $space->driving_duration_seconds = $matrixData[$space->id]['duration_seconds'] ?? null;
                }
            }
        }

        return $spaces;
    }
}
