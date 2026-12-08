<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white">Payment & Gateway Monitor</h1>
            <p class="text-xs text-gray-400 mt-0.5">Real-time gateway settlements, idempotency logs, and raw webhook payloads</p>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search Txn ID, Gateway ID, Code..."
                   class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-4 py-2 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-[#19D3C5] w-full sm:w-64">

            <select wire:model.live="gatewayFilter" class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                <option value="all">All Gateways</option>
                <option value="bkash">bKash</option>
                <option value="nagad">Nagad</option>
                <option value="sslcommerz">SSLCommerz</option>
                <option value="mock">Demo Simulator</option>
            </select>
        </div>
    </div>

    <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                    <tr>
                        <th class="py-3.5 px-6">Gateway</th>
                        <th class="py-3.5 px-6">Txn ID / Gateway ID</th>
                        <th class="py-3.5 px-6">Booking</th>
                        <th class="py-3.5 px-6">Gross Amount</th>
                        <th class="py-3.5 px-6">Commission</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Raw Events</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($payments as $p)
                        <tr class="hover:bg-[#0B2545]/50 transition">
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase
                                    @if($p->gateway->value === 'bkash') bg-[#E2136E]/20 text-[#E2136E] border border-[#E2136E]/40
                                    @elseif($p->gateway->value === 'nagad') bg-[#F7941D]/20 text-[#F7941D] border border-[#F7941D]/40
                                    @elseif($p->gateway->value === 'sslcommerz') bg-[#1E90FF]/20 text-[#1E90FF] border border-[#1E90FF]/40
                                    @else bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/40 @endif">
                                    {{ $p->gateway->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-mono font-bold text-white">{{ $p->txn_id ?? 'Pending Txn' }}</div>
                                <div class="font-mono text-[11px] text-gray-400 truncate max-w-[180px]">{{ $p->gateway_payment_id }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-mono font-bold text-[#F59E2B]">{{ $p->booking->code }}</div>
                                <div class="text-[11px] text-gray-400 truncate max-w-[160px]">{{ $p->booking->driver->name }}</div>
                            </td>
                            <td class="py-4 px-6 font-bold text-white">
                                BDT {{ number_format($p->amount, 0) }}
                            </td>
                            <td class="py-4 px-6 font-bold text-emerald-400">
                                BDT {{ number_format($p->commission, 0) }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $p->status->value === 'paid' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : ($p->status->value === 'refunded' ? 'bg-blue-500/20 text-blue-300 border border-blue-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30') }}">
                                    {{ $p->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button type="button" wire:click="viewEvents({{ $p->id }})" class="text-xs text-[#19D3C5] hover:underline font-mono">
                                    View Audit Log ↗
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No payment events logged yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-800">
            {{ $payments->links() }}
        </div>
    </div>

    <!-- Raw Event Log Viewer Modal -->
    @if($showEventModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div class="glass-panel max-w-2xl w-full p-6 sm:p-8 rounded-3xl border border-cyan-500/30 shadow-2xl space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-gray-700">
                    <div>
                        <h3 class="text-base font-bold text-white">Raw Gateway Event Stream</h3>
                        <p class="text-xs text-gray-400">Payment #{{ $inspectedPayment->id }} • {{ $inspectedPayment->gateway->label() }}</p>
                    </div>
                    <button wire:click="$set('showEventModal', false)" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <div class="space-y-3 font-mono text-xs">
                    @forelse($events as $ev)
                        <div class="bg-[#061527] p-3.5 rounded-xl border border-cyan-500/20 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] text-gray-400">
                                <span class="px-2 py-0.5 rounded font-bold uppercase bg-cyan-500/20 text-[#19D3C5]">{{ $ev->type }}</span>
                                <span>IP: {{ $ev->ip ?? 'Internal' }} • {{ $ev->created_at->format('Y-m-d H:i:s') }}</span>
                            </div>
                            <pre class="text-[11px] text-gray-300 overflow-x-auto p-2 bg-[#0B2545]/50 rounded-lg max-h-36">{{ json_encode($ev->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    @empty
                        <div class="text-gray-400 text-center py-6">No raw events recorded for this payment yet.</div>
                    @endforelse
                </div>

                <div class="pt-2 text-right">
                    <button wire:click="$set('showEventModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-300 hover:text-white">Close</button>
                </div>
            </div>
        </div>
    @endif
</div>
