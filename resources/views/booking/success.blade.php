<x-layouts.app>
    <div class="max-w-2xl mx-auto px-4 py-8 sm:py-12">
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-cyan-500/30 text-center shadow-2xl relative overflow-hidden">
            <!-- Background glow -->
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-[#19D3C5]/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="w-16 h-16 rounded-full bg-emerald-500/10 border-2 border-emerald-500/40 text-emerald-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-white">
                {{ __('messages.success_title') }}
            </h1>
            <p class="text-xs sm:text-sm text-gray-300 mt-1">
                Your parking slot is officially booked and locked in Dhaka.
            </p>

            <!-- Booking Code & QR -->
            <div class="my-6 p-4 rounded-2xl bg-[#061527]/90 border border-cyan-500/25 inline-block mx-auto">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Booking Pass Code</span>
                <div class="text-2xl sm:text-3xl font-mono font-black text-[#F59E2B] tracking-wider mt-1">
                    {{ $booking->code }}
                </div>
            </div>

            <!-- Unlocked Details: Address & Phone -->
            <div class="bg-[#0B2545]/80 rounded-2xl p-5 border border-cyan-500/20 text-left space-y-3 mb-6">
                <div class="flex items-center gap-2 text-xs font-bold uppercase text-[#19D3C5] tracking-wider">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    <span>Exact Location Unlocked</span>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-white">{{ $booking->parkingSpace->title }}</h3>
                    <p class="text-sm text-gray-200 mt-0.5">{{ $booking->parkingSpace->formatted_address ?? $booking->parkingSpace->address }}</p>
                </div>

                <div class="pt-2 border-t border-gray-700/50 flex flex-wrap items-center justify-between text-xs text-gray-300 gap-2">
                    <div>
                        <span class="text-gray-400">Space Owner:</span>
                        <span class="font-semibold text-white ml-1">{{ $booking->parkingSpace->owner->name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Contact:</span>
                        <a href="tel:{{ $booking->parkingSpace->owner->phone }}" class="font-bold text-[#19D3C5] ml-1 hover:underline">
                            {{ $booking->parkingSpace->owner->phone }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Route & ETA Action Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('booking.navigate', $booking->id) }}" class="w-full py-3.5 px-4 rounded-xl btn-primary font-bold text-sm shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>{{ __('messages.navigate') }} (ETA & Route)</span>
                </a>

                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->parkingSpace->latitude }},{{ $booking->parkingSpace->longitude }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full py-3.5 px-4 rounded-xl bg-[#061527] hover:bg-[#0f3057] text-white font-bold text-sm border border-cyan-500/30 flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5 text-[#19D3C5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>{{ __('messages.open_in_google_maps') }}</span>
                </a>
            </div>

            <div class="mt-6">
                <a href="{{ route('driver.bookings') }}" class="text-xs font-semibold text-gray-400 hover:text-[#19D3C5] transition">
                    ← Back to My Bookings
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
