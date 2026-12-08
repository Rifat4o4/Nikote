<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = 'all';
    public ?string $feedbackMessage = null;

    public function toggleStatus(int $userId): void
    {
        $user = User::findOrFail($userId);

        if ($user->status === UserStatus::ACTIVE) {
            $user->update(['status' => UserStatus::SUSPENDED]);
            AuditLog::log('user.suspended', ['user_id' => $user->id]);
            $this->feedbackMessage = "User {$user->name} has been suspended.";
        } else {
            $user->update(['status' => UserStatus::ACTIVE]);
            AuditLog::log('user.reactivated', ['user_id' => $user->id]);
            $this->feedbackMessage = "User {$user->name} has been reactivated.";
        }
    }

    public function render()
    {
        $query = User::with(['vehicles', 'parkingSpaces'])->latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%");
            });
        }

        if ($this->roleFilter !== 'all') {
            $query->where('role', $this->roleFilter);
        }

        $users = $query->paginate(12);

        return view('livewire.admin.user-manager', [
            'users' => $users,
        ])->layout('layouts.admin', [
            'title' => 'User Management | Nikote Admin'
        ]);
    }
}
