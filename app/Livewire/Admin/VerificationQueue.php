<?php

namespace App\Livewire\Admin;

use App\Enums\ParkingStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\ParkingSpace;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class VerificationQueue extends Component
{
    public string $tab = 'spaces'; // 'spaces' or 'owners'
    public ?string $feedbackMessage = null;

    public function approveOwner(int $userId): void
    {
        $user = User::where('id', $userId)->where('role', UserRole::OWNER)->firstOrFail();
        $user->update(['status' => UserStatus::ACTIVE]);

        Verification::create([
            'verifiable_type' => User::class,
            'verifiable_id' => $user->id,
            'admin_id' => Auth::id(),
            'status' => 'approved',
        ]);

        AuditLog::log('verification.owner_approved', ['user_id' => $user->id]);
        $this->feedbackMessage = "Owner {$user->name} has been verified and activated.";
    }

    public function rejectOwner(int $userId, string $reason = 'NID documents unclear'): void
    {
        $user = User::where('id', $userId)->where('role', UserRole::OWNER)->firstOrFail();
        $user->update(['status' => UserStatus::SUSPENDED]);

        Verification::create([
            'verifiable_type' => User::class,
            'verifiable_id' => $user->id,
            'admin_id' => Auth::id(),
            'status' => 'rejected',
            'reason' => $reason,
        ]);

        AuditLog::log('verification.owner_rejected', ['user_id' => $user->id, 'reason' => $reason]);
        $this->feedbackMessage = "Owner {$user->name} was rejected.";
    }

    public function approveSpace(int $spaceId): void
    {
        $space = ParkingSpace::findOrFail($spaceId);
        $space->update(['status' => ParkingStatus::APPROVED]);

        Verification::create([
            'verifiable_type' => ParkingSpace::class,
            'verifiable_id' => $space->id,
            'admin_id' => Auth::id(),
            'status' => 'approved',
        ]);

        AuditLog::log('verification.space_approved', ['space_id' => $space->id]);
        $this->feedbackMessage = "Parking space '{$space->title}' has been approved and is now public!";
    }

    public function rejectSpace(int $spaceId, string $reason = 'Inaccurate address or safety guidelines'): void
    {
        $space = ParkingSpace::findOrFail($spaceId);
        $space->update(['status' => ParkingStatus::REJECTED]);

        Verification::create([
            'verifiable_type' => ParkingSpace::class,
            'verifiable_id' => $space->id,
            'admin_id' => Auth::id(),
            'status' => 'rejected',
            'reason' => $reason,
        ]);

        AuditLog::log('verification.space_rejected', ['space_id' => $space->id, 'reason' => $reason]);
        $this->feedbackMessage = "Parking space '{$space->title}' was rejected.";
    }

    public function render()
    {
        $pendingSpaces = ParkingSpace::where('status', ParkingStatus::PENDING)
            ->with(['owner', 'photos'])
            ->latest()
            ->get();

        $pendingOwners = User::where('role', UserRole::OWNER)
            ->where('status', UserStatus::PENDING)
            ->latest()
            ->get();

        return view('livewire.admin.verification-queue', [
            'pendingSpaces' => $pendingSpaces,
            'pendingOwners' => $pendingOwners,
        ])->layout('layouts.admin', [
            'title' => 'Verification Queue | Nikote Admin'
        ]);
    }
}
