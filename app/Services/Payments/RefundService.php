<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Refund;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefundService
{
    public function __construct(
        protected PaymentManager $paymentManager
    ) {}

    /**
     * Process a refund for a confirmed payment through the original gateway.
     */
    public function refund(Payment $payment, float $amount, string $reason): Refund
    {
        return DB::transaction(function () use ($payment, $amount, $reason) {
            $refund = Refund::create([
                'payment_id' => $payment->id,
                'amount' => $amount,
                'reason' => $reason,
                'status' => RefundStatus::PENDING,
            ]);

            try {
                $gateway = $this->paymentManager->driver($payment->gateway->value);
                $result = $gateway->refund($payment, $amount, $reason);

                if ($result['success'] ?? false) {
                    $refund->update([
                        'status' => RefundStatus::REFUNDED,
                        'gateway_refund_ref' => $result['refund_ref'] ?? null,
                        'processed_at' => now(),
                    ]);

                    $payment->update([
                        'status' => PaymentStatus::REFUNDED,
                    ]);

                    AuditLog::log('payment.refunded', [
                        'payment_id' => $payment->id,
                        'refund_id' => $refund->id,
                        'amount' => $amount,
                        'refund_ref' => $result['refund_ref'] ?? null,
                    ]);
                } else {
                    $refund->update(['status' => RefundStatus::FAILED]);
                    Log::error('Gateway refund returned failure', ['result' => $result]);
                }
            } catch (Exception $e) {
                $refund->update(['status' => RefundStatus::FAILED]);
                Log::error('Gateway refund exception', ['error' => $e->getMessage()]);
                throw $e;
            }

            return $refund;
        });
    }

    /**
     * Scheduler worker: Poll and reconcile pending refunds with gateways.
     */
    public function reconcilePendingRefunds(): int
    {
        $pendingRefunds = Refund::where('status', RefundStatus::PROCESSING)
            ->with('payment')
            ->get();

        $reconciled = 0;
        foreach ($pendingRefunds as $refund) {
            try {
                $gateway = $this->paymentManager->driver($refund->payment->gateway->value);
                $status = $gateway->status($refund->payment);

                if (($status['refund_status'] ?? '') === 'Completed') {
                    $refund->update([
                        'status' => RefundStatus::REFUNDED,
                        'processed_at' => now(),
                    ]);
                    $reconciled++;
                }
            } catch (Exception $e) {
                Log::warning('Refund reconciliation error', ['refund_id' => $refund->id, 'error' => $e->getMessage()]);
            }
        }

        return $reconciled;
    }
}
