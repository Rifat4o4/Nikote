<x-layouts.app>
    <div class="max-w-md mx-auto px-4 py-12"
         x-data="{
             loginVal: '{{ addslashes(old('login', '')) }}',
             passVal: '',
             showPass: false,
             fillDemo(email, pass) {
                 this.loginVal = email;
                 this.passVal = pass;
             }
         }">
        
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-cyan-500/30 shadow-2xl space-y-6">
            <div class="text-center space-y-2">
                <div class="inline-flex justify-center mb-1">
                    <x-logo.mark size="48" />
                </div>
                <h1 class="text-2xl font-black text-white">Log in to Nikote</h1>
                <p class="text-xs text-gray-400">Access your Dhaka parking bookings or space manager</p>
            </div>

            <!-- Demo Logins Quick-Fill Pills -->
            <div class="p-3.5 rounded-2xl bg-[#061527]/90 border border-cyan-500/20 space-y-2">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block text-center">1-Click Demo Logins</span>
                <div class="grid grid-cols-3 gap-1.5 text-xs">
                    <button type="button" @click="fillDemo('driver@nikote.com', 'Demo@1234')" class="py-1.5 px-2 rounded-lg bg-cyan-500/10 hover:bg-cyan-500/20 text-[#19D3C5] font-bold border border-cyan-500/30 transition truncate">
                        🚗 Driver
                    </button>
                    <button type="button" @click="fillDemo('owner@nikote.com', 'Demo@1234')" class="py-1.5 px-2 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 text-[#1E90FF] font-bold border border-blue-500/30 transition truncate">
                        🏢 Owner
                    </button>
                    <button type="button" @click="fillDemo('admin@nikote.com', 'Demo@1234')" class="py-1.5 px-2 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 text-[#F59E2B] font-bold border border-amber-500/30 transition truncate">
                        ⚡ Admin
                    </button>
                </div>
            </div>

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <div class="flex items-start gap-1.5">
                            <span class="text-rose-400 font-bold shrink-0">✕</span>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs sm:text-sm">
                @csrf
                
                <div>
                    <label class="block font-bold text-gray-300 uppercase mb-1">Email or Phone Number</label>
                    <input type="text"
                           name="login"
                           x-model="loginVal"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="driver@nikote.com or 01700000000"
                           class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="font-bold text-gray-300 uppercase">Password</label>
                        <span class="text-[11px] text-gray-400 font-mono">Demo: Demo@1234</span>
                    </div>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'"
                               name="password"
                               x-model="passVal"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 pr-10 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute right-3 top-3 text-gray-400 hover:text-[#19D3C5] transition focus:outline-none"
                                title="Toggle password visibility">
                            <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-gray-300">
                        <input type="checkbox" name="remember" class="rounded bg-[#061527] border-cyan-500/30 text-[#19D3C5] focus:ring-0">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl btn-primary font-black text-sm shadow-xl shadow-amber-500/25 transition">
                    Sign In
                </button>
            </form>

            <div class="pt-2 text-center text-xs text-gray-400">
                Don't have an account yet?
                <a href="{{ route('register') }}" class="font-bold text-[#19D3C5] hover:underline ml-1">Create Account</a>
            </div>
        </div>
    </div>
</x-layouts.app>
