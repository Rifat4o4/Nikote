<?php

namespace App\Livewire\Admin;

use App\Enums\ComplaintStatus;
use App\Models\AuditLog;
use App\Models\Complaint;
use Livewire\Component;
use Livewire\WithPagination;

class ComplaintManager extends Component
{
    use WithPagination;

    public string $statusFilter = 'all';

    public bool $showResolveModal = false;
    public ?int $selectedComplaintId = null;
    public string $resolutionNote = '';

    public ?string $feedbackMessage = null;

    public function openResolveModal(int $id): void
    {
        $complaint = Complaint::findOrFail($id);
        $this->selectedComplaintId = $complaint->id;
        $this->resolutionNote = $complaint->resolution ?? 'Issue verified with space owner. Driver compensated with parking credits.';
        $this->showResolveModal = true;
    }

    public function resolveComplaint(): void
    {
        $complaint = Complaint::findOrFail($this->selectedComplaintId);
        $complaint->update([
            'status' => ComplaintStatus::RESOLVED,
            'resolution' => $this->resolutionNote,
        ]);

        AuditLog::log('complaint.resolved', ['complaint_id' => $complaint->id, 'resolution' => $this->resolutionNote]);

        $this->showResolveModal = false;
        $this->feedbackMessage = "Complaint #{$complaint->id} marked as resolved.";
    }

    public function dismissComplaint(int $id): void
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => ComplaintStatus::DISMISSED]);

        AuditLog::log('complaint.dismissed', ['complaint_id' => $complaint->id]);
        $this->feedbackMessage = "Complaint #{$complaint->id} dismissed.";
    }

    public function render()
    {
        $query = Complaint::with(['booking.parkingSpace', 'complainant'])->latest();

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $complaints = $query->paginate(10);

        return view('livewire.admin.complaint-manager', [
            'complaints' => $complaints,
        ])->layout('layouts.admin', [
            'title' => 'Complaints Support | Nikote Admin'
        ]);
    }
}
