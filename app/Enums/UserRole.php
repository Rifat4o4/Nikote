<?php

namespace App\Enums;

enum UserRole: string
{
    case DRIVER = 'driver';
    case OWNER = 'owner';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::DRIVER => 'Driver',
            self::OWNER => 'Space Owner',
            self::ADMIN => 'Administrator',
        };
    }
}
