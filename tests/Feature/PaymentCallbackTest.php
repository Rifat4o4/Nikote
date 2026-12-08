<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ParkingStatus;
use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\User;
use App\Services\BookingService;
use App\Services\Payments\PaymentManager;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PaymentCallbackTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;
    protected User $driver;
    protected ParkingSpace $space;
    protected BookingService $bookingService;
    protected PaymentManager $paymentManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bookingService = app(BookingService::class);
        $this->paymentManager = app(PaymentManager::class);

        $this->owner = User::create([
            'name' => 'Space Owner',
            'email' => 'owner@nikote.com',
            'phone' => '+8801711111111',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::OWNER,
        ]);

        $this->driver = User::create([
            'name' => 'Booking Driver',
            'email' => 'driver@nikote.com',
            'phone' => '+8801722222222',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::DRIVER,
        ]);

        $this->space = ParkingSpace::create([
            'owner_id' => $this->owner->id,
            'title' => 'Banani Secured Garage',
            'address' => 'Road 11, Banani, Dhaka',
            'area' => 'Banani',
            'latitude' => 23.7937,
            'longitude' => 90.4048,
            'price_per_hour' => 100.00,
            'vehicle_type' => 'sedan',
            'status' => ParkingStatus::APPROVED,
        ]);

        Schedule::create([
            'parking_space_id' => $this->space->id,
            'day_of_week' => Carbon::tomorrow()->dayOfWeek,
            'start_time' => '00:00:00',
            'end_time' => '23:59:59',
            'is_active' => true,
        ]);
    }

    public function test_mock_gateway_successful_callback_confirms_booking(): void
    {
        $start = Carbon::tomorrow()->setHour(10)->setMinute(0);
        $end = Carbon::tomorrow()->setHour(12)->setMinute(0);

        $booking = $this->bookingService->createHoldBooking(
            $this->driver,
            $this->space,
            $start,
            $end
        );

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'gateway' => PaymentGatewayEnum::MOCK,
            'transaction_id' => 'TXN_TEST_' . uniqid(),
            'amount' => $booking->total_amount,
            'currency' => 'BDT',
            'status' => PaymentStatus::PENDING,
        ]);

        // Hit the callback with success status
        $response = $this->post(route('payment.callback', ['gateway' => 'mock']), [
            'payment_id' => $payment->id,
            'status' => 'success',
            'transaction_id' => $payment->transaction_id,
        ]);

        $booking->refresh();
        $payment->refresh();

        $this->assertEquals(BookingStatus::CONFIRMED, $booking->status);
        $this->assertNotNull($booking->code);
        $this->assertEquals(PaymentStatus::PAID, $payment->status);
        $response->assertRedirect(route('booking.success', ['code' => $booking->code]));
    }

    public function test_payment_callback_is_idempotent(): void
    {
        $start = Carbon::tomorrow()->setHour(14)->setMinute(0);
        $end = Carbon::tomorrow()->setHour(16)->setMinute(0);

        $booking = $this->bookingService->createHoldBooking(
            $this->driver,
            $this->space,
            $start,
            $end
        );

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'gateway' => PaymentGatewayEnum::MOCK,
            'transaction_id' => 'TXN_IDEM_' . uniqid(),
            'amount' => $booking->total_amount,
            'currency' => 'BDT',
            'status' => PaymentStatus::PENDING,
        ]);

        $driver = $this->paymentManager->driver('mock');

        // First callback
        $request1 = Request::create('/payment/callback/mock', 'POST', [
            'payment_id' => $payment->id,
            'status' => 'success',
            'transaction_id' => $payment->transaction_id,
        ]);
        $resPayment1 = $driver->handleCallback($request1);
        $booking = $this->bookingService->confirmBooking($booking, $resPayment1);

        $this->assertEquals(BookingStatus::CONFIRMED, $booking->status);
        $firstAccessCode = $booking->access_code;

        // Second duplicate callback (e.g. gateway retry / IPN overlap)
        $request2 = Request::create('/payment/callback/mock', 'POST', [
            'payment_id' => $payment->id,
            'status' => 'success',
            'transaction_id' => $payment->transaction_id,
        ]);
        $resPayment2 = $driver->handleCallback($request2);
        $booking = $this->bookingService->confirmBooking($booking, $resPayment2);

        // Booking status remains CONFIRMED, access code is unchanged, no exception thrown
        $this->assertEquals(BookingStatus::CONFIRMED, $booking->status);
        $this->assertEquals($firstAccessCode, $booking->access_code);
        $this->assertEquals(1, Payment::where('booking_id', $booking->id)->count());
    }

    public function test_late_callback_after_hold_expires_triggers_auto_refund(): void
    {
        $start = Carbon::tomorrow()->setHour(10)->setMinute(0);
        $end = Carbon::tomorrow()->setHour(12)->setMinute(0);

        $booking = $this->bookingService->createHoldBooking(
            $this->driver,
            $this->space,
            $start,
            $end
        );

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'gateway' => PaymentGatewayEnum::MOCK,
            'transaction_id' => 'TXN_LATE_' . uniqid(),
            'amount' => $booking->total_amount,
            'currency' => 'BDT',
            'status' => PaymentStatus::PAID,
        ]);

        // Force booking hold to have expired 5 minutes ago
        $booking->update([
            'hold_expires_at' => Carbon::now()->subMinutes(5),
            'status' => BookingStatus::PENDING,
        ]);

        $this->expectException(Exception::class);

        // Confirming an expired booking must throw exception and trigger refund
        try {
            $this->bookingService->confirmBooking($booking, $payment);
        } finally {
            // Verify refund was created
            $payment->refresh();
            $this->assertEquals(PaymentStatus::REFUNDED, $payment->status);
            $this->assertDatabaseHas('refunds', [
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
                'status' => RefundStatus::REFUNDED->value,
            ]);
        }
    }
}
