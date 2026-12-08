<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParkingSpaceResource;
use App\Models\Booking;
use App\Models\ParkingSpace;
use App\Services\BookingService;
use App\Services\Payments\PaymentManager;
use App\Services\SearchService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchApiController extends Controller
{
    public function search(Request $request, SearchService $searchService): JsonResponse
    {
        $filters = $request->validate([
            'lat' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric',
            'date' => 'nullable|date',
            'start' => 'nullable|string',
            'end' => 'nullable|string',
            'min_price' => 'nullable|numeric',
            'max_price' => 'nullable|numeric',
            'vehicle_type' => 'nullable|string',
            'area' => 'nullable|string',
        ]);

        $lat = $request->input('lat') ?? $request->input('latitude') ?? 23.7925;
        $lng = $request->input('lng') ?? $request->input('longitude') ?? 90.4078;

        $results = $searchService->search([
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $filters['radius'] ?? 1000,
            'date' => $filters['date'] ?? null,
            'start_time' => $filters['start'] ?? null,
            'end_time' => $filters['end'] ?? null,
            'min_price' => $filters['min_price'] ?? null,
            'max_price' => $filters['max_price'] ?? null,
            'vehicle_type' => $filters['vehicle_type'] ?? 'all',
            'area' => $filters['area'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'count' => $results->count(),
            'data' => $results,
        ]);
    }

    public function initiatePayment(Request $request, PaymentManager $paymentManager): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'gateway' => 'required|string|in:bkash,nagad,sslcommerz,mock',
        ]);

        $booking = Booking::with('parkingSpace', 'driver')->findOrFail($validated['booking_id']);

        try {
            $gateway = $paymentManager->driver($validated['gateway']);
            $result = $gateway->initiate($booking);

            return response()->json([
                'success' => true,
                'redirect_url' => $result['redirect_url'],
                'payment_id' => $result['payment']->id,
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function paymentStatus(Request $request, int $id, PaymentManager $paymentManager): JsonResponse
    {
        $booking = Booking::with('payment')->findOrFail($id);
        if (!$booking->payment) {
            return response()->json(['success' => false, 'message' => 'No payment record found'], 404);
        }

        $gateway = $paymentManager->driver($booking->payment->gateway->value);
        $status = $gateway->status($booking->payment);

        return response()->json([
            'success' => true,
            'booking_status' => $booking->status->value,
            'payment_status' => $booking->payment->status->value,
            'gateway_status' => $status,
        ]);
    }
}
