<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\ParkingStatus;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\RefundService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(
        protected RefundService $refundService
    ) {}

    /**
     * Reserve a 10-minute hold for a parking slot with strict row locking.
     */
    public function createHoldBooking(
        User $driver,
        ParkingSpace $space,
        Carbon $startAt,
        Carbon $endAt,
        ?int $vehicleId = null
    ): Booking {
        if ($startAt->gte($endAt)) {
            throw new Exception(__('End time must be after start time.'));
        }

        if ($startAt->isPast()) {
            throw new Exception(__('Booking start time cannot be in the past.'));
        }

        return DB::transaction(function () use ($driver, $space, $startAt, $endAt, $vehicleId) {
            // Lock parking space row
            $lockedSpace = ParkingSpace::where('id', $space->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSpace->status !== ParkingStatus::APPROVED) {
                throw new Exception(__('This parking space is not currently active for reservations.'));
            }

            // Verify weekly schedule and blocked dates
            if (!$lockedSpace->isAvailableAt($startAt, $endAt)) {
                throw new Exception(__('This parking space is not available during the requested time slot.'));
            }

            // Check overlapping reservations with row locking
            $overlapping = Booking::where('parking_space_id', $lockedSpace->id)
                ->whereIn('status', [
                    BookingStatus::PENDING,
                    BookingStatus::CONFIRMED,
                    BookingStatus::ACTIVE,
                ])
                ->where(function ($query) {
                    $query->whereNull('hold_expires_at')
                          ->orWhere('hold_expires_at', '>', now());
                })
                ->where(function ($query) use ($startAt, $endAt) {
                    $query->where(function ($sub) use ($startAt, $endAt) {
                        $sub->where('start_at', '<', $endAt)
                            ->where('end_at', '>', $startAt);
                    });
                })
                ->lockForUpdate()
                ->exists();

            if ($overlapping) {
                throw new Exception(__('This slot has just been reserved by another driver. Please choose another slot.'));
            }

            // Calculate duration in hours
            $minutes = $startAt->diffInMinutes($endAt);
            $hours = ceil($minutes / 60);

            // Price calculation (per day if 24h+ and price_per_day exists)
            $amount = 0.00;
            if ($hours >= 24 && $lockedSpace->price_per_day > 0) {
                $days = ceil($hours / 24);
                $amount = $days * (float) $lockedSpace->price_per_day;
            } else {
                $amount = $hours * (float) $lockedSpace->price_per_hour;
            }

            $booking = Booking::create([
                'driver_id' => $driver->id,
                'parking_space_id' => $lockedSpace->id,
                'vehicle_id' => $vehicleId,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'status' => BookingStatus::PENDING,
                'amount' => $amount,
                'hold_expires_at' => now()->addMinutes(10),
            ]);

            AuditLog::log('booking.hold_created', [
                'booking_id' => $booking->id,
                'code' => $booking->code,
                'amount' => $amount,
                'start_at' => $startAt->toIso8601String(),
                'end_at' => $endAt->toIso8601String(),
            ], $driver->id);

            return $booking;
        });
    }

    /**
     * Confirm a booking after payment verification.
     */
    public function confirmBooking(Booking $booking, Payment $payment): Booking
    {
        $isExpired = false;

        DB::transaction(function () use ($booking, $payment, &$isExpired) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            // Late payment check: If hold expired or slot was taken
            if ($lockedBooking->isHoldExpired()) {
                $lockedBooking->update(['status' => BookingStatus::CANCELLED]);
                $isExpired = true;
                return;
            }

            $lockedBooking->update([
                'status' => BookingStatus::CONFIRMED,
                'hold_expires_at' => null,
            ]);

            AuditLog::log('booking.confirmed', [
                'booking_id' => $lockedBooking->id,
                'payment_id' => $payment->id,
                'txn_id' => $payment->transaction_id ?? $payment->txn_id ?? null,
            ], $lockedBooking->driver_id);
        });

        if ($isExpired) {
            // Issue auto-refund immediately through gateway
            $this->refundService->refund(
                $payment,
                (float) $payment->amount,
                'Late payment after 10-minute hold expiration.'
            );

            throw new Exception(__('Hold expired before payment was confirmed. Your payment has been automatically refunded.'));
        }

        return $booking->fresh();
    }

    /**
     * Driver or Admin cancels booking with automated refund.
     */
    public function cancelBooking(Booking $booking, string $reason, ?User $actor = null): void
    {
        DB::transaction(function () use ($booking, $reason, $actor) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (!in_array($lockedBooking->status, [BookingStatus::PENDING, BookingStatus::CONFIRMED])) {
                throw new Exception(__('This booking cannot be cancelled in its current state.'));
            }

            // If confirmed and paid, calculate refund
            if ($lockedBooking->status === BookingStatus::CONFIRMED && $lockedBooking->payment) {
                $refundAmount = $lockedBooking->calculateRefundAmount();
                if ($refundAmount > 0) {
                    $this->refundService->refund($lockedBooking->payment, $refundAmount, $reason);
                }
            }

            $lockedBooking->update(['status' => BookingStatus::CANCELLED]);

            AuditLog::log('booking.cancelled', [
                'booking_id' => $lockedBooking->id,
                'reason' => $reason,
            ], $actor?->id ?? auth()->id());
        });
    }

    /**
     * Scheduler worker: Expire pending holds after 10 minutes.
     */
    public function expirePendingHolds(): int
    {
        return Booking::where('status', BookingStatus::PENDING)
            ->where('hold_expires_at', '<=', now())
            ->update(['status' => BookingStatus::CANCELLED]);
    }

    /**
     * Scheduler worker: Update statuses to Active and Completed at start and end times.
     */
    public function syncLifecycleStatuses(): array
    {
        $now = now();

        $activated = Booking::where('status', BookingStatus::CONFIRMED)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>', $now)
            ->update(['status' => BookingStatus::ACTIVE]);

        $completed = Booking::where('status', BookingStatus::ACTIVE)
            ->where('end_at', '<=', $now)
            ->update(['status' => BookingStatus::COMPLETED]);

        return [
            'activated' => $activated,
            'completed' => $completed,
        ];
    }
}
