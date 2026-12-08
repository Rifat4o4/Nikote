<?php

namespace Tests\Feature;

use App\Enums\ParkingStatus;
use App\Enums\UserRole;
use App\Models\ParkingSpace;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchDistanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'name' => 'Dhaka Space Owner',
            'email' => 'dhakaowner@nikote.com',
            'phone' => '+8801733333333',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::OWNER,
        ]);
    }

    public function test_haversine_distance_calculation_and_radius_filtering(): void
    {
        // Reference point: Gulshan 1 Circle, Dhaka (23.7781, 90.4172)
        $centerLat = 23.7781;
        $centerLng = 90.4172;

        // Space A: ~300 meters away (Road 12, Gulshan 1)
        $spaceA = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Gulshan 1 Nearby Slot A',
            'address' => 'Road 12, Gulshan 1, Dhaka',
            'area' => 'Gulshan',
            'latitude' => 23.7795,
            'longitude' => 90.4190,
            'price_per_hour' => 80.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        // Space B: ~800 meters away (Police Plaza / Gulshan Avenue)
        $spaceB = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Gulshan Avenue Slot B',
            'address' => 'Gulshan Ave, Dhaka',
            'area' => 'Gulshan',
            'latitude' => 23.7725,
            'longitude' => 90.4135,
            'price_per_hour' => 100.00,
            'vehicle_type' => 'suv',
            'status' => ParkingStatus::APPROVED,
        ]);

        // Space C: ~4,500 meters away (Dhanmondi 27)
        $spaceC = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Dhanmondi Slot C',
            'address' => 'Road 27, Dhanmondi, Dhaka',
            'area' => 'Dhanmondi',
            'latitude' => 23.7540,
            'longitude' => 90.3750,
            'price_per_hour' => 60.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        // 1. Search with 500m radius: Should only find Space A
        $results500m = ParkingSpace::query()
            ->nearby($centerLat, $centerLng, 500)
            ->get();

        $this->assertCount(1, $results500m);
        $this->assertEquals($spaceA->id, $results500m->first()->id);
        $this->assertLessThan(500, $results500m->first()->distance);

        // 2. Search with 1000m radius: Should find Space A and Space B, ordered by distance
        $results1000m = ParkingSpace::query()
            ->nearby($centerLat, $centerLng, 1000)
            ->get();

        $this->assertCount(2, $results1000m);
        $this->assertEquals($spaceA->id, $results1000m[0]->id);
        $this->assertEquals($spaceB->id, $results1000m[1]->id);
        $this->assertLessThan($results1000m[1]->distance, $results1000m[0]->distance);

        // 3. Search with 6000m radius: Should find all 3
        $results6000m = ParkingSpace::query()
            ->nearby($centerLat, $centerLng, 6000)
            ->get();

        $this->assertCount(3, $results6000m);
        $this->assertEquals($spaceA->id, $results6000m[0]->id);
        $this->assertEquals($spaceB->id, $results6000m[1]->id);
        $this->assertEquals($spaceC->id, $results6000m[2]->id);
    }

    public function test_search_api_filters_by_radius_and_price(): void
    {
        $centerLat = 23.7781;
        $centerLng = 90.4172;

        ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Affordable Gulshan Slot',
            'address' => 'Gulshan 1',
            'area' => 'Gulshan',
            'latitude' => 23.7790,
            'longitude' => 90.4180,
            'price_per_hour' => 50.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Luxury Gulshan Slot',
            'address' => 'Gulshan 1',
            'area' => 'Gulshan',
            'latitude' => 23.7792,
            'longitude' => 90.4185,
            'price_per_hour' => 150.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        // Search API endpoint with max price filter
        $response = $this->getJson("/api/v1/parkings/search?latitude={$centerLat}&longitude={$centerLng}&radius=1000&max_price=80");

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('Affordable Gulshan Slot', $data[0]['title']);
    }
}
