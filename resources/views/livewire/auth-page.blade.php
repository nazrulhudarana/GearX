@push('head')
    @php
        $authSeoTitle = match ($mode) {
            'login' => 'Login to GearX | gearx.com',
            'register' => 'Create Your GearX Account | gearx.com',
            'otp_verify' => 'Email Verification | gearx.com',
            'forgot_password' => 'Recover Your GearX Account | gearx.com',
            'reset_password' => 'Reset Your Password | gearx.com',
            default => 'Account | gearx.com',
        };
        $authSeoDescription = match ($mode) {
            'login' => 'Log in to your GearX account to manage orders and vape deliveries in Bangladesh.',
            'register' => 'Create a GearX account for faster checkout on gearx.com.',
            'otp_verify' => 'Verify your email address to continue with your GearX account.',
            'forgot_password' => 'Request account recovery for your GearX account.',
            'reset_password' => 'Set a new password for your GearX account.',
            default => 'Manage your GearX account.',
        };
    @endphp
    <meta name="robots" content="noindex, follow">
    <meta name="googlebot" content="noindex, follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="GearX">
    <meta property="og:title" content="{{ $authSeoTitle }}">
    <meta property="og:description" content="{{ $authSeoDescription }}">
    <meta property="og:url" content="{{ route('account') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $authSeoTitle }}">
    <meta name="twitter:description" content="{{ $authSeoDescription }}">
@endpush

<div class="bg-[#F8FAFC] min-h-[calc(100vh-64px)] flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-['Hind_Siliguri']" x-data="{ showPass: false, showConfirmPass: false, showNewPass: false }">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="flex justify-center mb-4">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/gearx-logo.webp') }}" alt="GearX Logo" class="h-12 w-auto object-contain">
            </a>
        </div>

        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 tracking-tight">
            @if($mode === 'login') {{ __('Login to Account') }}
            @elseif($mode === 'register') {{ __('Create New Account') }}
            @elseif($mode === 'otp_verify') {{ __('Email Verification') }}
            @elseif($mode === 'forgot_password') {{ __('Password Recovery') }}
            @elseif($mode === 'reset_password') {{ __('Set New Password') }}
            @endif
        </h2>
        <p class="mt-2 text-sm text-gray-500 font-medium">
            @if($mode === 'otp_verify') {{ __('Please enter the 6-digit OTP code sent to your email') }}
            @else {{ __('Stay connected with us to manage your orders smoothly') }} @endif
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="bg-white py-8 px-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl sm:px-10 border border-gray-100">

            @if (session()->has('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-xs text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if($mode === 'login' || $mode === 'register')
                <div class="flex mb-8 bg-gray-50 p-1 rounded-xl border border-gray-100">
                    <button wire:click="switchMode('login')" class="flex-1 py-2.5 text-sm md:text-base font-bold rounded-lg transition-all {{ $mode === 'login' ? 'bg-white text-[#A86B00] shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-700' }}">{{ __('Login') }}</button>
                    <button wire:click="switchMode('register')" class="flex-1 py-2.5 text-sm md:text-base font-bold rounded-lg transition-all {{ $mode === 'register' ? 'bg-white text-[#A86B00] shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-700' }}">{{ __('Sign Up') }}</button>
                </div>
            @endif

            @if($mode === 'otp_verify')
                <form wire:submit.prevent="verifyOtp" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5 text-center">{{ __('Enter 6-digit OTP code') }}</label>
                        <input wire:model="otp_code" type="text" maxlength="6" class="w-full text-center tracking-[1em] text-2xl px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] transition font-black text-gray-900" placeholder="XXXXXX">
                        @error('otp_code') <span class="text-red-500 text-xs font-bold mt-1 block text-center">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#F5A900] hover:bg-[#d49300] text-black py-3.5 rounded-xl font-black text-base shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span wire:loading.remove>{{ __('Verify') }}</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            {{ __('Verifying...') }}
                        </span>
                    </button>
                </form>

            @elseif($mode === 'forgot_password')
                <form wire:submit.prevent="sendForgotPasswordOtp" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('Enter your registered email') }}</label>
                        <input wire:model.defer="email" type="email" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] transition font-medium text-gray-900" placeholder="example@email.com">
                        @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#F5A900] hover:bg-[#d49300] text-black py-3.5 rounded-xl font-black text-base shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span wire:loading.remove>{{ __('Send OTP') }}</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            {{ __('Sending...') }}
                        </span>
                    </button>

                    <div class="text-center pt-3">
                        <button type="button" wire:click="switchMode('login')" class="text-sm font-bold text-gray-500 hover:text-[#A86B00] cursor-pointer">{{ __('Back to Login') }}</button>
                    </div>
                </form>

            @elseif($mode === 'reset_password')
                <form wire:submit.prevent="resetPassword" class="space-y-5">
                    <input type="hidden" wire:model="email">

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('OTP Code') }}</label>
                        <input wire:model.defer="otp_code" type="text" maxlength="6" class="w-full text-center tracking-[0.5em] text-xl px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-bold" placeholder="XXXXXX">
                        @error('otp_code') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('New Password') }}</label>
                        <div class="relative w-full">
                            <input wire:model.defer="new_password" :type="showNewPass ? 'text' : 'password'" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-medium pr-12 text-gray-900" placeholder="••••••••">
                            <button type="button" @click="showNewPass = !showNewPass" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                                <svg x-show="!showNewPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showNewPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.07 10.07 0 014.136-5.403M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('new_password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#F5A900] hover:bg-[#d49300] text-black py-3.5 rounded-xl font-black text-base shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span wire:loading.remove>{{ __('Update Password') }}</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            {{ __('Updating...') }}
                        </span>
                    </button>
                </form>

            @else
                <form wire:submit.prevent="submit" class="space-y-5">

                    @if($mode === 'register')
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('Your Name') }} *</label>
                            <input wire:model.defer="name" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-medium text-gray-900" placeholder="{{ __('Enter your full name') }}">
                            @error('name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('Email or Phone') }} *</label>
                        <input wire:model.defer="email" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-medium text-gray-900" placeholder="example@email.com">
                        @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('Password') }} *</label>
                        <div class="relative w-full">
                            <input wire:model.defer="password" :type="showPass ? 'text' : 'password'" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-medium text-gray-900 pr-12" placeholder="••••••••">
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                                <svg x-show="!showPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.07 10.07 0 014.136-5.403M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    @if($mode === 'register')
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ __('Confirm Password') }} *</label>
                            <div class="relative w-full">
                                <input wire:model.defer="password_confirmation" :type="showConfirmPass ? 'text' : 'password'" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#F5A900]/20 focus:border-[#F5A900] font-medium text-gray-900 pr-12" placeholder="••••••••">
                                <button type="button" @click="showConfirmPass = !showConfirmPass" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                                    <svg x-show="!showConfirmPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirmPass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.07 10.07 0 014.136-5.403M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-start pt-1">
                            <input wire:model.defer="agree_terms" id="agree_terms" type="checkbox" class="h-4 w-4 text-[#F5A900] focus:ring-[#F5A900] border-gray-300 rounded cursor-pointer mt-1">
                            <label for="agree_terms" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">
                                {!! __('I agree to the <a href=":url" target="_blank" class="font-bold text-[#A86B00] hover:underline">Privacy Policy</a> and Terms', ['url' => route('privacy')]) !!} *
                            </label>
                        </div>
                        @error('agree_terms') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    @endif

                    @if($mode === 'login')
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input wire:model.defer="remember_me" type="checkbox" class="h-4 w-4 text-[#F5A900] border-gray-300 rounded cursor-pointer">
                                <span class="text-sm text-gray-600 font-bold">{{ __('Remember Me') }}</span>
                            </label>
                            <button type="button" wire:click="switchMode('forgot_password')" class="text-sm font-bold text-[#A86B00] hover:underline cursor-pointer">{{ __('Forgot Password?') }}</button>
                        </div>
                    @endif

                    <div class="pt-2">
                        <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#F5A900] hover:bg-[#d49300] text-black py-3.5 rounded-xl font-black text-base shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span wire:loading.remove>
                                @if($mode === 'login') {{ __('Login') }} @else {{ __('Register') }} @endif
                            </span>
                            <span wire:loading class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                {{ __('Processing...') }}
                            </span>
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</div>