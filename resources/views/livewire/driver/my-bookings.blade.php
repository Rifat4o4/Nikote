<div class="max-w-5xl mx-auto px-4 py-8 sm:py-12 space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">{{ __('messages.my_bookings') }}</h1>
            <p class="text-xs sm:text-sm text-gray-400 mt-0.5">Manage your parking passes, routes, and reviews</p>
        </div>
        <a href="{{ route('search') }}" class="btn-primary py-2.5 px-5 rounded-xl font-bold text-xs shadow-md">
            + Find New Parking
        </a>
    </div>

    @if($feedbackMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $feedbackMessage }}
        </div>
    @endif

    <!-- Tabs: All / Upcoming / Active / Completed / Cancelled -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-gray-800 text-xs font-bold">
        @foreach(['all' => 'All Bookings', 'active' => 'Active Now', 'upcoming' => 'Upcoming', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $label)
            <button type="button"
                    wire:click="$set('tab', '{{ $k }}')"
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $tab === $k ? 'bg-[#19D3C5] text-[#061527] shadow' : 'bg-[#0B2545] text-gray-300 hover:text-white border border-gray-700/60' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Booking Cards List -->
    <div class="space-y-4">
        @forelse($bookings as $booking)
            <div class="glass-card p-5 sm:p-6 rounded-2xl border border-cyan-500/20 space-y-4">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 pb-3 border-b border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-black text-sm text-[#F59E2B]">{{ $booking->code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->status->badgeClasses() }}">
                            {{ $booking->status->label() }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-400">
                        Booked {{ $booking->created_at->format('M d, Y h:i A') }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400">Parking Space</span>
                        <h4 class="font-bold text-white text-sm sm:text-base mt-0.5">{{ $booking->parkingSpace->title }}</h4>
                        <p class="text-gray-300 mt-0.5">{{ $booking->parkingSpace->area }}, Dhaka</p>
                    </div>

                    <div>
                        <span class="text-gray-400">Time Slot</span>
                        <div class="font-semibold text-white mt-0.5">
                            {{ $booking->start_at->format('M d, Y') }}
                        </div>
                        <div class="text-[#19D3C5] font-bold">
                            {{ $booking->start_at->format('h:i A') }} – {{ $booking->end_at->format('h:i A') }} ({{ $booking->duration_hours }}h)
                        </div>
                    </div>

                    <div>
                        <span class="text-gray-400">Payment & Status</span>
                        <div class="font-black text-white text-sm mt-0.5">
                            BDT {{ number_format($booking->amount, 0) }}
                        </div>
                        <div class="text-gray-400">
                            Gateway: {{ $booking->payment?->gateway?->label() ?? 'Pending' }}
                        </div>
                    </div>
                </div>

                <!-- Actions Strip -->
                <div class="pt-3 border-t border-gray-800 flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
                    <div class="flex items-center gap-2">
                        @if($booking->status === \App\Enums\BookingStatus::CONFIRMED || $booking->status === \App\Enums\BookingStatus::ACTIVE)
                            <a href="{{ route('booking.success', ['code' => $booking->code]) }}" class="px-3.5 py-2 rounded-xl bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/40 hover:bg-cyan-500/30 transition">
                                View Pass & Contact
                            </a>
                            <a href="{{ route('booking.navigate', $booking->id) }}" class="px-3.5 py-2 rounded-xl btn-primary text-[#061527] shadow transition">
                                Navigate & Route ↗
                            </a>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->parkingSpace->latitude }},{{ $booking->parkingSpace->longitude }}" target="_blank" rel="noopener" class="px-3 py-2 rounded-xl bg-gray-800/80 hover:bg-gray-700 text-gray-300 border border-gray-750 transition" title="Open directly in Google Maps">
                                Google Maps ↗
                            </a>
                        @elseif($booking->status === \App\Enums\BookingStatus::PENDING)
                            <a href="{{ route('booking.checkout', $booking->id) }}" class="px-4 py-2 rounded-xl btn-primary font-bold shadow">
                                Complete Payment
                            </a>
                        @endif

                        @if($booking->status === \App\Enums\BookingStatus::COMPLETED)
                            @if(!$booking->review)
                                <button type="button" wire:click="openReview({{ $booking->id }})" class="px-3 py-1.5 rounded-lg bg-amber-500/20 text-amber-400 border border-amber-500/40 hover:bg-amber-500/30 transition">
                                    ★ Write Review
                                </button>
                            @else
                                <span class="text-amber-400 font-bold">★ Reviewed ({{ $booking->review->rating }}/5)</span>
                            @endif
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="openComplaint({{ $booking->id }})" class="text-gray-400 hover:text-rose-400 transition">
                            Raise Issue
                        </button>

                        @if(in_array($booking->status, [\App\Enums\BookingStatus::PENDING, \App\Enums\BookingStatus::CONFIRMED]))
                            <button type="button"
                                    wire:click="cancelBooking({{ $booking->id }})"
                                    wire:confirm="Are you sure you want to cancel this booking? Refund policy: 100% refund if cancelled 2+ hours before start, 50% otherwise."
                                    class="text-rose-400 hover:underline">
                                Cancel Booking
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="glass-card p-12 rounded-2xl text-center border border-dashed border-gray-700">
                <x-logo.mark size="48" class="mx-auto mb-3 opacity-30" />
                <h4 class="text-base font-bold text-white">No bookings found</h4>
                <p class="text-xs text-gray-400 mt-1">You do not have any bookings in this section yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Review Modal -->
    @if($showReviewModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="glass-panel max-w-md w-full p-6 rounded-2xl border border-cyan-500/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-gray-700">
                    <h3 class="text-base font-bold text-white">Rate & Review Parking Space</h3>
                    <button wire:click="$set('showReviewModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Rating</label>
                    <div class="flex items-center gap-3">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" wire:click="$set('rating', {{ $i }})" class="text-2xl transition {{ $rating >= $i ? 'text-amber-400 scale-110' : 'text-gray-600' }}">
                                ★
                            </button>
                        @endfor
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Your Feedback</label>
                    <textarea wire:model="comment" rows="3" placeholder="How was the parking security, cleanliness, and ease of access?" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-xs text-white focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button wire:click="$set('showReviewModal', false)" class="px-4 py-2 rounded-xl text-xs text-gray-300 hover:text-white">Cancel</button>
                    <button wire:click="submitReview" class="btn-primary px-5 py-2 rounded-xl text-xs font-bold shadow">Submit Review</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Complaint Modal -->
    @if($showComplaintModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="glass-panel max-w-md w-full p-6 rounded-2xl border border-cyan-500/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-gray-700">
                    <h3 class="text-base font-bold text-white">Report an Issue / Complaint</h3>
                    <button wire:click="$set('showComplaintModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Describe the problem</label>
                    <textarea wire:model="complaintDescription" rows="4" placeholder="e.g. Space was blocked, security guard was not informed, wrong gate instructions..." class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-xs text-white focus:outline-none"></textarea>
                    @error('complaintDescription') <span class="text-rose-400 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button wire:click="$set('showComplaintModal', false)" class="px-4 py-2 rounded-xl text-xs text-gray-300 hover:text-white">Cancel</button>
                    <button wire:click="submitComplaint" class="px-5 py-2 rounded-xl bg-rose-500 text-white text-xs font-bold shadow hover:bg-rose-600 transition">Submit Complaint</button>
                </div>
            </div>
        </div>
    @endif
</div>
