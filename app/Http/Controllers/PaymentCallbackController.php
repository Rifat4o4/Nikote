<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\Payments\PaymentManager;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function __construct(
        protected PaymentManager $paymentManager,
        protected BookingService $bookingService
    ) {}

    /**
     * Universal callback route for gateways (GET & POST).
     */
    public function handle(Request $request, string $gateway): RedirectResponse
    {
        try {
            $driver = $this->paymentManager->driver($gateway);
            $payment = $driver->handleCallback($request);

            $payment->logEvent("callback.{$gateway}", $request->all(), $request->ip());

            if ($payment->status === PaymentStatus::PAID) {
                // Confirm booking inside DB transaction with late-payment check
                $booking = $this->bookingService->confirmBooking($payment->booking, $payment);

                return redirect()->route('booking.success', ['code' => $booking->code])
                    ->with('success', __('Payment confirmed successfully!'));
            }

            if ($payment->status === PaymentStatus::CANCELLED) {
                return redirect()->route('booking.checkout', ['booking' => $payment->booking_id])
                    ->with('warning', __('Payment was cancelled. You can retry with another method.'));
            }

            return redirect()->route('booking.checkout', ['booking' => $payment->booking_id])
                ->with('error', __('Payment failed. Please try again.'));

        } catch (Exception $e) {
            Log::error('Payment callback error: ' . $e->getMessage(), ['gateway' => $gateway, 'request' => $request->all()]);

            $bookingId = $request->input('booking_id') ?? $request->query('booking_id');
            if ($bookingId) {
                return redirect()->route('booking.checkout', ['booking' => $bookingId])
                    ->with('error', $e->getMessage());
            }

            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }

    /**
     * IPN Webhook route for server-to-server notifications.
     */
    public function ipn(Request $request, string $gateway): Response
    {
        Log::info("Payment IPN received for gateway: {$gateway}", ['payload' => $request->all()]);

        try {
            $driver = $this->paymentManager->driver($gateway);
            $payment = $driver->handleCallback($request);

            $payment->logEvent("callback.{$gateway}", $request->all(), $request->ip());

            if ($payment->status === PaymentStatus::PAID) {
                $this->bookingService->confirmBooking($payment->booking, $payment);
            }

            return response('IPN PROCESSED', 200);
        } catch (Exception $e) {
            Log::error("IPN error [{$gateway}]: " . $e->getMessage());
            return response('IPN ERROR: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Mock Checkout Simulation screen for local development.
     */
    public function mockCheckout(Request $request, int $payment_id)
    {
        $payment = Payment::with(['booking.parkingSpace', 'booking.driver'])->findOrFail($payment_id);

        return view('payment.mock-checkout', compact('payment'));
    }
}
