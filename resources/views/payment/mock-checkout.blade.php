<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nikote Mock Payment Gateway Simulator</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#061527] text-white min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full glass-card p-6 sm:p-8 rounded-2xl shadow-2xl border border-cyan-500/30">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center p-3 rounded-full bg-cyan-500/10 border border-cyan-500/30 mb-3">
                <x-logo.mark size="40" />
            </div>
            <h1 class="text-xl font-extrabold text-white">Payment Simulator (Dev Mode)</h1>
            <p class="text-xs text-gray-400 mt-1">Simulating Bangladesh Payment Gateways (bKash / Nagad / Cards)</p>
        </div>

        <div class="bg-[#0B2545]/80 rounded-xl p-4 border border-cyan-500/20 mb-6 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-400">Booking Code:</span>
                <span class="font-mono font-bold text-cyan-400">{{ $payment->booking->code }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Parking Space:</span>
                <span class="font-semibold text-white truncate max-w-[200px]">{{ $payment->booking->parkingSpace->title }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Driver:</span>
                <span class="text-white">{{ $payment->booking->driver->name }}</span>
            </div>
            <div class="border-t border-gray-700/60 pt-2 flex justify-between items-center">
                <span class="font-bold text-gray-300">Amount Due:</span>
                <span class="text-2xl font-black text-[#F59E2B]">BDT {{ number_format($payment->amount, 2) }}</span>
            </div>
        </div>

        <div class="space-y-3">
            <form action="{{ route('payment.callback', ['gateway' => 'mock']) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                <input type="hidden" name="status" value="success">
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl font-bold text-[#061527] bg-[#19D3C5] hover:bg-[#15b8ab] transition shadow-lg shadow-cyan-500/20 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Simulate Successful Payment
                </button>
            </form>

            <form action="{{ route('payment.callback', ['gateway' => 'mock']) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                <input type="hidden" name="status" value="cancel">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-semibold text-gray-300 bg-gray-800/80 hover:bg-gray-700 transition border border-gray-700 flex items-center justify-center gap-2 text-sm">
                    Cancel and Return to Checkout
                </button>
            </form>

            <form action="{{ route('payment.callback', ['gateway' => 'mock']) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                <input type="hidden" name="status" value="failed">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-semibold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 transition border border-rose-500/30 flex items-center justify-center gap-2 text-sm">
                    Simulate Failed Payment
                </button>
            </form>
        </div>

        <p class="text-[11px] text-center text-gray-500 mt-6">
            In live production, users are redirected directly to bKash / Nagad / SSLCommerz payment portals.
        </p>
    </div>
</body>
</html>
