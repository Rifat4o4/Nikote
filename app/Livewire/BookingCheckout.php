<?php

namespace App\Livewire;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\Payments\PaymentManager;
use Carbon\Carbon;
use Exception;
use Livewire\Component;

class BookingCheckout extends Component
{
    public Booking $booking;
    public string $selectedGateway = 'bkash'; // bkash, nagad, sslcommerz, mock
    public int $remainingSeconds = 600;
    public ?string $errorMessage = null;

    public function mount(Booking $booking): void
    {
        $this->booking = $booking->load(['parkingSpace', 'driver', 'vehicle']);

        if ($this->booking->hold_expires_at) {
            $this->remainingSeconds = max(0, now()->diffInSeconds($this->booking->hold_expires_at, false));
        }

        // Set default to first available
        $available = app(PaymentManager::class)->getAvailableGateways();
        if (!empty($available[0]['id'])) {
            $this->selectedGateway = $available[0]['id'];
        }
    }

    public function processPayment(PaymentManager $paymentManager)
    {
        $this->errorMessage = null;

        if ($this->booking->status !== BookingStatus::PENDING) {
            $this->errorMessage = 'This booking is not in a payable state.';
            return;
        }

        if ($this->booking->isHoldExpired()) {
            $this->errorMessage = 'The 10-minute payment hold has expired. Please select the slot again.';
            return;
        }

        try {
            $gateway = $paymentManager->driver($this->selectedGateway);
            $result = $gateway->initiate($this->booking);

            return redirect()->away($result['redirect_url']);
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(PaymentManager $paymentManager)
    {
        return view('livewire.booking-checkout', [
            'gateways' => $paymentManager->getAvailableGateways(),
        ])->layout('components.layouts.app', [
            'title' => 'Confirm Booking – ' . $this->booking->parkingSpace->title . ' | Nikote'
        ]);
    }
}
