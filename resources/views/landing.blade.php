<x-layouts.app>
    <!-- Hero Section with Brand Artwork Background -->
    <section class="relative min-h-[640px] lg:min-h-[720px] flex items-center justify-center overflow-hidden">
        <!-- Hero Background Artwork with Navy Gradient Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/brand/nikote-hero.jpg') }}"
                 alt="Dhaka Street Rickshaw and Parking Map Artwork"
                 class="w-full h-full object-cover object-center filter brightness-90">
            <!-- Signature Dark Navy Gradient Overlay to ensure WCAG AA contrast -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#061527]/95 via-[#0B2545]/90 to-[#061527]/85 backdrop-blur-[2px]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B2545] via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Column: Headlines & Search Form (Matching Image 3) -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Verified Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-xs sm:text-sm font-semibold text-[#19D3C5] backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-[#19D3C5] animate-ping"></span>
                        <span>{{ __('messages.badge_hero') }}</span>
                    </div>

                    <!-- Bilingual Headlines -->
                    <div class="space-y-2">
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight font-bangla tracking-normal">
                            {{ __('messages.tagline_bn') }}
                        </h1>
                        <p class="text-lg sm:text-xl font-medium text-gray-300">
                            {{ __('messages.tagline') }}
                        </p>
                    </div>

                    <!-- Interactive Search Card (Matching Image 3) -->
                    <div class="glass-panel p-5 sm:p-6 rounded-2xl shadow-2xl border border-cyan-500/30 space-y-4 max-w-xl"
                         x-data="{
                             destination: 'Gulshan 1, Dhaka',
                             radius: 1000,
                             timeSlot: 'Today, 10:00 to 18:00',
                             date: '{{ date('Y-m-d') }}',
                             startTime: '10:00',
                             endTime: '18:00',
                             lat: 23.7925,
                             lng: 90.4078,
                             customRadius: 1500,

                             setRadius(val) {
                                 this.radius = val;
                             },
                             useCurrentLocation() {
                                 if (navigator.geolocation) {
                                     navigator.geolocation.getCurrentPosition(pos => {
                                         this.lat = pos.coords.latitude;
                                         this.lng = pos.coords.longitude;
                                         this.destination = 'Current Location (GPS)';
                                     });
                                 }
                             }
                         }">
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">
                                {{ __('messages.search_placeholder') }}
                            </label>
                            <div class="relative">
                                <input type="text"
                                       x-model="destination"
                                       placeholder="e.g. Gulshan 1, Banani 11, Dhanmondi 27"
                                       class="w-full bg-[#061527]/80 text-white placeholder-gray-500 text-sm sm:text-base font-semibold px-4 py-3.5 pl-11 rounded-xl border border-cyan-500/30 focus:outline-none focus:border-[#19D3C5] focus:ring-1 focus:ring-[#19D3C5] transition shadow-inner">
                                <div class="absolute left-3.5 top-3.5 text-[#19D3C5]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <button type="button" @click="useCurrentLocation()" title="Use my current GPS location" class="absolute right-3 top-3 text-xs text-gray-400 hover:text-[#19D3C5] p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Distance Filter Pills & Time Selector -->
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <!-- Distance Chips: 500m / 1km / Custom -->
                            <div class="flex items-center gap-1.5 bg-[#061527]/70 p-1 rounded-xl border border-cyan-500/20 text-xs font-bold">
                                <button type="button"
                                        @click="setRadius(500)"
                                        :class="radius === 500 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'text-gray-300 hover:text-white'"
                                        class="px-3 py-1.5 rounded-lg transition">
                                    {{ __('messages.radius_500m') }}
                                </button>
                                <button type="button"
                                        @click="setRadius(1000)"
                                        :class="radius === 1000 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'text-gray-300 hover:text-white'"
                                        class="px-3 py-1.5 rounded-lg transition">
                                    {{ __('messages.radius_1km') }}
                                </button>
                                <button type="button"
                                        @click="setRadius(2500)"
                                        :class="radius > 1000 ? 'bg-[#19D3C5] text-[#061527] shadow' : 'text-gray-300 hover:text-white'"
                                        class="px-3 py-1.5 rounded-lg transition">
                                    {{ __('messages.radius_custom') }}
                                </button>
                            </div>

                            <!-- Time Selector Pill -->
                            <div class="px-3 py-1.5 rounded-xl bg-[#061527]/70 border border-cyan-500/20 text-xs font-semibold text-gray-200 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#F59E2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span x-text="timeSlot"></span>
                            </div>
                        </div>

                        <!-- Find Parking Near Me Button (Orange CTA matching mockup) -->
                        <a :href="`{{ route('search') }}?q=${encodeURIComponent(destination)}&lat=${lat}&lng=${lng}&radius=${radius}&date=${date}&start_time=${startTime}&end_time=${endTime}`"
                           class="w-full block text-center py-4 px-6 rounded-xl btn-primary text-base sm:text-lg font-extrabold shadow-xl shadow-amber-500/25 transform active:scale-[0.99] transition">
                            {{ __('messages.find_parking_btn') }}
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive Radar Map Preview (Matching Image 3) -->
                <div class="lg:col-span-5 hidden lg:block">
                    <div class="relative w-full aspect-square max-w-[460px] mx-auto">
                        <x-radar-map :spaces="$featuredSpaces" :centerLat="23.7925" :centerLng="90.4078" :radius="1000" />
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3-Step "How It Works" Section (Matching Image 3) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 sm:-mt-10 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <!-- Step 1: Search -->
            <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 transition">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-[#19D3C5] font-extrabold mb-3">
                    1
                </div>
                <h3 class="text-lg font-bold text-white mb-1.5">{{ __('messages.step_1_title') }}</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ __('messages.step_1_desc') }}</p>
            </div>

            <!-- Step 2: Reserve & Pay -->
            <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 transition">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-[#F59E2B] font-extrabold mb-3">
                    2
                </div>
                <h3 class="text-lg font-bold text-white mb-1.5">{{ __('messages.step_2_title') }}</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ __('messages.step_2_desc') }}</p>
            </div>

            <!-- Step 3: Navigate & Park -->
            <div class="glass-card p-6 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 transition">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/30 flex items-center justify-center text-[#1E90FF] font-extrabold mb-3">
                    3
                </div>
                <h3 class="text-lg font-bold text-white mb-1.5">{{ __('messages.step_3_title') }}</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ __('messages.step_3_desc') }}</p>
            </div>
        </div>
    </section>

    <!-- Featured Spaces in Dhaka -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-24">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Popular Dhaka Parking Spots</h2>
                <p class="text-sm text-gray-400 mt-1">Verified apartment garages and secure compounds near major work centers</p>
            </div>
            <a href="{{ route('search') }}" class="text-sm font-bold text-[#19D3C5] hover:underline flex items-center gap-1">
                <span>View all Dhaka spaces</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredSpaces->take(6) as $space)
                <x-cards.parking-card :space="$space" />
            @endforeach
        </div>
    </section>

    <!-- Space Owner Monetization CTA Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <div class="glass-panel p-8 sm:p-12 rounded-3xl border border-cyan-500/30 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                <x-logo.mark size="320" />
            </div>
            <div class="max-w-2xl space-y-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500/20 text-[#F59E2B] border border-amber-500/30">
                    Earn Passive Income
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight font-bangla">
                    আপনার অ্যাপার্টমেন্টের খালি গ্যারেজ বা পার্কিং স্লট থেকে আয় করুন
                </h2>
                <p class="text-sm sm:text-base text-gray-300 leading-relaxed">
                    List your home or office parking space on Nikote. You set your own hourly/daily price, available hours, and rules. Drivers are pre-verified, payments are deposited directly to your bank or mobile wallet, and slots are tracked in real-time.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ route('owner.dashboard') }}" class="py-3 px-6 rounded-xl btn-primary font-bold shadow-lg shadow-amber-500/20 transition">
                        Become a Space Owner
                    </a>
                    <a href="{{ route('faq') }}" class="py-3 px-6 rounded-xl bg-gray-800/80 hover:bg-gray-700 text-gray-200 font-semibold border border-gray-700 transition">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
