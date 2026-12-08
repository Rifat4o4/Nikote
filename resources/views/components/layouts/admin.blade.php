<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Nikote Admin Panel – Online Parking Management Dhaka' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#061527] text-white min-h-screen flex font-sans antialiased">
    <!-- Sidebar Navigation -->
    <aside class="w-64 bg-[#0B2545] border-r border-cyan-500/15 flex flex-col shrink-0 min-h-screen">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <x-logo.full height="40" theme="dark" />
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 text-xs font-semibold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard Overview</span>
            </a>

            <a href="{{ route('admin.verification') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.verification') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Verification Queue</span>
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Manage Users</span>
            </a>

            <a href="{{ route('admin.bookings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Bookings & Refunds</span>
            </a>

            <a href="{{ route('admin.payments') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.payments') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span>Payment Monitor</span>
            </a>

            <a href="{{ route('admin.complaints') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.complaints') ? 'bg-cyan-500/20 text-[#19D3C5] border border-cyan-500/30' : 'text-gray-300 hover:bg-[#0F3057] hover:text-white' }}">
                <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Complaints Support</span>
            </a>

            <div class="pt-4 border-t border-gray-800">
                <a href="{{ route('admin.export.bookings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-amber-400 hover:bg-[#0F3057] transition font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Export Bookings CSV</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>View Public App ↗</span>
                </a>
            </div>
        </nav>

        <!-- Admin Profile Strip -->
        <div class="p-4 border-t border-gray-800 flex items-center justify-between">
            <div class="flex items-center gap-2.5 text-xs truncate">
                <span class="w-8 h-8 rounded-full bg-[#F59E2B] text-[#061527] font-black flex items-center justify-center shrink-0">
                    A
                </span>
                <div class="truncate">
                    <div class="font-bold text-white truncate">Administrator</div>
                    <div class="text-[10px] text-gray-400 truncate">{{ auth()->user()->email ?? 'admin@nikote.com' }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout" class="text-gray-400 hover:text-rose-400 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Content Area -->
    <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        <header class="h-20 bg-[#0B2545]/80 backdrop-blur-md border-b border-cyan-500/15 flex items-center justify-between px-8">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md bg-cyan-500/20 text-[#19D3C5] font-mono text-xs font-bold">
                    Nikote Command Center
                </span>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="text-gray-400">Dhaka Time: <span class="font-mono text-white">{{ date('d M Y, h:i A') }}</span></span>
            </div>
        </header>

        <main class="flex-1 p-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
