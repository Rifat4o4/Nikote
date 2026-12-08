<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'driver_id',
        'parking_space_id',
        'vehicle_id',
        'start_at',
        'end_at',
        'status',
        'amount',
        'code',
        'hold_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'hold_expires_at' => 'datetime',
            'amount' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->code)) {
                $booking->code = 'NIK-' . strtoupper(Str::random(8));
            }
            if (empty($booking->hold_expires_at) && $booking->status === BookingStatus::PENDING) {
                $booking->hold_expires_at = now()->addMinutes(10);
            }
        });
    }

    public function getTotalAmountAttribute(): float
    {
        return (float) ($this->attributes['amount'] ?? 0);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function parkingSpace(): BelongsTo
    {
        return $this->belongsTo(ParkingSpace::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function complaint(): HasOne
    {
        return $this->hasOne(Complaint::class);
    }

    public function isHoldExpired(): bool
    {
        if ($this->status !== BookingStatus::PENDING) {
            return false;
        }

        return $this->hold_expires_at && $this->hold_expires_at->isPast();
    }

    public function canBeReviewed(): bool
    {
        return $this->status === BookingStatus::COMPLETED && !$this->review()->exists();
    }

    public function calculateRefundAmount(): float
    {
        $now = now();
        $start = $this->start_at;

        // Cancelled 2+ hours before start = 100% refund, otherwise 50%
        if ($now->diffInHours($start, false) >= 2) {
            return (float) $this->amount;
        }

        return round(((float) $this->amount) * 0.50, 2);
    }

    public function getDurationHoursAttribute(): float
    {
        return round($this->start_at->diffInMinutes($this->end_at) / 60, 1);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::CONFIRMED)
                     ->where('start_at', '>', now());
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::ACTIVE);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::COMPLETED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::CANCELLED);
    }
}
