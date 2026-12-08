<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Lost on Dhaka Streets | Nikote</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#061527] text-white min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <img src="{{ asset('images/brand/nikote-hero.jpg') }}" alt="" class="w-full h-full object-cover">
    </div>

    <div class="max-w-md w-full glass-panel p-8 rounded-3xl border border-cyan-500/30 text-center space-y-5 relative z-10 shadow-2xl">
        <div class="relative inline-block">
            <x-logo.mark size="72" class="mx-auto animate-pulse" />
            <span class="absolute -bottom-2 -right-2 text-2xl">🛺</span>
        </div>

        <h1 class="text-6xl font-black text-[#F59E2B] tracking-tight">404</h1>
        <h2 class="text-xl font-bold text-white font-bangla">এই গলিতে কোনো পার্কিং নেই!</h2>
        <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
            The page you're navigating to seems to be off the Dhaka map grid. Let's redirect you back to nearby verified spaces.
        </p>

        <div class="pt-2">
            <a href="/" class="inline-block py-3.5 px-6 rounded-xl btn-primary text-sm font-bold shadow-lg shadow-amber-500/25">
                ← Return to Nikote Radar
            </a>
        </div>
    </div>
</body>
</html>
