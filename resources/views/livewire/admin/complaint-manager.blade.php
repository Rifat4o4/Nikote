<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white">Driver Complaints & Dispute Resolution</h1>
            <p class="text-xs text-gray-400 mt-0.5">Review parking access issues, safety disputes, and provide resolutions</p>
        </div>

        <select wire:model.live="statusFilter" class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
            <option value="all">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="under_review">Under Review</option>
            <option value="resolved">Resolved</option>
            <option value="dismissed">Dismissed</option>
        </select>
    </div>

    @if($feedbackMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $feedbackMessage }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($complaints as $c)
            <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 space-y-3">
                <div class="flex items-start justify-between gap-3 pb-2 border-b border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-xs text-amber-400">#{{ $c->id }}</span>
                        <span class="font-bold text-white text-sm">{{ $c->complainant->name }}</span>
                        <span class="text-xs text-gray-400">({{ $c->complainant->phone }})</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                        {{ $c->status->value === 'resolved' ? 'bg-emerald-500/20 text-emerald-300' : ($c->status->value === 'pending' ? 'bg-rose-500/20 text-rose-300' : 'bg-gray-700 text-gray-300') }}">
                        {{ $c->status->label() }}
                    </span>
                </div>

                <div class="text-xs text-gray-300 leading-relaxed bg-[#061527] p-3.5 rounded-xl border border-gray-800">
                    <span class="font-bold text-gray-400 block mb-1">Driver's Complaint:</span>
                    "{{ $c->description }}"
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-400">
                    <div>
                        <span>Space: <b class="text-white">{{ $c->booking->parkingSpace->title }}</b></span>
                        <span class="ml-2 font-mono text-[#F59E2B]">{{ $c->booking->code }}</span>
                    </div>
                    <span>Submitted {{ $c->created_at->format('M d, Y h:i A') }}</span>
                </div>

                @if($c->resolution)
                    <div class="text-xs text-emerald-300 bg-emerald-500/10 p-3 rounded-xl border border-emerald-500/30">
                        <span class="font-bold text-emerald-400 block mb-0.5">Admin Resolution:</span>
                        {{ $c->resolution }}
                    </div>
                @endif

                @if($c->status->value !== 'resolved')
                    <div class="pt-2 flex items-center justify-end gap-2 border-t border-gray-800">
                        <button type="button" wire:click="dismissComplaint({{ $c->id }})" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-gray-400 hover:text-white transition">
                            Dismiss
                        </button>
                        <button type="button" wire:click="openResolveModal({{ $c->id }})" class="btn-primary px-4 py-1.5 rounded-lg text-xs font-bold shadow">
                            Resolve & Reply
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <div class="glass-card p-12 rounded-2xl text-center border border-dashed border-gray-700">
                <span class="text-3xl block mb-2">🛡️</span>
                <h4 class="text-base font-bold text-white">No complaints reported</h4>
                <p class="text-xs text-gray-400 mt-1">Driver disputes and space reports will appear here for mediation.</p>
            </div>
        @endforelse

        <div>
            {{ $complaints->links() }}
        </div>
    </div>

    <!-- Resolve Modal -->
    @if($showResolveModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div class="glass-panel max-w-md w-full p-6 rounded-2xl border border-cyan-500/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-gray-700">
                    <h3 class="text-base font-bold text-white">Resolve Complaint</h3>
                    <button wire:click="$set('showResolveModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Resolution Summary Note</label>
                    <textarea wire:model="resolutionNote" rows="4" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-xs text-white focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button wire:click="$set('showResolveModal', false)" class="px-4 py-2 rounded-xl text-xs text-gray-300 hover:text-white">Cancel</button>
                    <button wire:click="resolveComplaint" class="btn-primary px-5 py-2 rounded-xl text-xs font-bold shadow">
                        Mark Resolved
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
