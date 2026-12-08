<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function view(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin() || $complaint->raised_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function resolve(User $user): bool
    {
        return $user->isAdmin();
    }
}
