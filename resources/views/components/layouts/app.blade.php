<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'নিকটে (Nikote) – Online Parking Management System Dhaka' }}</title>
    <meta name="description" content="Find and book verified private parking in Dhaka within 500m or 1km. Instant booking with bKash, Nagad, and Cards.">

    <!-- Open Graph / Brand Artwork -->
    <meta property="og:title" content="নিকটে (Nikote) – Online Parking Dhaka">
    <meta property="og:description" content="গন্তব্যের নিকটে, গাড়ির নিশ্চিন্ত ঠাঁই - Parking, right near where you're going.">
    <meta property="og:image" content="{{ asset('images/brand/nikote-hero.jpg') }}">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS for Map Fallback -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#0B2545] text-white min-h-screen flex flex-col font-sans selection:bg-[#19D3C5] selection:text-[#061527] pb-16 md:pb-0">

    <!-- Top Navigation -->
    <x-navigation.navbar />

    <!-- Flash Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="p-4 mb-4 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-4 rounded-xl bg-rose-500/20 border border-rose-500/40 text-rose-300 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-4 mb-4 rounded-xl bg-amber-500/20 border border-amber-500/40 text-amber-300 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Rich Brand Footer -->
    <footer class="bg-[#061527] border-t border-cyan-500/15 pt-12 pb-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-gray-800">
                <!-- Col 1: Brand Info -->
                <div class="space-y-4 md:col-span-1">
                    <x-logo.full height="52" theme="dark" />
                    <p class="text-xs text-gray-400 leading-relaxed font-bangla">
                        গন্তব্যের নিকটে, গাড়ির নিশ্চিন্ত ঠাঁই। ঢাকা শহরের যেকোনো প্রাইভেট ও অ্যাপার্টমেন্ট পার্কিং খুঁজে নিন সহজেই।
                    </p>
                    <div class="flex items-center gap-2 text-xs text-[#19D3C5] font-semibold">
                        <span class="w-2 h-2 rounded-full bg-[#19D3C5] animate-ping"></span>
                        <span>Covering all major Dhaka districts</span>
                    </div>
                </div>

                <!-- Col 2: Dhaka Areas -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Popular Hubs</h4>
                    <ul class="space-y-1.5 text-xs text-gray-400">
                        <li><a href="{{ route('search', ['area' => 'Gulshan']) }}" class="hover:text-[#19D3C5] transition">Gulshan 1 & 2</a></li>
                        <li><a href="{{ route('search', ['area' => 'Banani']) }}" class="hover:text-[#19D3C5] transition">Banani & Kemal Ataturk</a></li>
                        <li><a href="{{ route('search', ['area' => 'Dhanmondi']) }}" class="hover:text-[#19D3C5] transition">Dhanmondi 27 & Lake</a></li>
                        <li><a href="{{ route('search', ['area' => 'Motijheel']) }}" class="hover:text-[#19D3C5] transition">Motijheel & Dilkusha C/A</a></li>
                        <li><a href="{{ route('search', ['area' => 'Uttara']) }}" class="hover:text-[#19D3C5] transition">Uttara Metro Stations</a></li>
                    </ul>
                </div>

                <!-- Col 3: Space Owners -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Space Owners</h4>
                    <ul class="space-y-1.5 text-xs text-gray-400">
                        <li><a href="{{ route('owner.dashboard') }}" class="hover:text-[#19D3C5] transition">List Your Apartment Garage</a></li>
                        <li><a href="{{ route('owner.dashboard') }}" class="hover:text-[#19D3C5] transition">Owner Earnings & Calculator</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[#19D3C5] transition">Security & Verification</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[#19D3C5] transition">Insurance & Guidelines</a></li>
                    </ul>
                </div>

                <!-- Col 4: Payment Partners Trust Strip -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Secured Payments</h4>
                    <p class="text-xs text-gray-400 mb-3">Instant checkout with local wallets and card gateways.</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded bg-[#E2136E]/20 text-[#E2136E] border border-[#E2136E]/40 text-xs font-bold">bKash</span>
                        <span class="px-2.5 py-1 rounded bg-[#F7941D]/20 text-[#F7941D] border border-[#F7941D]/40 text-xs font-bold">Nagad</span>
                        <span class="px-2.5 py-1 rounded bg-[#1E90FF]/20 text-[#1E90FF] border border-[#1E90FF]/40 text-xs font-bold">Visa / Master</span>
                        <span class="px-2.5 py-1 rounded bg-[#19D3C5]/20 text-[#19D3C5] border border-[#19D3C5]/40 text-xs font-bold">SSLCommerz</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 gap-3">
                <p>&copy; {{ date('Y') }} Nikote (নিকটে). All rights reserved. Designed for Dhaka, Bangladesh.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('faq') }}" class="hover:text-gray-300 transition">Terms</a>
                    <a href="{{ route('faq') }}" class="hover:text-gray-300 transition">Privacy</a>
                    <a href="{{ route('contact') }}" class="hover:text-gray-300 transition">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Navigation Bottom Bar -->
    <x-navigation.mobile-bottom-bar />

    <!-- Leaflet JS for Fallback -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @livewireScripts
</body>
</html>
