<?php

namespace App\Livewire\Driver;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Review;
use App\Services\BookingService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyBookings extends Component
{
    public string $tab = 'all'; // all, upcoming, active, completed, cancelled

    // Review modal state
    public bool $showReviewModal = false;
    public ?int $reviewBookingId = null;
    public int $rating = 5;
    public string $comment = '';

    // Complaint modal state
    public bool $showComplaintModal = false;
    public ?int $complaintBookingId = null;
    public string $complaintDescription = '';

    public ?string $feedbackMessage = null;

    public function openReview(int $bookingId): void
    {
        $this->reviewBookingId = $bookingId;
        $this->rating = 5;
        $this->comment = '';
        $this->showReviewModal = true;
    }

    public function submitReview(): void
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $booking = Booking::where('id', $this->reviewBookingId)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'parking_space_id' => $booking->parking_space_id,
                'driver_id' => Auth::id(),
                'rating' => $this->rating,
                'comment' => $this->comment,
            ]
        );

        // Recalculate average rating on parking space
        $newAvg = Review::where('parking_space_id', $booking->parking_space_id)->avg('rating');
        if ($newAvg) {
            $booking->parkingSpace()->update(['avg_rating' => round($newAvg, 2)]);
        }

        $this->showReviewModal = false;
        $this->feedbackMessage = 'Thank you! Your review has been published.';
    }

    public function openComplaint(int $bookingId): void
    {
        $this->complaintBookingId = $bookingId;
        $this->complaintDescription = '';
        $this->showComplaintModal = true;
    }

    public function submitComplaint(): void
    {
        $this->validate([
            'complaintDescription' => 'required|string|min:10|max:1000',
        ]);

        Complaint::create([
            'booking_id' => $this->complaintBookingId,
            'raised_by' => Auth::id(),
            'description' => $this->complaintDescription,
        ]);

        $this->showComplaintModal = false;
        $this->feedbackMessage = 'Your complaint has been submitted. Our support team will review it shortly.';
    }

    public function cancelBooking(int $bookingId, BookingService $bookingService): void
    {
        try {
            $booking = Booking::where('id', $bookingId)
                ->where('driver_id', Auth::id())
                ->firstOrFail();

            $bookingService->cancelBooking($booking, 'Driver cancelled via dashboard', Auth::user());
            $this->feedbackMessage = 'Booking cancelled successfully. Refund has been initiated.';
        } catch (Exception $e) {
            $this->feedbackMessage = 'Cancellation failed: ' . $e->getMessage();
        }
    }

    public function render()
    {
        $query = Booking::where('driver_id', Auth::id())
            ->with(['parkingSpace', 'payment', 'review', 'complaint'])
            ->latest();

        if ($this->tab === 'upcoming') {
            $query->where('status', BookingStatus::CONFIRMED)->where('start_at', '>', now());
        } elseif ($this->tab === 'active') {
            $query->where('status', BookingStatus::ACTIVE);
        } elseif ($this->tab === 'completed') {
            $query->where('status', BookingStatus::COMPLETED);
        } elseif ($this->tab === 'cancelled') {
            $query->where('status', BookingStatus::CANCELLED);
        }

        $bookings = $query->paginate(10);

        return view('livewire.driver.my-bookings', [
            'bookings' => $bookings,
        ])->layout('components.layouts.app', [
            'title' => 'My Bookings | Nikote'
        ]);
    }
}
