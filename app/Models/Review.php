<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'parking_space_id',
        'driver_id',
        'rating',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function parkingSpace(): BelongsTo
    {
        return $this->belongsTo(ParkingSpace::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    protected static function booted(): void
    {
        static::saved(function (Review $review) {
            // Recalculate average rating for parking space
            $avg = Review::where('parking_space_id', $review->parking_space_id)->avg('rating');
            $review->parkingSpace()->update(['avg_rating' => round($avg ?? 0.0, 2)]);
        });
    }
}
