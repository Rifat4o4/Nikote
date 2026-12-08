<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white">User Accounts</h1>
            <p class="text-xs text-gray-400 mt-0.5">Manage drivers, space owners, and administrative privileges</p>
        </div>

        <!-- Search & Filter Controls -->
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search name, email, phone..."
                   class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-4 py-2 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-[#19D3C5] w-full sm:w-64">

            <select wire:model.live="roleFilter" class="bg-[#0B2545] border border-cyan-500/25 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                <option value="all">All Roles</option>
                <option value="driver">Drivers</option>
                <option value="owner">Owners</option>
                <option value="admin">Admins</option>
            </select>
        </div>
    </div>

    @if($feedbackMessage)
        <div class="p-4 rounded-xl bg-cyan-500/20 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm">
            {{ $feedbackMessage }}
        </div>
    @endif

    <div class="glass-panel rounded-3xl border border-cyan-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#061527] text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-800">
                    <tr>
                        <th class="py-3.5 px-6">User</th>
                        <th class="py-3.5 px-6">Phone</th>
                        <th class="py-3.5 px-6">Role</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6">Vehicles / Spaces</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#0B2545]/50 transition">
                            <td class="py-4 px-6">
                                <div class="font-bold text-white">{{ $user->name }}</div>
                                <div class="text-[11px] text-gray-400 font-mono">{{ $user->email }}</div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-white">
                                {{ $user->phone ?? '—' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    {{ $user->role->value === 'admin' ? 'bg-amber-500/20 text-[#F59E2B] border border-amber-500/30' : ($user->role->value === 'owner' ? 'bg-blue-500/20 text-[#1E90FF] border border-blue-500/30' : 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30') }}">
                                    {{ $user->role->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $user->status->value === 'active' ? 'text-emerald-400 bg-emerald-500/10' : ($user->status->value === 'pending' ? 'text-amber-400 bg-amber-500/10' : 'text-rose-400 bg-rose-500/10') }}">
                                    {{ $user->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-300">
                                @if($user->isDriver())
                                    <span>{{ $user->vehicles->count() }} vehicle(s)</span>
                                @elseif($user->isOwner())
                                    <span>{{ $user->parkingSpaces->count() }} space(s)</span>
                                @else
                                    <span>System Administrator</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if(!$user->isAdmin())
                                    <button type="button"
                                            wire:click="toggleStatus({{ $user->id }})"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition
                                                {{ $user->status->value === 'active' ? 'text-rose-400 bg-rose-500/10 hover:bg-rose-500/20' : 'text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20' }}">
                                        {{ $user->status->value === 'active' ? 'Suspend' : 'Reactivate' }}
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">No users found matching query.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-800">
            {{ $users->links() }}
        </div>
    </div>
</div>
