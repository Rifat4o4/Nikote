<?php

namespace App\Livewire\Owner;

use App\Enums\ParkingStatus;
use App\Models\BlockedDate;
use App\Models\ParkingPhoto;
use App\Models\ParkingSpace;
use App\Models\Schedule;
use App\Services\EarningService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ParkingSpaceManager extends Component
{
    use WithFileUploads;

    public bool $showFormModal = false;
    public ?int $editingSpaceId = null;

    // Form fields
    public string $title = '';
    public string $address = '';
    public string $area = 'Gulshan';
    public float $latitude = 23.7925;
    public float $longitude = 90.4078;
    public string $vehicle_type = 'sedan';
    public string $size = 'standard';
    public float $price_per_hour = 60.00;
    public ?float $price_per_day = 500.00;
    public string $rules = '';
    public $photo;

    // Schedule manager modal
    public bool $showScheduleModal = false;
    public ?int $schedulingSpaceId = null;
    public array $schedules = [];
    public string $blockedDateInput = '';

    public ?string $flashMessage = null;

    public function openAddModal(): void
    {
        $this->reset(['title', 'address', 'rules', 'photo', 'editingSpaceId']);
        $this->area = 'Gulshan';
        $this->latitude = 23.7925;
        $this->longitude = 90.4078;
        $this->price_per_hour = 60.00;
        $this->price_per_day = 500.00;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $space = ParkingSpace::where('id', $id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $this->editingSpaceId = $space->id;
        $this->title = $space->title;
        $this->address = $space->address;
        $this->area = $space->area;
        $this->latitude = (float) $space->latitude;
        $this->longitude = (float) $space->longitude;
        $this->vehicle_type = $space->vehicle_type;
        $this->size = $space->size;
        $this->price_per_hour = (float) $space->price_per_hour;
        $this->price_per_day = (float) $space->price_per_day;
        $this->rules = $space->rules ?? '';

        $this->showFormModal = true;
    }

    public function saveSpace(): void
    {
        $this->validate([
            'title' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'area' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'price_per_hour' => 'required|numeric|min:10',
            'price_per_day' => 'nullable|numeric',
            'rules' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|max:3072',
        ]);

        $owner = Auth::user();

        if ($this->editingSpaceId) {
            $space = ParkingSpace::where('id', $this->editingSpaceId)
                ->where('owner_id', $owner->id)
                ->firstOrFail();

            $space->update([
                'title' => $this->title,
                'address' => $this->address,
                'formatted_address' => $this->address . ', ' . $this->area . ', Dhaka',
                'area' => $this->area,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'vehicle_type' => $this->vehicle_type,
                'size' => $this->size,
                'price_per_hour' => $this->price_per_hour,
                'price_per_day' => $this->price_per_day,
                'rules' => $this->rules,
            ]);

            $this->flashMessage = 'Parking space updated successfully!';
        } else {
            $space = ParkingSpace::create([
                'owner_id' => $owner->id,
                'title' => $this->title,
                'address' => $this->address,
                'formatted_address' => $this->address . ', ' . $this->area . ', Dhaka',
                'area' => $this->area,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'vehicle_type' => $this->vehicle_type,
                'size' => $this->size,
                'price_per_hour' => $this->price_per_hour,
                'price_per_day' => $this->price_per_day,
                'rules' => $this->rules,
                'status' => ParkingStatus::PENDING, // Submitted for Admin verification
            ]);

            // Create default 7-day schedule (08:00 to 22:00)
            for ($d = 0; $d <= 6; $d++) {
                Schedule::create([
                    'parking_space_id' => $space->id,
                    'day_of_week' => $d,
                    'start_time' => '08:00:00',
                    'end_time' => '22:00:00',
                ]);
            }

            $this->flashMessage = 'Parking space listed! It is now pending admin verification.';
        }

        if ($this->photo) {
            $path = $this->photo->store('parking-photos', 'public');
            ParkingPhoto::create([
                'parking_space_id' => $space->id,
                'path' => $path,
            ]);
        }

        $this->showFormModal = false;
    }

    public function togglePause(int $id): void
    {
        $space = ParkingSpace::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        if ($space->status === ParkingStatus::APPROVED) {
            $space->update(['status' => ParkingStatus::PAUSED]);
            $this->flashMessage = 'Listing paused.';
        } elseif ($space->status === ParkingStatus::PAUSED) {
            $space->update(['status' => ParkingStatus::APPROVED]);
            $this->flashMessage = 'Listing reactivated.';
        }
    }

    public function deleteSpace(int $id): void
    {
        $space = ParkingSpace::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $space->delete();
        $this->flashMessage = 'Parking space deleted successfully.';
    }

    public function render(EarningService $earningService)
    {
        $owner = Auth::user();
        $stats = $earningService->getOwnerStats($owner);

        $spaces = ParkingSpace::where('owner_id', $owner->id)
            ->with(['photos', 'schedules', 'bookings'])
            ->latest()
            ->get();

        return view('livewire.owner.parking-space-manager', [
            'stats' => $stats,
            'spaces' => $spaces,
        ])->layout('components.layouts.app', [
            'title' => 'Owner Portal – Nikote'
        ]);
    }
}
