<?php

namespace App\Models;

use App\Enums\ParkingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ParkingSpace extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'title',
        'address',
        'formatted_address',
        'place_id',
        'area',
        'latitude',
        'longitude',
        'size',
        'vehicle_type',
        'price_per_hour',
        'price_per_day',
        'rules',
        'status',
        'avg_rating',
    ];

    protected $attributes = [
        'area' => 'Gulshan',
        'vehicle_type' => 'sedan',
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'price_per_hour' => 'decimal:2',
            'price_per_day' => 'decimal:2',
            'avg_rating' => 'decimal:2',
            'status' => ParkingStatus::class,
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ParkingPhoto::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function verifications(): MorphMany
    {
        return $this->morphMany(Verification::class, 'verifiable');
    }

    /**
     * Scope to find parking spaces within a radius (in meters) using the Haversine formula.
     * Returns distance in meters as 'distance' column, sorted nearest first.
     */
    public function scopeNearby(Builder $query, float $latitude, float $longitude, float $radiusMeters = 5000): Builder
    {
        // 6371000 is Earth radius in meters
        $haversine = "(6371000 * acos(
            least(1.0, greatest(-1.0,
                cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            ))
        ))";

        // For SQLite compatibility: if driver is sqlite and trigonometric functions aren't native,
        // we can use standard approximate spherical distance or fallback formula
        if (DB::connection()->getDriverName() === 'sqlite') {
            $pdo = DB::connection()->getPdo();
            if (method_exists($pdo, 'sqliteCreateFunction')) {
                $pdo->sqliteCreateFunction('sin', 'sin', 1);
                $pdo->sqliteCreateFunction('cos', 'cos', 1);
                $pdo->sqliteCreateFunction('acos', fn ($v) => acos(max(-1.0, min(1.0, (float)$v))), 1);
                $pdo->sqliteCreateFunction('radians', 'deg2rad', 1);
                $pdo->sqliteCreateFunction('least', fn ($a, $b) => min($a, $b), 2);
                $pdo->sqliteCreateFunction('greatest', fn ($a, $b) => max($a, $b), 2);
            }
        }

        $radiusVal = (float) $radiusMeters;

        return $query
            ->select('parking_spaces.*')
            ->selectRaw("ROUND({$haversine}, 1) AS distance", [$latitude, $longitude, $latitude])
            ->whereRaw("{$haversine} <= {$radiusVal}", [$latitude, $longitude, $latitude])
            ->orderBy('distance', 'asc');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ParkingStatus::APPROVED);
    }

    public function isAvailableAt(\Carbon\Carbon $start, \Carbon\Carbon $end): bool
    {
        // Check blocked dates
        $dateStr = $start->toDateString();
        if ($this->blockedDates()->where('date', $dateStr)->exists()) {
            return false;
        }

        // Check weekly schedule
        $dayOfWeek = $start->dayOfWeek; // 0 (Sun) to 6 (Sat)
        $schedule = $this->schedules()->where('day_of_week', $dayOfWeek)->first();
        if (!$schedule) {
            return false;
        }

        $reqStartTime = $start->format('H:i:s');
        $reqEndTime = $end->format('H:i:s');

        if ($reqStartTime < $schedule->start_time || $reqEndTime > $schedule->end_time) {
            return false;
        }

        // Check conflicting active/confirmed bookings
        $hasOverlap = $this->bookings()
            ->whereIn('status', [
                \App\Enums\BookingStatus::PENDING,
                \App\Enums\BookingStatus::CONFIRMED,
                \App\Enums\BookingStatus::ACTIVE,
            ])
            ->where(function ($q) {
                $q->whereNull('hold_expires_at')
                  ->orWhere('hold_expires_at', '>', now());
            })
            ->where(function ($q) use ($start, $end) {
                $q->where(function ($sub) use ($start, $end) {
                    $sub->where('start_at', '<', $end)
                        ->where('end_at', '>', $start);
                });
            })
            ->exists();

        return !$hasOverlap;
    }
}
