<?php

use App\Services\BookingService;
use App\Services\Payments\RefundService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// (a) Expire Pending bookings after 10-minute hold
Schedule::call(function (BookingService $bookingService) {
    $expired = $bookingService->expirePendingHolds();
    if ($expired > 0) {
        logger("Nikote Scheduler: Expired {$expired} pending hold bookings.");
    }
})->everyMinute()->name('nikote:expire-holds');

// (b) Mark bookings Active and Completed at start and end times
Schedule::call(function (BookingService $bookingService) {
    $synced = $bookingService->syncLifecycleStatuses();
    if ($synced['activated'] > 0 || $synced['completed'] > 0) {
        logger("Nikote Scheduler: Activated {$synced['activated']}, Completed {$synced['completed']} bookings.");
    }
})->everyMinute()->name('nikote:sync-lifecycle');

// (c) Reconcile pending refund statuses with payment gateways
Schedule::call(function (RefundService $refundService) {
    $reconciled = $refundService->reconcilePendingRefunds();
    if ($reconciled > 0) {
        logger("Nikote Scheduler: Reconciled {$reconciled} pending gateway refunds.");
    }
})->everyFiveMinutes()->name('nikote:reconcile-refunds');
