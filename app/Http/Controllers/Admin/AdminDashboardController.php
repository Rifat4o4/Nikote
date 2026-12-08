<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\ParkingStatus;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\ParkingSpace;
use App\Models\Payment;
use App\Models\User;
use App\Services\EarningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected EarningService $earningService
    ) {}

    public function index(): View
    {
        $stats = $this->earningService->getAdminStats();

        $pendingOwnersCount = User::where('role', 'owner')->where('status', UserStatus::PENDING)->count();
        $pendingSpacesCount = ParkingSpace::where('status', ParkingStatus::PENDING)->count();
        $pendingComplaintsCount = Complaint::where('status', 'pending')->count();

        $recentBookings = Booking::with(['driver', 'parkingSpace', 'payment'])->latest()->limit(8)->get();
        $recentPayments = Payment::with(['booking.driver', 'booking.parkingSpace'])->latest()->limit(8)->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingOwnersCount',
            'pendingSpacesCount',
            'pendingComplaintsCount',
            'recentBookings',
            'recentPayments'
        ));
    }

    public function exportBookingsCsv()
    {
        $bookings = Booking::with(['driver', 'parkingSpace', 'payment'])->latest()->get();

        $csvHeader = ['Booking ID', 'Code', 'Driver Name', 'Driver Phone', 'Parking Title', 'Area', 'Start Time', 'End Time', 'Status', 'Amount (BDT)', 'Gateway', 'Paid At'];

        $callback = function () use ($bookings, $csvHeader) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $csvHeader);

            foreach ($bookings as $b) {
                fputcsv($file, [
                    $b->id,
                    $b->code,
                    $b->driver->name ?? 'N/A',
                    $b->driver->phone ?? 'N/A',
                    $b->parkingSpace->title ?? 'N/A',
                    $b->parkingSpace->area ?? 'N/A',
                    $b->start_at->toIso8601String(),
                    $b->end_at->toIso8601String(),
                    $b->status->value,
                    $b->amount,
                    $b->payment?->gateway?->value ?? 'None',
                    $b->payment?->paid_at?->toIso8601String() ?? 'Unpaid',
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="nikote_bookings_report_' . date('Ymd_His') . '.csv"',
        ]);
    }

    public function viewNidDocument(User $user, string $type)
    {
        $path = $type === 'front' ? $user->nid_front : $user->nid_back;

        if (!$path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
            abort(404, 'NID document not found.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->response($path);
    }
}
