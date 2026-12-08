<?php

namespace App\Services\Payments;

use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MockGateway implements PaymentGatewayInterface
{
    public function initiate(Booking $booking): array
    {
        $commission = round(((float) $booking->amount) * config('payments.commission_rate', 0.10), 2);

        $payment = Payment::firstOrCreate(
            [
                'booking_id' => $booking->id,
                'gateway' => PaymentGatewayEnum::MOCK,
            ],
            [
                'method' => 'mock_simulated',
                'amount' => $booking->amount,
                'commission' => $commission,
                'currency' => 'BDT',
                'status' => PaymentStatus::PENDING,
                'gateway_payment_id' => 'MOCK-PAY-' . strtoupper(Str::random(10)),
            ]
        );

        $payment->logEvent('initiate', [
            'booking_id' => $booking->id,
            'amount' => $booking->amount,
            'gateway_payment_id' => $payment->gateway_payment_id,
        ]);

        $redirectUrl = route('payment.mock.checkout', ['payment_id' => $payment->id]);

        return [
            'redirect_url' => $redirectUrl,
            'payment' => $payment,
        ];
    }

    public function handleCallback(Request $request): Payment
    {
        $paymentId = $request->input('payment_id');
        $statusInput = $request->input('status', 'success');

        $payment = Payment::with('booking')->findOrFail($paymentId);

        $payment->logEvent('callback', $request->all());

        if ($payment->status === PaymentStatus::PAID) {
            return $payment; // Idempotent
        }

        if ($statusInput === 'success') {
            $payment->update([
                'status' => PaymentStatus::PAID,
                'txn_id' => 'TXN-MOCK-' . strtoupper(Str::random(12)),
                'bank_tran_id' => 'BANK-' . rand(10000000, 99999999),
                'paid_at' => now(),
                'raw_response' => [
                    'status' => 'Successful',
                    'mock' => true,
                    'timestamp' => now()->toIso8601String(),
                ],
            ]);
        } elseif ($statusInput === 'cancel') {
            $payment->update(['status' => PaymentStatus::CANCELLED]);
        } else {
            $payment->update(['status' => PaymentStatus::FAILED]);
        }

        return $payment;
    }

    public function verify(Payment $payment): bool
    {
        return $payment->status === PaymentStatus::PAID;
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        $refundRef = 'REF-MOCK-' . strtoupper(Str::random(10));

        $payment->logEvent('refund', [
            'amount' => $amount,
            'reason' => $reason,
            'refund_ref' => $refundRef,
        ]);

        return [
            'success' => true,
            'refund_ref' => $refundRef,
            'raw' => [
                'status' => 'Completed',
                'amount' => $amount,
                'reason' => $reason,
            ],
        ];
    }

    public function status(Payment $payment): array
    {
        return [
            'gateway_status' => $payment->status->value,
            'amount' => $payment->amount,
            'txn_id' => $payment->txn_id,
            'paid_at' => $payment->paid_at?->toIso8601String(),
        ];
    }
}
