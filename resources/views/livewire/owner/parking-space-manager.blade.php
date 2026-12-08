<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">{{ __('messages.owner_dashboard') }}</h1>
            <p class="text-xs sm:text-sm text-gray-400 mt-0.5">Manage your parking spots, pricing, schedules, and earnings</p>
        </div>
        <button type="button" wire:click="openAddModal" class="btn-primary py-2.5 px-5 rounded-xl font-bold text-xs shadow-lg shadow-amber-500/20 flex items-center gap-1.5">
            <span>+</span>
            <span>{{ __('messages.add_space') }}</span>
        </button>
    </div>

    @if($flashMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $flashMessage }}
        </div>
    @endif

    <!-- Earnings Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl border border-cyan-500/20 space-y-1">
            <span class="text-xs text-gray-400 uppercase font-bold">{{ __('messages.total_earnings') }}</span>
            <div class="text-2xl sm:text-3xl font-black text-white">
                BDT {{ number_format($stats['total_revenue'], 0) }}
            </div>
            <span class="text-[11px] text-gray-400">Gross completed bookings</span>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-emerald-500/30 space-y-1">
            <span class="text-xs text-emerald-400 uppercase font-bold">{{ __('messages.net_earnings') }}</span>
            <div class="text-2xl sm:text-3xl font-black text-emerald-400">
                BDT {{ number_format($stats['net_earnings'], 0) }}
            </div>
            <span class="text-[11px] text-gray-400">90% net payout after commission</span>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-cyan-500/20 space-y-1">
            <span class="text-xs text-cyan-400 uppercase font-bold">{{ __('messages.platform_commission') }}</span>
            <div class="text-2xl sm:text-3xl font-black text-cyan-400">
                BDT {{ number_format($stats['commission'], 0) }}
            </div>
            <span class="text-[11px] text-gray-400">10% Nikote platform service fee</span>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-amber-500/30 space-y-1">
            <span class="text-xs text-amber-400 uppercase font-bold">Total Reservations</span>
            <div class="text-2xl sm:text-3xl font-black text-[#F59E2B]">
                {{ $stats['total_bookings'] }}
            </div>
            <span class="text-[11px] text-gray-400">{{ $stats['active_bookings'] }} active right now</span>
        </div>
    </div>

    <!-- Listings Management Table -->
    <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
        <div class="p-6 border-b border-gray-800 flex items-center justify-between">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <x-logo.mark size="24" />
                <span>My Parking Spaces</span>
            </h2>
            <span class="text-xs text-gray-400">{{ count($spaces) }} listed</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                    <tr>
                        <th class="py-3.5 px-6">Space Title</th>
                        <th class="py-3.5 px-6">Area & Address</th>
                        <th class="py-3.5 px-6">Hourly Rate</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6">Bookings</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($spaces as $space)
                        <tr class="hover:bg-[#0B2545]/50 transition">
                            <td class="py-4 px-6 font-bold text-white flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl overflow-hidden bg-gray-800 shrink-0">
                                    <img src="{{ $space->photos->first()?->url ?? asset('images/brand/nikote-hero.jpg') }}" alt="" class="w-full h-full object-cover">
                                </div>
                                <span class="truncate max-w-[200px]">{{ $space->title }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-white">{{ $space->area }}</div>
                                <div class="text-gray-400 text-xs truncate max-w-[220px]">{{ $space->address }}</div>
                            </td>
                            <td class="py-4 px-6 font-bold text-[#F59E2B]">
                                BDT {{ number_format($space->price_per_hour, 0) }}/hr
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    @if($space->status->value === 'approved') bg-emerald-500/20 text-emerald-300 border border-emerald-500/30
                                    @elseif($space->status->value === 'pending') bg-amber-500/20 text-amber-300 border border-amber-500/30
                                    @elseif($space->status->value === 'paused') bg-blue-500/20 text-blue-300 border border-blue-500/30
                                    @else bg-rose-500/20 text-rose-300 border border-rose-500/30 @endif">
                                    {{ $space->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-semibold text-white">
                                {{ $space->bookings->count() }}
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button type="button" wire:click="openEditModal({{ $space->id }})" class="text-xs text-cyan-400 hover:underline">
                                    Edit
                                </button>
                                <button type="button" wire:click="togglePause({{ $space->id }})" class="text-xs text-amber-400 hover:underline">
                                    {{ $space->status->value === 'paused' ? 'Activate' : 'Pause' }}
                                </button>
                                <button type="button"
                                        wire:click="deleteSpace({{ $space->id }})"
                                        wire:confirm="Are you sure you want to delete this parking space?"
                                        class="text-xs text-rose-400 hover:underline">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                No parking spaces listed yet. Click <b>"List New Parking Space"</b> to add your apartment garage!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add / Edit Modal Form -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm overflow-y-auto">
            <div class="glass-panel max-w-xl w-full p-6 sm:p-8 rounded-3xl border border-cyan-500/30 shadow-2xl space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-gray-700">
                    <h3 class="text-lg font-bold text-white">
                        {{ $editingSpaceId ? 'Edit Parking Space' : 'List New Parking Space' }}
                    </h3>
                    <button wire:click="$set('showFormModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <form wire:submit.prevent="saveSpace" class="space-y-4 text-xs sm:text-sm">
                    <!-- Title -->
                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Listing Title</label>
                        <input type="text" wire:model="title" placeholder="e.g. Gulshan 1 Shaded Apartment Garage" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                        @error('title') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Area & Address with Places Autocomplete notice -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Dhaka Area</label>
                            <select wire:model="area" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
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
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Vehicle Allowed</label>
                            <select wire:model="vehicle_type" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                                <option value="sedan">Sedan Car</option>
                                <option value="suv">SUV / Jeep</option>
                                <option value="microbus">Microbus</option>
                                <option value="bike">Motorcycle</option>
                                <option value="all">All Vehicle Types</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Address & House No.</label>
                        <input type="text" wire:model="address" placeholder="House 12, Road 4, Block C, Gulshan 1" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                        @error('address') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Map Coordinates (Lat / Lng) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Latitude</label>
                            <input type="number" step="any" wire:model="latitude" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-2.5 text-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Longitude</label>
                            <input type="number" step="any" wire:model="longitude" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-2.5 text-white focus:outline-none">
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Hourly Rate (BDT)</label>
                            <input type="number" wire:model="price_per_hour" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Daily Rate (BDT optional)</label>
                            <input type="number" wire:model="price_per_day" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                        </div>
                    </div>

                    <!-- Rules -->
                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Garage Rules & Gate Instructions</label>
                        <textarea wire:model="rules" rows="3" placeholder="e.g. 24/7 security guard, ring bell 3A, covered parking slot." class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none"></textarea>
                    </div>

                    <!-- Photo Upload -->
                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Upload Photo</label>
                        <input type="file" wire:model="photo" class="text-xs text-gray-300">
                    </div>

                    <!-- Buttons -->
                    <div class="pt-4 flex justify-end gap-3 border-t border-gray-700">
                        <button type="button" wire:click="$set('showFormModal', false)" class="px-5 py-2.5 rounded-xl text-gray-300 hover:text-white">Cancel</button>
                        <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl font-bold shadow">
                            Save Space
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
