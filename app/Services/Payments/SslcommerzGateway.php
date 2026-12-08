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

class SslcommerzGateway implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected string $storeId;
    protected string $storePassword;
    protected bool $isSandbox;

    public function __construct()
    {
        $config = config('payments.gateways.sslcommerz');
        $this->isSandbox = (bool) ($config['sandbox'] ?? true);
        $this->storeId = $config['store_id'] ?? '';
        $this->storePassword = $config['store_password'] ?? '';
        $this->baseUrl = rtrim($config['base_url'] ?? 'https://sandbox.sslcommerz.com', '/');
    }

    public function initiate(Booking $booking): array
    {
        $tranId = $booking->code;
        $commission = round(((float) $booking->amount) * config('payments.commission_rate', 0.10), 2);

        $payload = [
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'total_amount' => (string) $booking->amount,
            'currency' => 'BDT',
            'tran_id' => $tranId,
            'success_url' => route('payment.callback', ['gateway' => 'sslcommerz', 'status' => 'success']),
            'fail_url' => route('payment.callback', ['gateway' => 'sslcommerz', 'status' => 'fail']),
            'cancel_url' => route('payment.callback', ['gateway' => 'sslcommerz', 'status' => 'cancel']),
            'ipn_url' => route('payment.ipn', ['gateway' => 'sslcommerz']),
            'cus_name' => $booking->driver->name ?? 'Nikote Driver',
            'cus_email' => $booking->driver->email ?? 'driver@nikote.com',
            'cus_add1' => 'Dhaka',
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'cus_phone' => $booking->driver->phone ?? '01700000000',
            'shipping_method' => 'NO',
            'product_name' => 'Nikote Parking Reservation',
            'product_category' => 'Service',
            'product_profile' => 'general',
        ];

        $response = Http::asForm()->timeout(30)->post("{$this->baseUrl}/gwprocess/v4/api.php", $payload);
        $data = $response->json();

        if (!$response->successful() || ($data['status'] ?? null) !== 'SUCCESS' || empty($data['GatewayPageURL'])) {
            Log::error('SSLCommerz session creation failed', ['data' => $data]);
            throw new Exception('SSLCommerz gateway session error: ' . ($data['failedreason'] ?? 'Initialization failed'));
        }

        $payment = Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'gateway' => PaymentGatewayEnum::SSLCOMMERZ,
            ],
            [
                'method' => 'card',
                'gateway_payment_id' => $data['sessionkey'] ?? $tranId,
                'amount' => $booking->amount,
                'commission' => $commission,
                'currency' => 'BDT',
                'status' => PaymentStatus::PENDING,
                'raw_response' => $this->redactSensitive($data),
            ]
        );

        $payment->logEvent('initiate', $this->redactSensitive($payload));

        return [
            'redirect_url' => $data['GatewayPageURL'],
            'payment' => $payment,
        ];
    }

    public function handleCallback(Request $request): Payment
    {
        $tranId = $request->input('tran_id');
        $valId = $request->input('val_id');
        $status = $request->input('status');

        $payment = Payment::where('gateway', PaymentGatewayEnum::SSLCOMMERZ)
            ->whereHas('booking', function ($q) use ($tranId) {
                $q->where('code', $tranId);
            })
            ->firstOrFail();

        $payment->logEvent('callback', $request->all());

        if ($payment->status === PaymentStatus::PAID) {
            return $payment; // Idempotent
        }

        if ($status !== 'VALID' && $status !== 'VALIDATED') {
            $payment->update([
                'status' => $status === 'CANCELLED' ? PaymentStatus::CANCELLED : PaymentStatus::FAILED,
            ]);
            return $payment;
        }

        // Server-to-server validation call (source of truth check)
        $isValid = $this->validateOrder($valId);

        if ($isValid) {
            $payment->update([
                'status' => PaymentStatus::PAID,
                'txn_id' => $tranId,
                'bank_tran_id' => $request->input('bank_tran_id'),
                'method' => $request->input('card_type', 'card'),
                'paid_at' => now(),
                'raw_response' => $this->redactSensitive($request->all()),
            ]);
        } else {
            $payment->update(['status' => PaymentStatus::FAILED]);
        }

        return $payment;
    }

    /**
     * Server-to-server order validation using val_id.
     */
    public function validateOrder(string $valId): bool
    {
        $url = "{$this->baseUrl}/validator/api/validationserverAPI.php";

        $response = Http::timeout(30)->get($url, [
            'val_id' => $valId,
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'v' => 1,
            'format' => 'json',
        ]);

        $data = $response->json();

        return $response->successful() &&
               in_array($data['status'] ?? '', ['VALID', 'VALIDATED'], true);
    }

    public function verify(Payment $payment): bool
    {
        if (!$payment->bank_tran_id) {
            return false;
        }

        $url = "{$this->baseUrl}/validator/api/merchantTransIDvalidationAPI.php";
        $response = Http::timeout(30)->get($url, [
            'tran_id' => $payment->txn_id,
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'format' => 'json',
        ]);

        $data = $response->json();
        $payment->logEvent('query', $data ?? []);

        return $response->successful() && ($data['APIConnect'] ?? '') === 'DONE';
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        $url = "{$this->baseUrl}/validator/api/merchantTransIDvalidationAPI.php";

        $payload = [
            'refund_amount' => (string) $amount,
            'refund_remarks' => $reason,
            'bank_tran_id' => $payment->bank_tran_id,
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'v' => 1,
            'format' => 'json',
        ];

        $response = Http::timeout(30)->get($url, $payload);
        $data = $response->json();

        $payment->logEvent('refund', $data ?? []);

        $isSuccess = $response->successful() && ($data['status'] ?? '') === 'success';

        return [
            'success' => $isSuccess,
            'refund_ref' => $data['refund_ref_id'] ?? null,
            'raw' => $data ?? [],
        ];
    }

    public function status(Payment $payment): array
    {
        $url = "{$this->baseUrl}/validator/api/merchantTransIDvalidationAPI.php";
        $response = Http::timeout(30)->get($url, [
            'tran_id' => $payment->txn_id,
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'format' => 'json',
        ]);

        return $response->json() ?? [];
    }

    protected function redactSensitive(array $data): array
    {
        $redactKeys = ['store_passwd', 'password', 'card_no', 'cvv'];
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
