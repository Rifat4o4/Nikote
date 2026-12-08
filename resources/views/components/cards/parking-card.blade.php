@props([
    'space',
    'isSelected' => false,
])

<div id="space-card-{{ $space->id }}"
     class="glass-card glass-card-hover p-4 sm:p-5 rounded-2xl relative transition-all duration-300 {{ $isSelected ? 'ring-2 ring-[#F59E2B] border-[#F59E2B] bg-[#0F3057]/90' : 'border-cyan-500/15' }}">

    <div class="flex items-start justify-between gap-3">
        <!-- Title & Badges -->
        <div class="flex-1 min-w-0">
            <h3 class="font-bold text-base sm:text-lg text-white truncate group-hover:text-[#19D3C5] transition">
                {{ $space->title }}
            </h3>
            <p class="text-xs sm:text-sm text-gray-300 mt-1 line-clamp-1">
                {{ $space->rules ?? ($space->vehicle_type . ' • ' . $space->size . ' slot') }}
            </p>
        </div>

        <!-- Price -->
        <div class="text-right shrink-0">
            <div class="text-base sm:text-lg font-black text-[#F59E2B]">
                BDT {{ number_format($space->price_per_hour, 0) }}<span class="text-xs font-semibold text-gray-400">/hr</span>
            </div>
            @if($space->price_per_day)
                <div class="text-[10px] text-gray-400">
                    BDT {{ number_format($space->price_per_day, 0) }}/day
                </div>
            @endif
        </div>
    </div>

    <!-- Distance, Rating & CTA -->
    <div class="mt-4 pt-3 border-t border-gray-700/50 flex items-center justify-between gap-2">
        <div class="flex items-center gap-3 text-xs">
            <!-- Distance in Teal -->
            <div class="flex items-center gap-1 font-bold text-[#19D3C5]">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>
                    @if(isset($space->distance))
                        {{ $space->distance < 1000 ? round($space->distance) . ' m' : round($space->distance / 1000, 1) . ' km' }}
                    @else
                        {{ round($space->price_per_hour * 5) }} m
                    @endif
                </span>
            </div>

            <!-- Driving ETA if computed -->
            @if(!empty($space->driving_duration_text))
                <span class="text-gray-400">•</span>
                <span class="text-gray-300 font-medium flex items-center gap-1">
                    <svg class="w-3 h-3 text-[#1E90FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ $space->driving_duration_text }}
                </span>
            @endif

            <!-- Rating -->
            <span class="text-gray-400">•</span>
            <div class="flex items-center gap-1 text-amber-400 font-semibold">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>{{ $space->avg_rating > 0 ? number_format($space->avg_rating, 1) : '4.8' }}</span>
            </div>
        </div>

        <!-- Reserve CTA Button -->
        <a href="{{ route('parking.show', $space->id) }}"
           class="btn-primary py-1.5 px-4 rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-amber-500/20 hover:scale-105 transition">
            {{ __('messages.reserve') }}
        </a>
    </div>
</div>
