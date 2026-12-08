<?php

namespace App\Livewire\Admin;

use App\Models\Payment;
use App\Models\PaymentEvent;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentMonitor extends Component
{
    use WithPagination;

    public string $search = '';
    public string $gatewayFilter = 'all';

    public bool $showEventModal = false;
    public ?Payment $inspectedPayment = null;
    public $events = [];

    public function viewEvents(int $paymentId): void
    {
        $this->inspectedPayment = Payment::with('booking')->findOrFail($paymentId);
        $this->events = PaymentEvent::where('payment_id', $paymentId)->latest('created_at')->get();
        $this->showEventModal = true;
    }

    public function render()
    {
        $query = Payment::with(['booking.driver', 'booking.parkingSpace', 'refunds'])->latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('txn_id', 'like', "%{$this->search}%")
                  ->orWhere('gateway_payment_id', 'like', "%{$this->search}%")
                  ->orWhereHas('booking', fn ($sub) => $sub->where('code', 'like', "%{$this->search}%"));
            });
        }

        if ($this->gatewayFilter !== 'all') {
            $query->where('gateway', $this->gatewayFilter);
        }

        $payments = $query->paginate(12);

        return view('livewire.admin.payment-monitor', [
            'payments' => $payments,
        ])->layout('layouts.admin', [
            'title' => 'Payments & Event Logs | Nikote Admin'
        ]);
    }
}
