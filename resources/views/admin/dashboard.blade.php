<x-layouts.admin title="Nikote Admin Command Center">
    <div class="space-y-8">
        <!-- Top Title & Welcome -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">System Executive Dashboard</h1>
                <p class="text-xs sm:text-sm text-gray-400 mt-1">Real-time overview of Dhaka parking network operations</p>
            </div>
            <a href="{{ route('admin.export.bookings') }}" class="btn-primary py-2.5 px-4 rounded-xl text-xs font-bold shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export Bookings CSV</span>
            </a>
        </div>

        <!-- Pending Verification Action Alert Bar -->
        @if($pendingOwnersCount > 0 || $pendingSpacesCount > 0 || $pendingComplaintsCount > 0)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @if($pendingOwnersCount > 0)
                    <a href="{{ route('admin.verification') }}" class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-between hover:bg-amber-500/15 transition">
                        <div>
                            <span class="text-xs font-bold text-amber-400 uppercase">Pending Owners</span>
                            <div class="text-xl font-black text-white mt-0.5">{{ $pendingOwnersCount }} NID verifications</div>
                        </div>
                        <span class="text-amber-400 text-lg">→</span>
                    </a>
                @endif

                @if($pendingSpacesCount > 0)
                    <a href="{{ route('admin.verification') }}" class="p-4 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-between hover:bg-cyan-500/15 transition">
                        <div>
                            <span class="text-xs font-bold text-[#19D3C5] uppercase">Pending Spaces</span>
                            <div class="text-xl font-black text-white mt-0.5">{{ $pendingSpacesCount }} space reviews</div>
                        </div>
                        <span class="text-[#19D3C5] text-lg">→</span>
                    </a>
                @endif

                @if($pendingComplaintsCount > 0)
                    <a href="{{ route('admin.complaints') }}" class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-between hover:bg-rose-500/15 transition">
                        <div>
                            <span class="text-xs font-bold text-rose-400 uppercase">Open Complaints</span>
                            <div class="text-xl font-black text-white mt-0.5">{{ $pendingComplaintsCount }} issues</div>
                        </div>
                        <span class="text-rose-400 text-lg">→</span>
                    </a>
                @endif
            </div>
        @endif

        <!-- Financial KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass-card p-5 rounded-2xl border border-cyan-500/20 space-y-1">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Gross Platform Volume</span>
                <div class="text-2xl sm:text-3xl font-black text-white">
                    BDT {{ number_format($stats['gross_revenue'], 0) }}
                </div>
                <span class="text-[11px] text-gray-400">Total processed bookings</span>
            </div>

            <div class="glass-card p-5 rounded-2xl border border-emerald-500/30 space-y-1">
                <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider">Nikote Commission (10%)</span>
                <div class="text-2xl sm:text-3xl font-black text-emerald-400">
                    BDT {{ number_format($stats['platform_commission'], 0) }}
                </div>
                <span class="text-[11px] text-gray-400">Net platform revenue</span>
            </div>

            <div class="glass-card p-5 rounded-2xl border border-cyan-500/20 space-y-1">
                <span class="text-[11px] font-bold text-[#19D3C5] uppercase tracking-wider">Owner Payouts (90%)</span>
                <div class="text-2xl sm:text-3xl font-black text-[#19D3C5]">
                    BDT {{ number_format($stats['owner_payouts'], 0) }}
                </div>
                <span class="text-[11px] text-gray-400">Disbursed to space owners</span>
            </div>

            <div class="glass-card p-5 rounded-2xl border border-amber-500/30 space-y-1">
                <span class="text-[11px] font-bold text-[#F59E2B] uppercase tracking-wider">Completed Bookings</span>
                <div class="text-2xl sm:text-3xl font-black text-[#F59E2B]">
                    {{ $stats['completed_bookings'] }} / {{ $stats['total_bookings'] }}
                </div>
                <span class="text-[11px] text-gray-400">{{ $stats['cancelled_bookings'] }} cancelled & refunded</span>
            </div>
        </div>

        <!-- Popular Dhaka Districts Ranking Table -->
        <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
            <div class="p-5 border-b border-gray-800">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>📍</span>
                    <span>Dhaka Parking Hub Performance</span>
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                        <tr>
                            <th class="py-3 px-6">Dhaka District / Area</th>
                            <th class="py-3 px-6">Total Bookings</th>
                            <th class="py-3 px-6">Total Volume (BDT)</th>
                            <th class="py-3 px-6">10% Platform Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-gray-300">
                        @foreach($stats['popular_areas'] as $area)
                            <tr class="hover:bg-[#0B2545]/50 transition">
                                <td class="py-3 px-6 font-bold text-white">{{ $area->area }}</td>
                                <td class="py-3 px-6 font-semibold text-cyan-300">{{ $area->total_bookings }}</td>
                                <td class="py-3 px-6 font-bold text-[#F59E2B]">BDT {{ number_format($area->total_revenue, 0) }}</td>
                                <td class="py-3 px-6 text-emerald-400 font-bold">BDT {{ number_format($area->total_revenue * 0.10, 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Bookings Table -->
        <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
            <div class="p-5 border-b border-gray-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <x-logo.mark size="20" />
                    <span>Recent Driver Bookings</span>
                </h3>
                <a href="{{ route('admin.bookings') }}" class="text-xs font-bold text-[#19D3C5] hover:underline">View All →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                        <tr>
                            <th class="py-3 px-6">Code</th>
                            <th class="py-3 px-6">Driver</th>
                            <th class="py-3 px-6">Parking Space</th>
                            <th class="py-3 px-6">Time Slot</th>
                            <th class="py-3 px-6">Amount</th>
                            <th class="py-3 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-gray-300">
                        @foreach($recentBookings as $b)
                            <tr class="hover:bg-[#0B2545]/50 transition">
                                <td class="py-3 px-6 font-mono font-bold text-[#F59E2B]">{{ $b->code }}</td>
                                <td class="py-3 px-6 font-semibold text-white">{{ $b->driver->name }}</td>
                                <td class="py-3 px-6 truncate max-w-[180px]">{{ $b->parkingSpace->title }}</td>
                                <td class="py-3 px-6 text-xs text-gray-400">{{ $b->start_at->format('M d, h:i A') }}</td>
                                <td class="py-3 px-6 font-bold text-white">BDT {{ number_format($b->amount, 0) }}</td>
                                <td class="py-3 px-6">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $b->status->badgeClasses() }}">
                                        {{ $b->status->label() }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
