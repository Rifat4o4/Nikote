<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left 7 cols: Space Details & Reviews -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Photo Gallery Card -->
                <div class="relative w-full h-64 sm:h-80 rounded-3xl overflow-hidden border border-cyan-500/25 shadow-2xl bg-[#061527]">
                    <img src="{{ $space->photos->first()?->url ?? asset('images/brand/nikote-hero.jpg') }}"
                         alt="{{ $space->title }}"
                         class="w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-[#061527] via-transparent to-transparent"></div>

                    <!-- Verified Badge -->
                    <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#061527]/90 text-[#19D3C5] border border-cyan-500/30 backdrop-blur-md">
                        <svg class="w-4 h-4 text-[#19D3C5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Verified Space • {{ $space->area }}</span>
                    </div>

                    <!-- Price Tag Overlay -->
                    <div class="absolute bottom-4 right-4 bg-[#061527]/95 px-4 py-2 rounded-2xl border border-amber-500/30 text-right backdrop-blur-md">
                        <div class="text-xl sm:text-2xl font-black text-[#F59E2B]">
                            BDT {{ number_format($space->price_per_hour, 0) }}<span class="text-xs text-gray-400">/hr</span>
                        </div>
                        @if($space->price_per_day)
                            <div class="text-[11px] text-gray-400 font-semibold">
                                BDT {{ number_format($space->price_per_day, 0) }}/day
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Header -->
                <div class="space-y-2">
                    <h1 class="text-2xl sm:text-3xl font-black text-white">
                        {{ $space->title }}
                    </h1>
                    <p class="text-sm text-gray-300 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#19D3C5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span>{{ $space->area }}, Dhaka (Exact address unlocked upon confirmation)</span>
                    </p>
                </div>

                <!-- Features Pill Matrix -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="glass-card p-3 rounded-xl border border-cyan-500/15 text-center">
                        <span class="text-[11px] text-gray-400">Allowed Vehicles</span>
                        <div class="text-sm font-bold text-white uppercase mt-0.5">{{ $space->vehicle_type }}</div>
                    </div>
                    <div class="glass-card p-3 rounded-xl border border-cyan-500/15 text-center">
                        <span class="text-[11px] text-gray-400">Slot Size</span>
                        <div class="text-sm font-bold text-white capitalize mt-0.5">{{ $space->size }}</div>
                    </div>
                    <div class="glass-card p-3 rounded-xl border border-cyan-500/15 text-center">
                        <span class="text-[11px] text-gray-400">Rating</span>
                        <div class="text-sm font-bold text-amber-400 mt-0.5">★ {{ $space->avg_rating }} ({{ $space->reviews->count() }} reviews)</div>
                    </div>
                    <div class="glass-card p-3 rounded-xl border border-cyan-500/15 text-center">
                        <span class="text-[11px] text-gray-400">Payment Hold</span>
                        <div class="text-sm font-bold text-[#19D3C5] mt-0.5">10 Min Lock</div>
                    </div>
                </div>

                <!-- Rules & Guidelines -->
                <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 space-y-3">
                    <h3 class="text-base font-bold text-white">Garage Rules & Access</h3>
                    <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $space->rules ?? "Please arrive on time. Keep your reservation pass QR code ready for the building security guard.\nNo hazardous materials allowed. Engine must be switched off once parked." }}
                    </p>
                </div>

                <!-- Reviews Section -->
                <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 space-y-4">
                    <h3 class="text-base font-bold text-white flex items-center justify-between">
                        <span>Driver Reviews</span>
                        <span class="text-xs text-amber-400">★ {{ $space->avg_rating }} Average</span>
                    </h3>

                    <div class="divide-y divide-gray-800 space-y-3">
                        @forelse($space->reviews as $review)
                            <div class="pt-3 first:pt-0">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-white">{{ $review->driver->name }}</span>
                                    <span class="text-amber-400">★ {{ $review->rating }}/5</span>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-300 mt-1">{{ $review->comment }}</p>
                                <span class="text-[10px] text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400">No reviews yet for this space. Be the first driver to book and review!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right 5 cols: Booking Reservation Card -->
            <div class="lg:col-span-5 sticky top-24">
                <div class="glass-panel p-6 rounded-3xl border border-cyan-500/30 shadow-2xl space-y-5"
                     x-data="{
                         date: '{{ date('Y-m-d') }}',
                         startTime: '10:00',
                         endTime: '14:00',
                         hourlyRate: {{ $space->price_per_hour }},
                         calculateTotal() {
                             const [sh, sm] = this.startTime.split(':').map(Number);
                             const [eh, em] = this.endTime.split(':').map(Number);
                             let hours = (eh + em/60) - (sh + sm/60);
                             if (hours <= 0) hours = 1;
                             return Math.ceil(hours) * this.hourlyRate;
                         },
                         calculateHours() {
                             const [sh, sm] = this.startTime.split(':').map(Number);
                             const [eh, em] = this.endTime.split(':').map(Number);
                             let hours = (eh + em/60) - (sh + sm/60);
                             return Math.max(1, Math.ceil(hours));
                         }
                     }">
                    
                    <div>
                        <h2 class="text-xl font-extrabold text-white">Reserve Parking Slot</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Instant confirmation with 10-minute hold lock</p>
                    </div>

                    <form action="{{ route('booking.hold', $space->id) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <!-- Date Picker -->
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1.5">Date</label>
                            <input type="date"
                                   name="date"
                                   x-model="date"
                                   min="{{ date('Y-m-d') }}"
                                   required
                                   class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-4 py-2.5 text-sm font-semibold text-white focus:outline-none focus:border-[#19D3C5]">
                        </div>

                        <!-- Start and End Time -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-300 uppercase mb-1.5">From</label>
                                <input type="time"
                                       name="start_time"
                                       x-model="startTime"
                                       required
                                       class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2.5 text-sm font-semibold text-white focus:outline-none focus:border-[#19D3C5]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-300 uppercase mb-1.5">To</label>
                                <input type="time"
                                       name="end_time"
                                       x-model="endTime"
                                       required
                                       class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2.5 text-sm font-semibold text-white focus:outline-none focus:border-[#19D3C5]">
                            </div>
                        </div>

                        <!-- Estimate summary -->
                        <div class="p-4 rounded-xl bg-[#061527]/80 border border-cyan-500/20 space-y-2 text-xs">
                            <div class="flex justify-between text-gray-300">
                                <span>Duration:</span>
                                <span class="font-bold text-white" x-text="`${calculateHours()} hours`"></span>
                            </div>
                            <div class="flex justify-between text-gray-300">
                                <span>Hourly Rate:</span>
                                <span class="font-bold text-white">BDT {{ number_format($space->price_per_hour, 0) }}/hr</span>
                            </div>
                            <div class="border-t border-gray-700/60 pt-2 flex justify-between items-center text-sm">
                                <span class="font-bold text-white">Estimated Total:</span>
                                <span class="text-xl font-black text-[#F59E2B]" x-text="`BDT ${calculateTotal()}`"></span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 rounded-xl btn-primary font-black text-base shadow-xl shadow-amber-500/25 transition">
                            Hold Slot & Proceed to Pay
                        </button>

                        <p class="text-[11px] text-gray-400 text-center">
                            A 10-minute hold is placed on this slot while you complete payment with bKash, Nagad, or Cards.
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
