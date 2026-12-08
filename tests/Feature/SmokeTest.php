<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ParkingStatus;
use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $owner;
    protected User $driver;
    protected ParkingSpace $space;
    protected Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('owner', 'web');
        Role::findOrCreate('driver', 'web');

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@nikote.com',
            'phone' => '+8801700000001',
            'password' => bcrypt('Demo@1234'),
            'role' => UserRole::ADMIN,
        ]);
        $this->admin->assignRole('admin');

        $this->owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@nikote.com',
            'phone' => '+8801700000002',
            'password' => bcrypt('Demo@1234'),
            'role' => UserRole::OWNER,
        ]);
        $this->owner->assignRole('owner');

        $this->driver = User::create([
            'name' => 'Driver User',
            'email' => 'driver@nikote.com',
            'phone' => '+8801700000003',
            'password' => bcrypt('Demo@1234'),
            'role' => UserRole::DRIVER,
        ]);
        $this->driver->assignRole('driver');

        $this->space = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Gulshan 1 Test Garage',
            'address' => 'Road 12, Gulshan 1, Dhaka',
            'area' => 'Gulshan',
            'latitude' => 23.7780,
            'longitude' => 90.4170,
            'price_per_hour' => 80.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        $this->booking = Booking::create([
            'driver_id' => $this->driver->id,
            'parking_space_id' => $this->space->id,
            'start_at' => Carbon::now()->addHour(),
            'end_at' => Carbon::now()->addHours(3),
            'status' => BookingStatus::PENDING,
            'amount' => 160.00,
            'code' => 'NIK-TEST1234',
            'hold_expires_at' => Carbon::now()->addMinutes(10),
        ]);
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/search')->assertStatus(200);
        $this->get('/faq')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/locale/bn')->assertRedirect();
        $this->get('/locale/en')->assertRedirect();
    }

    public function test_parking_details_and_checkout_pages(): void
    {
        $this->get("/parking/{$this->space->id}")->assertStatus(200);
        $this->get("/booking/{$this->booking->id}/checkout")->assertStatus(200);
        $this->get("/booking/pass/{$this->booking->code}")->assertStatus(200);
        $this->get("/booking/{$this->booking->id}/navigate")->assertStatus(200);
    }

    public function test_driver_portal(): void
    {
        $this->actingAs($this->driver);
        $this->get('/my-bookings')->assertStatus(200);
    }

    public function test_owner_portal(): void
    {
        $this->actingAs($this->owner);
        $this->get('/owner/dashboard')->assertStatus(200);
    }

    public function test_admin_portal_all_pages(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/verification')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/bookings')->assertStatus(200);
        $this->get('/admin/payments')->assertStatus(200);
        $this->get('/admin/complaints')->assertStatus(200);

        // CSV export
        $csvResponse = $this->get('/admin/export/bookings');
        $csvResponse->assertStatus(200);
        $this->assertTrue(str_contains($csvResponse->headers->get('content-type'), 'text/csv'));
    }
}
