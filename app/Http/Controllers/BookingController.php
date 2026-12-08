<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Services\BookingService;
use App\Services\Maps\GoogleMapsService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected GoogleMapsService $googleMapsService
    ) {}

    public function show(ParkingSpace $parkingSpace): View
    {
        $space = $parkingSpace->load(['photos', 'schedules', 'reviews.driver']);
        return view('parking.show', compact('space'));
    }

    public function hold(Request $request, ParkingSpace $parkingSpace): RedirectResponse
    {
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            // Auto login or redirect to login with intent
            return redirect()->route('login')->with('warning', 'Please login or register to reserve this parking slot.');
        }

        try {
            $startAt = Carbon::parse($validated['date'] . ' ' . $validated['start_time']);
            $endAt = Carbon::parse($validated['date'] . ' ' . $validated['end_time']);

            $booking = $this->bookingService->createHoldBooking(
                $user,
                $parkingSpace,
                $startAt,
                $endAt,
                $user->vehicles()->first()?->id
            );

            return redirect()->route('booking.checkout', $booking->id);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function success(string $code): View
    {
        $booking = Booking::where('code', $code)
            ->with(['parkingSpace.owner', 'driver', 'payment'])
            ->firstOrFail();

        return view('booking.success', compact('booking'));
    }

    public function navigate(Booking $booking): View
    {
        $booking->load(['parkingSpace.owner', 'driver']);

        // Default Dhaka origin or driver coordinates
        $originLat = 23.7800;
        $originLng = 90.4100;
        $destLat = (float) $booking->parkingSpace->latitude;
        $destLng = (float) $booking->parkingSpace->longitude;

        $routeInfo = $this->googleMapsService->computeRoutes($originLat, $originLng, $destLat, $destLng);

        return view('booking.navigate', compact('booking', 'routeInfo'));
    }
}
