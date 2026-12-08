<?php

namespace App\Policies;

use App\Models\ParkingSpace;
use App\Models\User;

class ParkingSpacePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ParkingSpace $parkingSpace): bool
    {
        // Public can view approved spaces; owner can view their own; admin can view all
        if ($parkingSpace->status === \App\Enums\ParkingStatus::APPROVED) {
            return true;
        }

        if (!$user) {
            return false;
        }

        return $user->isAdmin() || $parkingSpace->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isAdmin();
    }

    public function update(User $user, ParkingSpace $parkingSpace): bool
    {
        return $user->isAdmin() || $parkingSpace->owner_id === $user->id;
    }

    public function delete(User $user, ParkingSpace $parkingSpace): bool
    {
        return $user->isAdmin() || $parkingSpace->owner_id === $user->id;
    }
}
