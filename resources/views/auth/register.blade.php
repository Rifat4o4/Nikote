<x-layouts.app>
    <div class="max-w-lg mx-auto px-4 py-12"
         x-data="{
             role: 'driver',
             password: '',
             password_confirmation: '',
             showPassword: false,
             showConfirm: false,

             get hasMinLen() {
                 return this.password.length >= 8;
             },
             get hasMixedCase() {
                 return /[a-z]/.test(this.password) && /[A-Z]/.test(this.password);
             },
             get hasNumber() {
                 return /\d/.test(this.password);
             },
             get hasSymbol() {
                 return /[^A-Za-z0-9]/.test(this.password);
             },
             get strengthScore() {
                 let score = 0;
                 if (this.hasMinLen) score++;
                 if (this.hasMixedCase) score++;
                 if (this.hasNumber) score++;
                 if (this.hasSymbol) score++;
                 return score;
             },
             get strengthLabel() {
                 if (this.password.length === 0) return '';
                 if (this.strengthScore <= 1) return 'Weak';
                 if (this.strengthScore <= 3) return 'Moderate';
                 return 'Strong (Meets all requirements)';
             },
             get passwordsMatch() {
                 return this.password_confirmation.length > 0 && this.password === this.password_confirmation;
             }
         }">
        
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-cyan-500/30 shadow-2xl space-y-6">
            <div class="text-center space-y-1">
                <div class="inline-flex justify-center mb-1">
                    <x-logo.mark size="44" />
                </div>
                <h1 class="text-2xl font-black text-white">Join Nikote Dhaka</h1>
                <p class="text-xs text-gray-400">Park safely or monetize your vacant parking spot</p>
            </div>

            <!-- Role Selector Pill -->
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">I want to join as</label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button"
                            @click="role = 'driver'"
                            :class="role === 'driver' ? 'bg-[#19D3C5] text-[#061527] font-black border-[#19D3C5] shadow-lg shadow-cyan-500/20' : 'bg-[#061527] text-gray-300 border-gray-700'"
                            class="py-3 px-4 rounded-xl text-xs sm:text-sm font-bold border transition flex items-center justify-center gap-2">
                        <span>🚗</span>
                        <span>Vehicle Driver</span>
                    </button>

                    <button type="button"
                            @click="role = 'owner'"
                            :class="role === 'owner' ? 'bg-[#19D3C5] text-[#061527] font-black border-[#19D3C5] shadow-lg shadow-cyan-500/20' : 'bg-[#061527] text-gray-300 border-gray-700'"
                            class="py-3 px-4 rounded-xl text-xs sm:text-sm font-bold border transition flex items-center justify-center gap-2">
                        <span>🏢</span>
                        <span>Space Owner</span>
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

            <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs sm:text-sm">
                @csrf
                <input type="hidden" name="role" x-model="role">

                <div>
                    <label class="block font-bold text-gray-300 uppercase mb-1">Full Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="e.g. Md. Rifat Hossain"
                           class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                    @error('name') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Email Address</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               placeholder="yourname@gmail.com"
                               class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                        @error('email') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-bold text-gray-300 uppercase mb-1">Phone Number</label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               required
                               placeholder="01700000000"
                               class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                        @error('phone') <span class="text-rose-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Driver specific field: Vehicle Plate Number -->
                <div x-show="role === 'driver'" class="space-y-3 pt-1">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Vehicle Type</label>
                            <select name="vehicle_type" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white focus:outline-none">
                                <option value="sedan">Sedan Car</option>
                                <option value="suv">SUV / Jeep</option>
                                <option value="bike">Motorcycle</option>
                                <option value="microbus">Microbus</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">License Plate No.</label>
                            <input type="text" name="plate_no" placeholder="DHA-GA-11-2024" class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Owner specific field: NID verification -->
                <div x-show="role === 'owner'" class="space-y-3 pt-1 bg-[#061527]/70 p-4 rounded-2xl border border-cyan-500/20">
                    <span class="text-xs font-bold text-[#19D3C5] uppercase block">NID Verification Document</span>
                    <p class="text-[11px] text-gray-400">Required by Dhaka City Administration for building security.</p>
                    <div class="grid grid-cols-2 gap-2 text-xs text-gray-300">
                        <div>
                            <label class="block mb-1">NID Front</label>
                            <input type="file" name="nid_front" class="text-xs text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-cyan-500/20 file:text-[#19D3C5]">
                        </div>
                        <div>
                            <label class="block mb-1">NID Back</label>
                            <input type="file" name="nid_back" class="text-xs text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-cyan-500/20 file:text-[#19D3C5]">
                        </div>
                    </div>
                </div>

                <!-- Strong Password Fields with Real-time Strength Meter -->
                <div class="space-y-3 pt-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Password</label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'"
                                       name="password"
                                       x-model="password"
                                       required
                                       autocomplete="new-password"
                                       placeholder="••••••••"
                                       class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 pr-10 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                                <button type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute right-3 top-3 text-gray-400 hover:text-[#19D3C5] transition focus:outline-none"
                                        title="Toggle password visibility">
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-gray-300 uppercase mb-1">Confirm Password</label>
                            <div class="relative">
                                <input :type="showConfirm ? 'text' : 'password'"
                                       name="password_confirmation"
                                       x-model="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       placeholder="••••••••"
                                       class="w-full bg-[#061527] border border-cyan-500/30 rounded-xl p-3 pr-10 text-white placeholder-gray-500 focus:outline-none focus:border-[#19D3C5]">
                                <button type="button"
                                        @click="showConfirm = !showConfirm"
                                        class="absolute right-3 top-3 text-gray-400 hover:text-[#19D3C5] transition focus:outline-none"
                                        title="Toggle password visibility">
                                    <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Password Matching Alert -->
                    <div x-show="password_confirmation.length > 0" class="text-xs flex items-center gap-1.5 font-semibold transition">
                        <span x-show="passwordsMatch" class="text-emerald-400 flex items-center gap-1">
                            <span>✓</span> Passwords match
                        </span>
                        <span x-show="!passwordsMatch" class="text-rose-400 flex items-center gap-1">
                            <span>✕</span> Passwords do not match
                        </span>
                    </div>

                    <!-- Password Strength Meter Box -->
                    <div class="p-3 rounded-2xl bg-[#061527]/90 border border-cyan-500/20 space-y-2">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-gray-300">Password Strength:</span>
                            <span :class="{
                                'text-rose-400': strengthScore <= 1,
                                'text-amber-400': strengthScore > 1 && strengthScore < 4,
                                'text-emerald-400': strengthScore === 4
                            }" x-text="strengthLabel || 'Enter password'"></span>
                        </div>

                        <!-- 4-bar progress indicator -->
                        <div class="grid grid-cols-4 gap-1.5 h-1.5">
                            <div class="rounded-full transition-all duration-300"
                                 :class="strengthScore >= 1 ? (strengthScore === 4 ? 'bg-emerald-400' : (strengthScore > 1 ? 'bg-amber-400' : 'bg-rose-500')) : 'bg-gray-800'"></div>
                            <div class="rounded-full transition-all duration-300"
                                 :class="strengthScore >= 2 ? (strengthScore === 4 ? 'bg-emerald-400' : 'bg-amber-400') : 'bg-gray-800'"></div>
                            <div class="rounded-full transition-all duration-300"
                                 :class="strengthScore >= 3 ? (strengthScore === 4 ? 'bg-emerald-400' : 'bg-amber-400') : 'bg-gray-800'"></div>
                            <div class="rounded-full transition-all duration-300"
                                 :class="strengthScore >= 4 ? 'bg-emerald-400' : 'bg-gray-800'"></div>
                        </div>

                        <!-- 4 Criteria Checklist -->
                        <div class="grid grid-cols-2 gap-1.5 pt-1 text-[11px]">
                            <div class="flex items-center gap-1.5" :class="hasMinLen ? 'text-emerald-400 font-semibold' : 'text-gray-400'">
                                <span x-text="hasMinLen ? '✓' : '○'"></span>
                                <span>8+ Characters</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="hasMixedCase ? 'text-emerald-400 font-semibold' : 'text-gray-400'">
                                <span x-text="hasMixedCase ? '✓' : '○'"></span>
                                <span>Upper & Lowercase (A, a)</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="hasNumber ? 'text-emerald-400 font-semibold' : 'text-gray-400'">
                                <span x-text="hasNumber ? '✓' : '○'"></span>
                                <span>At least 1 Number (0-9)</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="hasSymbol ? 'text-emerald-400 font-semibold' : 'text-gray-400'">
                                <span x-text="hasSymbol ? '✓' : '○'"></span>
                                <span>1+ Symbol (!@#$%^&*)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 rounded-xl btn-primary font-black text-sm shadow-xl shadow-amber-500/25 transition">
                    Create Account
                </button>
            </form>

            <div class="pt-2 text-center text-xs text-gray-400">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-[#19D3C5] hover:underline ml-1">Log in here</a>
            </div>
        </div>
    </div>
</x-layouts.app>
