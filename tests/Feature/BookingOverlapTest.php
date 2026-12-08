<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ParkingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Models\Schedule;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingOverlapTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;
    protected User $driver1;
    protected User $driver2;
    protected ParkingSpace $space;
    protected BookingService $bookingService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bookingService = app(BookingService::class);

        $this->owner = User::create([
            'name' => 'Test Owner',
            'email' => 'owner.test@nikote.com',
            'phone' => '+8801700000001',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::OWNER,
        ]);

        $this->driver1 = User::create([
            'name' => 'Driver One',
            'email' => 'driver1@nikote.com',
            'phone' => '+8801700000002',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::DRIVER,
        ]);

        $this->driver2 = User::create([
            'name' => 'Driver Two',
            'email' => 'driver2@nikote.com',
            'phone' => '+8801700000003',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::DRIVER,
        ]);

        $this->space = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Gulshan 1 Secure Parking',
            'address' => 'Road 12, Gulshan 1, Dhaka',
            'area' => 'Gulshan',
            'latitude' => 23.7780,
            'longitude' => 90.4170,
            'price_per_hour' => 80.00,
            'price_per_day' => 600.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        // Add 7-day schedule 06:00 to 23:00
        for ($i = 0; $i < 7; $i++) {
            Schedule::create([
                'parking_space_id' => $this->space->id,
                'day_of_week' => $i,
                'start_time' => '06:00:00',
                'end_time' => '23:00:00',
                'is_active' => true,
            ]);
        }
    }

    public function test_driver_can_hold_slot_for_ten_minutes(): void
    {
        $start = Carbon::tomorrow()->setHour(10)->setMinute(0)->setSecond(0);
        $end = Carbon::tomorrow()->setHour(14)->setMinute(0)->setSecond(0);

        $booking = $this->bookingService->createHoldBooking(
            $this->driver1,
            $this->space,
            $start,
            $end
        );

        $this->assertEquals(BookingStatus::PENDING, $booking->status);
        $this->assertNotNull($booking->hold_expires_at);
        $this->assertTrue($booking->hold_expires_at->isFuture());
        $this->assertEquals(320.00, (float) $booking->total_amount); // 4 hours * 80 BDT
    }

    public function test_second_driver_cannot_book_overlapping_slot_while_hold_is_active(): void
    {
        $start = Carbon::tomorrow()->setHour(10)->setMinute(0)->setSecond(0);
        $end = Carbon::tomorrow()->setHour(14)->setMinute(0)->setSecond(0);

        // Driver 1 puts hold
        $this->bookingService->createHoldBooking(
            $this->driver1,
            $this->space,
            $start,
            $end
        );

        // Driver 2 attempts overlapping slot (12:00 to 16:00)
        $overlapStart = Carbon::tomorrow()->setHour(12)->setMinute(0)->setSecond(0);
        $overlapEnd = Carbon::tomorrow()->setHour(16)->setMinute(0)->setSecond(0);

        $this->expectException(\Exception::class);

        $this->bookingService->createHoldBooking(
            $this->driver2,
            $this->space,
            $overlapStart,
            $overlapEnd
        );
    }

    public function test_driver_can_book_non_overlapping_slot(): void
    {
        $start1 = Carbon::tomorrow()->setHour(10)->setMinute(0)->setSecond(0);
        $end1 = Carbon::tomorrow()->setHour(12)->setMinute(0)->setSecond(0);

        // First hold: 10:00 - 12:00
        $booking1 = $this->bookingService->createHoldBooking(
            $this->driver1,
            $this->space,
            $start1,
            $end1
        );
        $this->assertNotNull($booking1);

        // Second hold: 12:00 - 15:00 (back-to-back, no overlap)
        $start2 = Carbon::tomorrow()->setHour(12)->setMinute(0)->setSecond(0);
        $end2 = Carbon::tomorrow()->setHour(15)->setMinute(0)->setSecond(0);

        $booking2 = $this->bookingService->createHoldBooking(
            $this->driver2,
            $this->space,
            $start2,
            $end2
        );

        $this->assertNotNull($booking2);
        $this->assertEquals(BookingStatus::PENDING, $booking2->status);
    }

    public function test_expired_hold_releases_slot_for_another_driver(): void
    {
        $start = Carbon::tomorrow()->setHour(10)->setMinute(0)->setSecond(0);
        $end = Carbon::tomorrow()->setHour(14)->setMinute(0)->setSecond(0);

        // Driver 1 creates hold
        $booking = $this->bookingService->createHoldBooking(
            $this->driver1,
            $this->space,
            $start,
            $end
        );

        // Simulate 11 minutes later: hold has expired
        $booking->update([
            'hold_expires_at' => Carbon::now()->subMinute(),
        ]);

        // Run expiration sweep
        $expiredCount = $this->bookingService->expirePendingHolds();
        $this->assertGreaterThanOrEqual(1, $expiredCount);

        $booking->refresh();
        $this->assertEquals(BookingStatus::CANCELLED, $booking->status);

        // Driver 2 can now successfully book the same slot
        $booking2 = $this->bookingService->createHoldBooking(
            $this->driver2,
            $this->space,
            $start,
            $end
        );

        $this->assertNotNull($booking2);
        $this->assertEquals(BookingStatus::PENDING, $booking2->status);
    }
}
