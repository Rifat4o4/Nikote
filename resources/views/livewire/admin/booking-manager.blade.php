<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white">Parking Reservations</h1>
            <p class="text-xs text-gray-400 mt-0.5">Audit live reservations, payment statuses, and trigger administrative refunds</p>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search code, driver, space..."
                   class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-4 py-2 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-[#19D3C5] w-full sm:w-64">

            <select wire:model.live="statusFilter" class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                <option value="all">All Statuses</option>
                <option value="confirmed">Confirmed</option>
                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="pending">Pending</option>
            </select>
        </div>
    </div>

    @if($feedbackMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $feedbackMessage }}
        </div>
    @endif

    <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                    <tr>
                        <th class="py-3.5 px-6">Code</th>
                        <th class="py-3.5 px-6">Driver</th>
                        <th class="py-3.5 px-6">Parking Space</th>
                        <th class="py-3.5 px-6">Time Window</th>
                        <th class="py-3.5 px-6">Amount</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-[#0B2545]/50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-[#F59E2B]">{{ $booking->code }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-white">{{ $booking->driver->name }}</div>
                                <div class="text-[11px] text-gray-400">{{ $booking->driver->phone }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-white truncate max-w-[200px]">{{ $booking->parkingSpace->title }}</div>
                                <div class="text-[11px] text-gray-400">{{ $booking->parkingSpace->area }}</div>
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <div>{{ $booking->start_at->format('M d, H:i') }} – {{ $booking->end_at->format('H:i') }}</div>
                                <span class="text-cyan-400 font-semibold">{{ $booking->duration_hours }} hrs</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-white">
                                BDT {{ number_format($booking->amount, 0) }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->status->badgeClasses() }}">
                                    {{ $booking->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if(in_array($booking->status->value, ['confirmed', 'pending']))
                                    <button type="button" wire:click="openCancelModal({{ $booking->id }})" class="px-3 py-1.5 rounded-lg text-xs font-bold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 transition">
                                        Cancel & Refund
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No bookings match the filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-800">
            {{ $bookings->links() }}
        </div>
    </div>

    <!-- Admin Cancel Modal -->
    @if($showCancelModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div class="glass-panel max-w-md w-full p-6 rounded-2xl border border-cyan-500/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-gray-700">
                    <h3 class="text-base font-bold text-white">Confirm Cancellation & Refund</h3>
                    <button wire:click="$set('showCancelModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <p class="text-xs text-gray-300 leading-relaxed">
                    This will cancel the booking and immediately trigger an automated refund to the driver through the original payment gateway (bKash, Nagad, or SSLCommerz).
                </p>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Reason for Cancellation</label>
                    <textarea wire:model="cancelReason" rows="3" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-xs text-white focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button wire:click="$set('showCancelModal', false)" class="px-4 py-2 rounded-xl text-xs text-gray-300 hover:text-white">Back</button>
                    <button wire:click="executeCancel" class="px-5 py-2 rounded-xl bg-rose-500 text-white text-xs font-bold shadow hover:bg-rose-600 transition">
                        Execute Refund
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
