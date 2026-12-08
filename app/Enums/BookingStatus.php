<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Payment',
            self::CONFIRMED => 'Confirmed',
            self::ACTIVE => 'Active Parking',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function canTransitionTo(self $target): bool
    {
        if ($this === $target) {
            return true;
        }

        return match ($this) {
            self::PENDING => in_array($target, [self::CONFIRMED, self::CANCELLED], true),
            self::CONFIRMED => in_array($target, [self::ACTIVE, self::CANCELLED], true),
            self::ACTIVE => in_array($target, [self::COMPLETED, self::CANCELLED], true),
            self::COMPLETED => false,
            self::CANCELLED => false,
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-500/20 text-amber-400 border border-amber-500/30',
            self::CONFIRMED => 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30',
            self::ACTIVE => 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30',
            self::COMPLETED => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
            self::CANCELLED => 'bg-rose-500/20 text-rose-400 border border-rose-500/30',
        };
    }
}
