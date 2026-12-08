<nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-[#061527]/95 backdrop-blur-lg border-t border-cyan-500/20 py-2 px-6">
    <div class="flex items-center justify-around text-xs font-semibold">
        <!-- Search -->
        <a href="{{ route('search') }}" class="flex flex-col items-center gap-1 transition {{ request()->routeIs('search', 'home') ? 'text-[#19D3C5]' : 'text-gray-400 hover:text-gray-200' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>Search</span>
        </a>

        <!-- Bookings -->
        <a href="{{ route('driver.bookings') }}" class="flex flex-col items-center gap-1 transition {{ request()->routeIs('driver.bookings', 'booking.*') ? 'text-[#19D3C5]' : 'text-gray-400 hover:text-gray-200' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Bookings</span>
        </a>

        <!-- Profile / Owner -->
        @auth
            <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('driver.bookings') }}" class="flex flex-col items-center gap-1 transition {{ request()->routeIs('owner.*') ? 'text-[#19D3C5]' : 'text-gray-400 hover:text-gray-200' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profile</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#19D3C5] transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                <span>Login</span>
            </a>
        @endauth
    </div>
</nav>
