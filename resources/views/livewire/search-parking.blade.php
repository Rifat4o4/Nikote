<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Desktop Split View (Matching Image 4) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left Side: Controls & Results List (5 cols on lg) -->
        <div class="lg:col-span-5 space-y-4">
            
            <!-- Search Destination Bar -->
            <div class="glass-panel p-3.5 rounded-2xl border border-cyan-500/25">
                <div class="relative">
                    <input type="text"
                           wire:model.live.debounce.400ms="q"
                           placeholder="{{ __('messages.search_placeholder') }}"
                           class="w-full bg-[#061527] text-white placeholder-gray-400 text-sm font-semibold px-4 py-3 pl-10 rounded-xl border border-cyan-500/30 focus:outline-none focus:border-[#19D3C5]">
                    <div class="absolute left-3.5 top-3 text-[#19D3C5]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>

                <!-- Distance Filter Chips (Matching Image 4) -->
                <div class="flex items-center gap-1.5 mt-3 pt-2 border-t border-gray-800 text-xs font-bold">
                    <button type="button"
                            wire:click="setRadius(500)"
                            class="px-3.5 py-1.5 rounded-xl transition {{ $radius === 500 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'bg-[#0B2545] text-gray-300 hover:text-white border border-gray-700' }}">
                        {{ __('messages.radius_500m') }}
                    </button>
                    <button type="button"
                            wire:click="setRadius(1000)"
                            class="px-3.5 py-1.5 rounded-xl transition {{ $radius === 1000 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'bg-[#0B2545] text-gray-300 hover:text-white border border-gray-700' }}">
                        {{ __('messages.radius_1km') }}
                    </button>
                    <button type="button"
                            wire:click="setRadius(2500)"
                            class="px-3.5 py-1.5 rounded-xl transition {{ $radius > 1000 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'bg-[#0B2545] text-gray-300 hover:text-white border border-gray-700' }}">
                        {{ __('messages.radius_custom') }}
                    </button>
                    <button type="button"
                            wire:click="$toggle('showFiltersModal')"
                            class="ml-auto px-3.5 py-1.5 rounded-xl transition bg-[#0B2545] text-gray-300 hover:text-[#19D3C5] border border-cyan-500/20 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        <span>{{ __('messages.filters') }}</span>
                    </button>
                </div>
            </div>

            <!-- Result Count Header -->
            <div class="flex items-center justify-between text-xs font-semibold text-gray-400 px-1">
                <span>{{ __('messages.verified_spaces', ['count' => count($spaces)]) }}</span>
                <span wire:loading class="text-[#19D3C5] flex items-center gap-1 font-mono">
                    <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    Updating...
                </span>
            </div>

            <!-- List of Parking Spaces -->
            <div class="space-y-3.5 max-h-[720px] overflow-y-auto pr-1">
                @forelse($spaces as $space)
                    <x-cards.parking-card :space="$space" :isSelected="$selectedSpaceId === $space->id" />
                @empty
                    <div class="glass-card p-8 rounded-2xl text-center border border-dashed border-gray-700">
                        <x-logo.mark size="48" class="mx-auto mb-3 opacity-40" />
                        <h4 class="text-base font-bold text-white">No parking spaces in this radius</h4>
                        <p class="text-xs text-gray-400 mt-1 max-w-xs mx-auto">Try expanding the search radius to 2.5 km or custom, or pick another destination in Dhaka.</p>
                        <button type="button" wire:click="setRadius(3000)" class="mt-4 px-4 py-2 rounded-xl btn-primary text-xs font-bold shadow">
                            Expand to 3 km
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Side: Interactive Radar Map (7 cols on lg) -->
        <div class="lg:col-span-7 sticky top-24">
            <div class="w-full h-[620px] lg:h-[760px] rounded-2xl overflow-hidden border border-cyan-500/25 shadow-2xl">
                <x-radar-map :spaces="$spaces"
                             :centerLat="$lat"
                             :centerLng="$lng"
                             :radius="$radius"
                             :selectedId="$selectedSpaceId" />
            </div>
        </div>
    </div>

    <!-- Filter Modal Drawer -->
    @if($showFiltersModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
             x-data
             @click.self="$wire.set('showFiltersModal', false)">
            <div class="glass-panel max-w-md w-full p-6 rounded-2xl border border-cyan-500/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-700">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        Filter Parking Spaces
                    </h3>
                    <button wire:click="$set('showFiltersModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <!-- Vehicle Type -->
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Vehicle Type</label>
                    <select wire:model.live="vehicle_type" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2 text-sm text-white focus:outline-none">
                        <option value="all">All Vehicles (Sedan, SUV, Bike)</option>
                        <option value="sedan">Sedan Car</option>
                        <option value="suv">SUV / Jeep</option>
                        <option value="microbus">Microbus</option>
                        <option value="bike">Motorcycle / Scooter</option>
                    </select>
                </div>

                <!-- Price Range -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Min Price (BDT/hr)</label>
                        <input type="number" wire:model.live.debounce.400ms="min_price" placeholder="40" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2 text-sm text-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Max Price (BDT/hr)</label>
                        <input type="number" wire:model.live.debounce.400ms="max_price" placeholder="120" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2 text-sm text-white focus:outline-none">
                    </div>
                </div>

                <!-- Area in Dhaka -->
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Dhaka Area</label>
                    <select wire:model.live="area" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl px-3 py-2 text-sm text-white focus:outline-none">
                        <option value="">All Dhaka Areas</option>
                        <option value="Gulshan">Gulshan</option>
                        <option value="Banani">Banani</option>
                        <option value="Dhanmondi">Dhanmondi</option>
                        <option value="Motijheel">Motijheel</option>
                        <option value="Uttara">Uttara</option>
                        <option value="Mirpur">Mirpur</option>
                        <option value="Mohakhali">Mohakhali</option>
                        <option value="Tejgaon">Tejgaon</option>
                        <option value="Farmgate">Farmgate</option>
                        <option value="Bashundhara">Bashundhara R/A</option>
                    </select>
                </div>

                <!-- Apply Button -->
                <div class="pt-3">
                    <button wire:click="$set('showFiltersModal', false)" class="w-full py-3 rounded-xl btn-primary font-bold text-sm shadow">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
