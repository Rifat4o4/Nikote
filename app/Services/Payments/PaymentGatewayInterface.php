<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Initiate payment session with gateway and return redirect URL or payload.
     *
     * @return array{redirect_url: string, payment: Payment}
     */
    public function initiate(Booking $booking): array;

    /**
     * Handle incoming callback/redirect from gateway.
     */
    public function handleCallback(Request $request): Payment;

    /**
     * Server-to-server verification / validation of payment.
     */
    public function verify(Payment $payment): bool;

    /**
     * Execute refund through gateway.
     *
     * @return array{success: bool, refund_ref: ?string, raw: array}
     */
    public function refund(Payment $payment, float $amount, string $reason): array;

    /**
     * Query transaction status from gateway.
     */
    public function status(Payment $payment): array;
}
