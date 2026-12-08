<?php

namespace App\Services\Payments;

use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BkashGateway implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected string $appKey;
    protected string $appSecret;
    protected string $username;
    protected string $password;
    protected int $timeout;

    public function __construct()
    {
        $config = config('payments.gateways.bkash');
        $this->baseUrl = rtrim($config['base_url'] ?? '', '/');
        $this->appKey = $config['app_key'] ?? '';
        $this->appSecret = $config['app_secret'] ?? '';
        $this->username = $config['username'] ?? '';
        $this->password = $config['password'] ?? '';
        $this->timeout = (int) ($config['timeout'] ?? 30);
    }

    /**
     * Grant or retrieve cached bKash ID Token.
     */
    protected function getToken(): string
    {
        return Cache::remember('bkash_id_token', 3000, function () {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'username' => $this->username,
                    'password' => $this->password,
                ])
                ->post("{$this->baseUrl}/tokenized/checkout/token/grant", [
                    'app_key' => $this->appKey,
                    'app_secret' => $this->appSecret,
                ]);

            if (!$response->successful() || !isset($response['id_token'])) {
                Log::error('bKash token grant failed', ['response' => $response->body()]);
                throw new Exception('bKash authentication failed: ' . ($response['statusMessage'] ?? 'Unknown error'));
            }

            return $response['id_token'];
        });
    }

    public function initiate(Booking $booking): array
    {
        $token = $this->getToken();
        $callbackUrl = route('payment.callback', ['gateway' => 'bkash']);
        $commission = round(((float) $booking->amount) * config('payments.commission_rate', 0.10), 2);

        $payload = [
            'mode' => '0011',
            'payerReference' => $booking->driver->phone ?? '01700000000',
            'callbackURL' => $callbackUrl,
            'amount' => (string) $booking->amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $booking->code,
        ];

        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->appKey,
            ])
            ->post("{$this->baseUrl}/tokenized/checkout/create", $payload);

        $data = $response->json();

        if (!$response->successful() || ($data['statusCode'] ?? null) !== '0000') {
            Log::error('bKash create payment failed', ['data' => $data]);
            throw new Exception('bKash create payment error: ' . ($data['statusMessage'] ?? 'Failed to initiate'));
        }

        $payment = Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'gateway' => PaymentGatewayEnum::BKASH,
            ],
            [
                'method' => 'bkash',
                'gateway_payment_id' => $data['paymentID'],
                'amount' => $booking->amount,
                'commission' => $commission,
                'currency' => 'BDT',
                'status' => PaymentStatus::PENDING,
                'raw_response' => $this->redactSensitive($data),
            ]
        );

        $payment->logEvent('initiate', $this->redactSensitive($payload));

        return [
            'redirect_url' => $data['bkashURL'],
            'payment' => $payment,
        ];
    }

    public function handleCallback(Request $request): Payment
    {
        $paymentId = $request->query('paymentID');
        $status = $request->query('status');

        $payment = Payment::where('gateway', PaymentGatewayEnum::BKASH)
            ->where('gateway_payment_id', $paymentId)
            ->firstOrFail();

        $payment->logEvent('callback', $request->all());

        if ($payment->status === PaymentStatus::PAID) {
            return $payment; // Idempotent check
        }

        if ($status !== 'success') {
            $payment->update([
                'status' => $status === 'cancel' ? PaymentStatus::CANCELLED : PaymentStatus::FAILED,
            ]);
            return $payment;
        }

        // Execute payment server-to-server
        $token = $this->getToken();
        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->appKey,
            ])
            ->post("{$this->baseUrl}/tokenized/checkout/execute", [
                'paymentID' => $paymentId,
            ]);

        $data = $response->json();
        $payment->logEvent('execute', $this->redactSensitive($data ?? []));

        if ($response->successful() && ($data['statusCode'] ?? null) === '0000') {
            $payment->update([
                'status' => PaymentStatus::PAID,
                'txn_id' => $data['trxID'] ?? null,
                'bank_tran_id' => $data['customerMsisdn'] ?? null,
                'paid_at' => now(),
                'raw_response' => $this->redactSensitive($data),
            ]);
        } else {
            $payment->update(['status' => PaymentStatus::FAILED]);
        }

        return $payment;
    }

    public function verify(Payment $payment): bool
    {
        $token = $this->getToken();
        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->appKey,
            ])
            ->post("{$this->baseUrl}/tokenized/checkout/payment/status", [
                'paymentID' => $payment->gateway_payment_id,
            ]);

        $data = $response->json();
        $payment->logEvent('query', $this->redactSensitive($data ?? []));

        return $response->successful() &&
               ($data['statusCode'] ?? null) === '0000' &&
               ($data['transactionStatus'] ?? null) === 'Completed';
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        $token = $this->getToken();
        $payload = [
            'paymentID' => $payment->gateway_payment_id,
            'amount' => (string) $amount,
            'trxID' => $payment->txn_id,
            'sku' => 'Parking Refund',
            'reason' => $reason,
        ];

        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->appKey,
            ])
            ->post("{$this->baseUrl}/tokenized/checkout/payment/refund", $payload);

        $data = $response->json();
        $payment->logEvent('refund', $this->redactSensitive($data ?? []));

        $isSuccess = $response->successful() && ($data['statusCode'] ?? null) === '0000';

        return [
            'success' => $isSuccess,
            'refund_ref' => $data['refundTrxID'] ?? null,
            'raw' => $this->redactSensitive($data ?? []),
        ];
    }

    public function status(Payment $payment): array
    {
        $token = $this->getToken();
        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->appKey,
            ])
            ->post("{$this->baseUrl}/tokenized/checkout/payment/status", [
                'paymentID' => $payment->gateway_payment_id,
            ]);

        return $response->json() ?? [];
    }

    protected function redactSensitive(array $data): array
    {
        $redactKeys = ['app_key', 'app_secret', 'password', 'token', 'id_token', 'refreshToken'];
        foreach ($data as $k => $v) {
            if (in_array($k, $redactKeys, true)) {
                $data[$k] = '***REDACTED***';
            } elseif (is_array($v)) {
                $data[$k] = $this->redactSensitive($v);
            }
        }
        return $data;
    }
}
