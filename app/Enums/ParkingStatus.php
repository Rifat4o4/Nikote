<?php

namespace App\Enums;

enum ParkingStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case PAUSED = 'paused';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::PENDING => 'Pending Review',
            self::APPROVED => 'Approved',
            self::PAUSED => 'Paused',
            self::REJECTED => 'Rejected',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::PENDING => 'amber',
            self::APPROVED => 'teal',
            self::PAUSED => 'blue',
            self::REJECTED => 'rose',
        };
    }
}
