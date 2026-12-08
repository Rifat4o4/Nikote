<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Services\BookingService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class BookingManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';

    public bool $showCancelModal = false;
    public ?int $selectedBookingId = null;
    public string $cancelReason = 'Administrative cancellation and refund.';

    public ?string $feedbackMessage = null;

    public function openCancelModal(int $id): void
    {
        $this->selectedBookingId = $id;
        $this->cancelReason = 'Administrative cancellation and refund.';
        $this->showCancelModal = true;
    }

    public function executeCancel(BookingService $bookingService): void
    {
        try {
            $booking = Booking::findOrFail($this->selectedBookingId);
            $bookingService->cancelBooking($booking, $this->cancelReason, Auth::user());

            $this->showCancelModal = false;
            $this->feedbackMessage = "Booking {$booking->code} cancelled and refund processed!";
        } catch (Exception $e) {
            $this->feedbackMessage = "Error: " . $e->getMessage();
        }
    }

    public function render()
    {
        $query = Booking::with(['driver', 'parkingSpace', 'payment'])->latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('code', 'like', "%{$this->search}%")
                  ->orWhereHas('driver', fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"))
                  ->orWhereHas('parkingSpace', fn ($sub) => $sub->where('title', 'like', "%{$this->search}%"));
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $bookings = $query->paginate(12);

        return view('livewire.admin.booking-manager', [
            'bookings' => $bookings,
        ])->layout('layouts.admin', [
            'title' => 'Manage Bookings & Refunds | Nikote Admin'
        ]);
    }
}
