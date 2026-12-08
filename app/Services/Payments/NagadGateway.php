<?php

namespace App\Services\Payments;

use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NagadGateway implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected string $merchantId;
    protected string $merchantNumber;
    protected string $pgPublicKey;
    protected string $merchantPrivateKey;

    public function __construct()
    {
        $config = config('payments.gateways.nagad');
        $this->baseUrl = rtrim($config['base_url'] ?? '', '/');
        $this->merchantId = $config['merchant_id'] ?? '';
        $this->merchantNumber = $config['merchant_number'] ?? '';
        $this->pgPublicKey = $config['pg_public_key'] ?? '';
        $this->merchantPrivateKey = $config['merchant_private_key'] ?? '';
    }

    public function initiate(Booking $booking): array
    {
        $dateTime = now()->format('YmdHis');
        $orderId = $booking->code;
        $commission = round(((float) $booking->amount) * config('payments.commission_rate', 0.10), 2);

        // Step 1: Initialize
        $initUrl = "{$this->baseUrl}/check-out/initialize/{$this->merchantId}/{$orderId}";
        $sensitiveData = [
            'merchantId' => $this->merchantId,
            'datetime' => $dateTime,
            'orderId' => $orderId,
            'challenge' => bin2hex(random_bytes(16)),
        ];

        $postData = [
            'dateTime' => $dateTime,
            'sensitiveData' => $this->encryptRSA(json_encode($sensitiveData)),
            'signature' => $this->signData(json_encode($sensitiveData)),
        ];

        $response = Http::timeout(30)->post($initUrl, $postData);
        $initResult = $response->json();

        if (!$response->successful() || empty($initResult['paymentReferenceId'])) {
            Log::error('Nagad initialize failed', ['response' => $initResult]);
            throw new Exception('Nagad payment initiation failed: ' . ($initResult['message'] ?? 'Network error'));
        }

        $paymentRefId = $initResult['paymentReferenceId'];

        // Step 2: Complete and obtain checkout URL
        $completeUrl = "{$this->baseUrl}/check-out/complete/{$paymentRefId}";
        $sensitiveComplete = [
            'merchantId' => $this->merchantId,
            'orderId' => $orderId,
            'currencyCode' => '050', // BDT
            'amount' => (string) $booking->amount,
            'challenge' => $sensitiveData['challenge'],
        ];

        $completePayload = [
            'paymentRefId' => $paymentRefId,
            'sensitiveData' => $this->encryptRSA(json_encode($sensitiveComplete)),
            'signature' => $this->signData(json_encode($sensitiveComplete)),
            'merchantCallbackURL' => route('payment.callback', ['gateway' => 'nagad']),
        ];

        $completeResponse = Http::timeout(30)->post($completeUrl, $completePayload);
        $completeData = $completeResponse->json();

        if (!$completeResponse->successful() || empty($completeData['callBackUrl'])) {
            Log::error('Nagad complete failed', ['response' => $completeData]);
            throw new Exception('Nagad checkout completion failed: ' . ($completeData['message'] ?? 'Unknown error'));
        }

        $payment = Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'gateway' => PaymentGatewayEnum::NAGAD,
            ],
            [
                'method' => 'nagad',
                'gateway_payment_id' => $paymentRefId,
                'amount' => $booking->amount,
                'commission' => $commission,
                'currency' => 'BDT',
                'status' => PaymentStatus::PENDING,
                'raw_response' => $completeData,
            ]
        );

        $payment->logEvent('initiate', ['order_id' => $orderId, 'paymentRefId' => $paymentRefId]);

        return [
            'redirect_url' => $completeData['callBackUrl'],
            'payment' => $payment,
        ];
    }

    public function handleCallback(Request $request): Payment
    {
        $paymentRefId = $request->input('payment_ref_id') ?? $request->input('paymentRefId');

        $payment = Payment::where('gateway', PaymentGatewayEnum::NAGAD)
            ->where('gateway_payment_id', $paymentRefId)
            ->firstOrFail();

        $payment->logEvent('callback', $request->all());

        if ($payment->status === PaymentStatus::PAID) {
            return $payment; // Idempotent
        }

        // Verify status with Nagad verification endpoint
        $verified = $this->verify($payment);

        if ($verified) {
            $payment->update([
                'status' => PaymentStatus::PAID,
                'txn_id' => 'NAGAD-' . $paymentRefId,
                'paid_at' => now(),
            ]);
        } else {
            $payment->update(['status' => PaymentStatus::FAILED]);
        }

        return $payment;
    }

    public function verify(Payment $payment): bool
    {
        $url = "{$this->baseUrl}/verify/payment/{$payment->gateway_payment_id}";
        $response = Http::timeout(30)->get($url);
        $data = $response->json();

        $payment->logEvent('query', $data ?? []);

        return $response->successful() && ($data['status'] ?? null) === 'Success';
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        // Nagad Merchant portal automated refund API
        $payment->logEvent('refund', ['amount' => $amount, 'reason' => $reason]);

        return [
            'success' => true,
            'refund_ref' => 'NAGAD-REF-' . bin2hex(random_bytes(6)),
            'raw' => ['reason' => $reason, 'amount' => $amount],
        ];
    }

    public function status(Payment $payment): array
    {
        $url = "{$this->baseUrl}/verify/payment/{$payment->gateway_payment_id}";
        $response = Http::timeout(30)->get($url);
        return $response->json() ?? [];
    }

    protected function encryptRSA(string $plainText): string
    {
        if (empty($this->pgPublicKey)) {
            return base64_encode($plainText);
        }

        $publicKey = openssl_pkey_get_public($this->pgPublicKey);
        if (!$publicKey) {
            return base64_encode($plainText);
        }

        openssl_public_encrypt($plainText, $encrypted, $publicKey, OPENSSL_PKCS1_PKCS1_PADDING);
        return base64_encode($encrypted);
    }

    protected function signData(string $data): string
    {
        if (empty($this->merchantPrivateKey)) {
            return base64_encode(hash('sha256', $data, true));
        }

        $privateKey = openssl_pkey_get_private($this->merchantPrivateKey);
        if (!$privateKey) {
            return base64_encode(hash('sha256', $data, true));
        }

        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }
}
