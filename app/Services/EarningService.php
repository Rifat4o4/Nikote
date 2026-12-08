<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EarningService
{
    public const COMMISSION_PERCENT = 0.10; // 10% platform commission

    /**
     * Get owner dashboard statistics (earnings, commission, bookings, occupancy).
     */
    public function getOwnerStats(User $owner): array
    {
        $parkingIds = $owner->parkingSpaces()->pluck('id');

        $completedBookings = Booking::whereIn('parking_space_id', $parkingIds)
            ->where('status', BookingStatus::COMPLETED);

        $totalRevenue = (float) $completedBookings->sum('amount');
        $commission = round($totalRevenue * self::COMMISSION_PERCENT, 2);
        $netEarnings = round($totalRevenue - $commission, 2);

        $totalBookingsCount = Booking::whereIn('parking_space_id', $parkingIds)->count();
        $activeBookingsCount = Booking::whereIn('parking_space_id', $parkingIds)
            ->whereIn('status', [BookingStatus::CONFIRMED, BookingStatus::ACTIVE])
            ->count();

        // 7-day earnings chart
        $dailyEarnings = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayAmount = (float) Booking::whereIn('parking_space_id', $parkingIds)
                ->where('status', BookingStatus::COMPLETED)
                ->whereDate('end_at', $day)
                ->sum('amount');

            $dailyEarnings[] = [
                'date' => $day->format('M d'),
                'revenue' => $dayAmount,
                'net' => round($dayAmount * 0.90, 2),
            ];
        }

        return [
            'total_revenue' => $totalRevenue,
            'commission' => $commission,
            'net_earnings' => $netEarnings,
            'total_bookings' => $totalBookingsCount,
            'active_bookings' => $activeBookingsCount,
            'daily_earnings' => $dailyEarnings,
        ];
    }

    /**
     * Get system-wide earnings report for Admin.
     */
    public function getAdminStats(): array
    {
        $totalGross = (float) Booking::where('status', BookingStatus::COMPLETED)->sum('amount');
        $totalCommission = round($totalGross * self::COMMISSION_PERCENT, 2);
        $ownerPayouts = round($totalGross - $totalCommission, 2);

        $totalBookings = Booking::count();
        $completedBookings = Booking::where('status', BookingStatus::COMPLETED)->count();
        $cancelledBookings = Booking::where('status', BookingStatus::CANCELLED)->count();

        // Popular areas in Dhaka by booking count
        $popularAreas = DB::table('bookings')
            ->join('parking_spaces', 'bookings.parking_space_id', '=', 'parking_spaces.id')
            ->select('parking_spaces.area', DB::raw('count(bookings.id) as total_bookings'), DB::raw('sum(bookings.amount) as total_revenue'))
            ->groupBy('parking_spaces.area')
            ->orderByDesc('total_bookings')
            ->limit(8)
            ->get();

        return [
            'gross_revenue' => $totalGross,
            'platform_commission' => $totalCommission,
            'owner_payouts' => $ownerPayouts,
            'total_bookings' => $totalBookings,
            'completed_bookings' => $completedBookings,
            'cancelled_bookings' => $cancelledBookings,
            'popular_areas' => $popularAreas,
        ];
    }
}
