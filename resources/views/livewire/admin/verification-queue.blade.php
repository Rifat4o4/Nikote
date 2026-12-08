<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">Trust & Verification Queue</h1>
            <p class="text-xs text-gray-400 mt-0.5">Approve or reject space owners and private parking garage listings</p>
        </div>

        <!-- Tab Toggle -->
        <div class="flex items-center gap-2 bg-[#0B2545] p-1 rounded-xl border border-cyan-500/20 text-xs font-bold">
            <button type="button" wire:click="$set('tab', 'spaces')" class="px-4 py-2 rounded-lg transition {{ $tab === 'spaces' ? 'bg-[#19D3C5] text-[#061527] shadow' : 'text-gray-300 hover:text-white' }}">
                Parking Spaces ({{ count($pendingSpaces) }})
            </button>
            <button type="button" wire:click="$set('tab', 'owners')" class="px-4 py-2 rounded-lg transition {{ $tab === 'owners' ? 'bg-[#19D3C5] text-[#061527] shadow' : 'text-gray-300 hover:text-white' }}">
                Owner NIDs ({{ count($pendingOwners) }})
            </button>
        </div>
    </div>

    @if($feedbackMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if($tab === 'spaces')
        <!-- Pending Spaces Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($pendingSpaces as $space)
                <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                Pending Approval
                            </span>
                            <h3 class="text-lg font-bold text-white mt-1.5">{{ $space->title }}</h3>
                            <p class="text-xs text-gray-400">{{ $space->address }}, {{ $space->area }}, Dhaka</p>
                        </div>
                        <div class="text-right">
                            <span class="text-base font-black text-[#F59E2B]">BDT {{ number_format($space->price_per_hour, 0) }}/hr</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs bg-[#061527] p-3 rounded-xl border border-gray-800">
                        <div>
                            <span class="text-gray-500">Space Owner:</span>
                            <div class="font-bold text-white">{{ $space->owner->name }}</div>
                            <div class="text-[11px] text-cyan-400">{{ $space->owner->phone }}</div>
                        </div>
                        <div>
                            <span class="text-gray-500">Coordinates:</span>
                            <div class="font-mono text-[11px] text-gray-300">{{ $space->latitude }}, {{ $space->longitude }}</div>
                            <div class="text-[11px] text-gray-400 capitalize">{{ $space->vehicle_type }} • {{ $space->size }}</div>
                        </div>
                    </div>

                    @if($space->rules)
                        <div class="text-xs text-gray-300 bg-[#0B2545] p-3 rounded-xl border border-gray-800">
                            <span class="font-bold text-gray-400 block mb-0.5">Rules:</span>
                            {{ $space->rules }}
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-800">
                        <button type="button"
                                wire:click="rejectSpace({{ $space->id }})"
                                wire:confirm="Reject this parking listing?"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-rose-400 bg-rose-500/10 border border-rose-500/30 hover:bg-rose-500/20 transition">
                            Reject Listing
                        </button>
                        <button type="button"
                                wire:click="approveSpace({{ $space->id }})"
                                class="px-5 py-2 rounded-xl text-xs font-bold text-[#061527] bg-[#19D3C5] hover:bg-[#15b8ab] transition shadow-md shadow-cyan-500/20">
                            ✓ Approve & Publish
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-2 glass-card p-12 rounded-2xl text-center border border-dashed border-gray-700">
                    <span class="text-3xl block mb-2">🎉</span>
                    <h3 class="text-base font-bold text-white">All parking spaces verified!</h3>
                    <p class="text-xs text-gray-400 mt-1">There are no pending spaces in the verification queue.</p>
                </div>
            @endforelse
        </div>
    @else
        <!-- Pending Space Owners NID Queue -->
        <div class="space-y-4">
            @forelse($pendingOwners as $owner)
                <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-white">{{ $owner->name }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                Pending NID
                            </span>
                        </div>
                        <div class="text-xs text-gray-300">
                            Email: <span class="font-mono text-cyan-300">{{ $owner->email }}</span> • Phone: <span class="font-bold text-white">{{ $owner->phone }}</span>
                        </div>
                        <div class="text-[11px] text-gray-400">
                            Registered on {{ $owner->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>

                    <!-- NID Previews or Placeholder -->
                    <div class="flex items-center gap-3">
                        <div class="px-3 py-2 rounded-xl bg-[#061527] border border-cyan-500/20 text-xs text-center">
                            <span class="text-gray-400 block text-[10px]">NID Front</span>
                            @if($owner->nid_front)
                                <a href="{{ route('admin.user.nid', ['user' => $owner->id, 'type' => 'front']) }}" target="_blank" class="text-[#19D3C5] hover:underline font-semibold flex items-center gap-1 justify-center">
                                    View Document ↗
                                </a>
                            @else
                                <span class="text-gray-500">Not Uploaded</span>
                            @endif
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-[#061527] border border-cyan-500/20 text-xs text-center">
                            <span class="text-gray-400 block text-[10px]">NID Back</span>
                            @if($owner->nid_back)
                                <a href="{{ route('admin.user.nid', ['user' => $owner->id, 'type' => 'back']) }}" target="_blank" class="text-[#19D3C5] hover:underline font-semibold flex items-center gap-1 justify-center">
                                    View Document ↗
                                </a>
                            @else
                                <span class="text-gray-500">Not Uploaded</span>
                            @endif
                        </div>
                    </div>

                    <!-- Approve / Reject Actions -->
                    <div class="flex items-center gap-2">
                        <button type="button"
                                wire:click="rejectOwner({{ $owner->id }})"
                                wire:confirm="Reject this owner registration?"
                                class="px-3.5 py-2 rounded-xl text-xs font-bold text-rose-400 bg-rose-500/10 border border-rose-500/30 hover:bg-rose-500/20 transition">
                            Reject
                        </button>
                        <button type="button"
                                wire:click="approveOwner({{ $owner->id }})"
                                class="px-5 py-2 rounded-xl text-xs font-bold text-[#061527] bg-[#19D3C5] hover:bg-[#15b8ab] transition shadow-md shadow-cyan-500/20">
                            ✓ Approve Owner
                        </button>
                    </div>
                </div>
            @empty
                <div class="glass-card p-12 rounded-2xl text-center border border-dashed border-gray-700">
                    <span class="text-3xl block mb-2">🎉</span>
                    <h3 class="text-base font-bold text-white">All space owners verified!</h3>
                    <p class="text-xs text-gray-400 mt-1">There are no pending owner accounts awaiting NID verification.</p>
                </div>
            @endforelse
        </div>
    @endif
</div>
