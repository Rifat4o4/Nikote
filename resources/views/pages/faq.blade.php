<x-layouts.app>
    <div class="max-w-4xl mx-auto px-4 py-12 space-y-8">
        <div class="text-center space-y-2">
            <h1 class="text-3xl sm:text-4xl font-black text-white">Frequently Asked Questions</h1>
            <p class="text-sm text-gray-400">Everything you need to know about parking with Nikote in Dhaka</p>
        </div>

        <div class="space-y-4" x-data="{ active: null }">
            @php
                $faqs = [
                    ['q' => 'How does the 10-minute hold lock work?', 'a' => 'When you select an available parking time slot and click "Hold Slot", Nikote places a strict database lock on that slot for 10 minutes. No other driver can book it while you complete your payment via bKash, Nagad, or Cards.'],
                    ['q' => 'Why is the owner\'s exact address hidden before payment?', 'a' => 'To protect the privacy and security of private apartment residents across Dhaka, only the general area and distance (e.g. "320m away in Gulshan 1") are shown prior to payment. The exact apartment number, gate code, and owner phone unlock immediately upon payment confirmation.'],
                    ['q' => 'What is the cancellation and refund policy?', 'a' => 'If you cancel 2 or more hours before your booked time slot starts, you receive an automatic 100% full refund through the original payment gateway. Cancellations within 2 hours receive a 50% refund.'],
                    ['q' => 'How do space owners receive payouts?', 'a' => 'Platform commission is 10%. After a booking is completed, the remaining 90% is credited to the owner\'s balance and can be withdrawn directly to bKash, Nagad, or bank accounts.'],
                    ['q' => 'What if the Google Maps key is unavailable or over quota?', 'a' => 'Nikote includes an automated resilient fallback to Leaflet and OpenStreetMap with OSRM routing. You will always see the parking radar, pins, route distance, and navigation link.'],
                ];
            @endphp

            @foreach($faqs as $idx => $f)
                <div class="glass-card rounded-2xl border border-cyan-500/20 overflow-hidden">
                    <button type="button" @click="active = (active === {{ $idx }} ? null : {{ $idx }})" class="w-full text-left p-5 flex items-center justify-between gap-4 font-bold text-white text-sm sm:text-base hover:text-[#19D3C5] transition">
                        <span>{{ $f['q'] }}</span>
                        <span class="text-cyan-400 text-lg font-mono" x-text="active === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="active === {{ $idx }}" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-gray-300 leading-relaxed border-t border-gray-800 pt-3">
                        {{ $f['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>
