<?php

namespace App\Models;

use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'gateway',
        'method',
        'txn_id',
        'gateway_payment_id',
        'bank_tran_id',
        'amount',
        'commission',
        'currency',
        'status',
        'paid_at',
        'raw_response',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'commission' => 'decimal:2',
            'paid_at' => 'datetime',
            'raw_response' => 'array',
            'gateway' => PaymentGatewayEnum::class,
            'status' => PaymentStatus::class,
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PaymentEvent::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function logEvent(string $type, array $payload, ?string $ip = null): PaymentEvent
    {
        $redacted = $this->redactSensitivePayload($payload);

        return $this->events()->create([
            'type' => $type,
            'payload' => $redacted,
            'ip' => $ip ?? request()->ip(),
            'created_at' => now(),
        ]);
    }

    protected function redactSensitivePayload(array $payload): array
    {
        $sensitiveKeys = ['password', 'secret', 'app_secret', 'token', 'id_token', 'refresh_token', 'private_key', 'store_password', 'card_number', 'cvv', 'pin'];

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $payload[$key] = $this->redactSensitivePayload($value);
            } elseif (in_array(strtolower((string)$key), $sensitiveKeys, true)) {
                $payload[$key] = '***REDACTED***';
            }
        }

        return $payload;
    }
}
