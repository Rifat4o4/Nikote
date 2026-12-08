<div class="max-w-lg mx-auto px-4 py-8 sm:py-12"
     x-data="{
         remaining: {{ $remainingSeconds }},
         formatTime(sec) {
             const m = Math.floor(sec / 60);
             const s = sec % 60;
             return `${m}:${s < 10 ? '0' : ''}${s}`;
         },
         init() {
             const timer = setInterval(() => {
                 if (this.remaining > 0) {
                     this.remaining--;
                 } else {
                     clearInterval(timer);
                 }
             }, 1000);
         }
     }">

    <!-- Top Header with Pin-with-P Icon (Matching Image 2) -->
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-full bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center">
            <x-logo.mark size="28" />
        </div>
        <h1 class="text-2xl font-extrabold text-white tracking-tight">
            {{ __('messages.confirm_booking') }}
        </h1>

        <!-- Live Hold Countdown Badge -->
        <div class="ml-auto flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-mono font-bold"
             :class="remaining < 120 ? 'animate-pulse text-rose-400 border-rose-500/40 bg-rose-500/10' : ''">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-text="formatTime(remaining)"></span>
        </div>
    </div>

    @if($errorMessage)
        <div class="mb-4 p-4 rounded-xl bg-rose-500/20 border border-rose-500/40 text-rose-300 text-xs sm:text-sm">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="space-y-4">
        <!-- Card 1: Space & Time Summary (Matching Image 2) -->
        <div class="glass-card p-5 sm:p-6 rounded-2xl border border-cyan-500/20 space-y-2">
            <h2 class="text-lg sm:text-xl font-bold text-white">
                {{ $booking->parkingSpace->title }}
            </h2>
            <p class="text-sm text-gray-300">
                {{ $booking->start_at->isToday() ? 'Today' : $booking->start_at->format('M d') }},
                {{ $booking->start_at->format('H:i') }} to {{ $booking->end_at->format('H:i') }}
                ({{ $booking->duration_hours }} h)
            </p>
            <p class="text-xs sm:text-sm font-semibold text-[#19D3C5] flex items-center gap-1 pt-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>320 m from your destination ({{ $booking->parkingSpace->area }})</span>
            </p>
        </div>

        <!-- Card 2: Price Calculation Breakdown (Matching Image 2) -->
        <div class="glass-card p-5 sm:p-6 rounded-2xl border border-cyan-500/20 space-y-3">
            <div class="flex items-center justify-between text-sm text-gray-300">
                <span>{{ $booking->duration_hours }} h x BDT {{ number_format($booking->parkingSpace->price_per_hour, 0) }}</span>
                <span class="font-semibold text-white">BDT {{ number_format($booking->amount, 0) }}</span>
            </div>

            <div class="border-t border-gray-700/60 pt-3 flex items-center justify-between">
                <span class="text-base font-extrabold text-white">Total</span>
                <span class="text-2xl font-black text-[#F59E2B]">
                    BDT {{ number_format($booking->amount, 0) }}
                </span>
            </div>
        </div>

        <!-- Payment Method Selection Pills (Matching Image 2) -->
        <div class="pt-2">
            <label class="block text-sm font-bold text-gray-200 mb-3">
                {{ __('messages.pay_with') }}
            </label>

            <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                @foreach($gateways as $gw)
                    <button type="button"
                            wire:click="$set('selectedGateway', '{{ $gw['id'] }}')"
                            class="py-3 px-2 sm:px-4 rounded-xl text-xs sm:text-sm font-bold transition flex flex-col items-center justify-center gap-1.5 border {{ $selectedGateway === $gw['id'] ? 'bg-gradient-to-r from-[#19D3C5] to-[#1E90FF] text-[#061527] border-[#19D3C5] shadow-lg shadow-cyan-500/20' : 'bg-[#0B2545]/90 text-gray-300 border-cyan-500/20 hover:border-cyan-400/50' }}">
                        <span>{{ $gw['name'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Privacy & Hold Notice (Matching Image 2) -->
        <p class="text-xs text-gray-400 leading-relaxed pt-2">
            {{ __('messages.pay_notice') }}
        </p>

        <!-- Big Orange Pay CTA Button (Matching Image 2) -->
        <div class="pt-4">
            <button type="button"
                    wire:click="processPayment"
                    wire:loading.attr="disabled"
                    :disabled="remaining <= 0"
                    class="w-full py-4 px-6 rounded-2xl btn-primary text-base sm:text-lg font-black shadow-xl shadow-amber-500/25 flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove>
                    {{ __('messages.pay_cta', ['amount' => number_format($booking->amount, 0)]) }}
                </span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    Processing Gateway...
                </span>
            </button>
        </div>
    </div>
</div>
