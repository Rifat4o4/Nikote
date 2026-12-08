@php
    $currentLocale = app()->getLocale();
@endphp

<header class="sticky top-0 z-40 w-full glass-panel border-b border-cyan-500/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group transition transform hover:scale-[1.02]">
                <x-logo.full height="44" theme="dark" />
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('search') }}" class="text-gray-200 hover:text-[#19D3C5] transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#19D3C5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    {{ __('messages.find_parking') }}
                </a>
                <a href="{{ route('owner.dashboard') }}" class="text-gray-200 hover:text-[#19D3C5] transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#1E90FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    {{ __('messages.list_space') }}
                </a>
                <a href="{{ route('faq') }}" class="text-gray-200 hover:text-[#19D3C5] transition">
                    {{ __('messages.faq') }}
                </a>
            </nav>

            <!-- Right Actions: Language Switcher + Auth -->
            <div class="flex items-center gap-4">
                <!-- Language Switcher Pill -->
                <div class="inline-flex items-center rounded-full bg-[#0B2545]/90 border border-cyan-500/25 p-1 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1 rounded-full transition {{ $currentLocale === 'en' ? 'bg-[#19D3C5] text-[#061527] font-bold shadow' : 'text-gray-300 hover:text-white' }}">
                        EN
                    </a>
                    <span class="text-gray-500 px-0.5">|</span>
                    <a href="{{ route('locale.switch', 'bn') }}" class="px-2.5 py-1 rounded-full transition {{ $currentLocale === 'bn' ? 'bg-[#19D3C5] text-[#061527] font-bold shadow' : 'text-gray-300 hover:text-white' }}">
                        বাংলা
                    </a>
                </div>

                <!-- User Session / Login Button -->
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2.5 py-1.5 px-3 rounded-full bg-[#0F3057] border border-cyan-500/30 text-sm text-white hover:border-cyan-400 transition">
                            <span class="w-7 h-7 rounded-full bg-gradient-to-tr from-[#19D3C5] to-[#1E90FF] flex items-center justify-center font-bold text-xs text-[#061527]">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="hidden sm:inline font-semibold max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-cyan-400 transition" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>

                        <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-52 glass-panel rounded-xl shadow-xl py-2 z-50 border border-cyan-500/20 text-sm">
                            <div class="px-4 py-2 border-b border-gray-700/50">
                                <p class="text-xs text-gray-400">Signed in as</p>
                                <p class="font-bold text-white truncate">{{ auth()->user()->email }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-cyan-500/20 text-cyan-300">
                                    {{ auth()->user()->role->label() }}
                                </span>
                            </div>

                            <a href="{{ route('driver.bookings') }}" class="block px-4 py-2 text-gray-200 hover:bg-[#134074]/50 hover:text-[#19D3C5] transition">
                                {{ __('messages.my_bookings') }}
                            </a>

                            @if(auth()->user()->isOwner() || auth()->user()->isAdmin())
                                <a href="{{ route('owner.dashboard') }}" class="block px-4 py-2 text-gray-200 hover:bg-[#134074]/50 hover:text-[#19D3C5] transition">
                                    {{ __('messages.owner_dashboard') }}
                                </a>
                            @endif

                            @if(auth()->user()->isAdmin())
                                <a href="/admin" class="block px-4 py-2 text-amber-400 font-semibold hover:bg-[#134074]/50 transition">
                                    {{ __('messages.admin_panel') }}
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-700/50 mt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-rose-400 hover:bg-rose-500/10 transition">
                                    {{ __('messages.logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="py-2 px-5 rounded-full btn-primary text-sm font-bold shadow-lg shadow-amber-500/20 flex items-center gap-1.5 transition">
                        {{ __('messages.login') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
