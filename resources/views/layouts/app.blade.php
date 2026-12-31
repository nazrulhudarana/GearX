<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GearX' }}</title>
    
    <!-- Premium Bangla Font: Hind Siliguri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite (Tailwind CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="antialiased selection:bg-[#FF750F] selection:text-white pb-16 md:pb-0">
    
    <!-- Top Navbar -->
    <header x-data="{ mobileMenuOpen: false }" class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            
            <!-- Left: Explicit Mobile Menu Button & Logo -->
            <div class="flex items-center gap-2 sm:gap-4">
                <!-- Hamburger Button (Visible on Mobile & Tablet) -->
                <button @click="mobileMenuOpen = true" type="button" class="inline-flex md:hidden items-center justify-center p-2 -ml-2 rounded-md text-gray-900 hover:text-[#FF750F] hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-1.5">
                    <span class="text-xl md:text-2xl font-extrabold text-[#FF750F] tracking-tight">Huda</span>
                    <span class="text-xs md:text-sm font-semibold text-gray-500 mt-1 hidden sm:block">Gadget & Gear</span>
                </a>
            </div>

            <!-- Center: Desktop Menu -->
            <nav class="hidden md:flex gap-8 font-medium text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-[#FF750F] transition font-bold {{ request()->routeIs('home') ? 'text-[#FF750F]' : '' }}">হোম</a>
                <a href="{{ route('products.index') }}" class="hover:text-[#FF750F] transition font-bold {{ request()->routeIs('products.index') ? 'text-[#FF750F]' : '' }}">শপ</a>
                <a href="{{ route('products.trending') }}" class="hover:text-[#FF750F] transition font-bold {{ request()->routeIs('products.trending') ? 'text-[#FF750F]' : '' }}">ট্রেন্ডিং</a>
            </nav>

            <!-- Right: Search, Account & Cart -->
            <div class="flex items-center gap-2 md:gap-4">
                
                <!-- Search Button -->
                <a href="{{ route('products.search') }}" class="p-2 rounded-full text-gray-900 hover:text-[#FF750F] hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-6 h-6 md:w-5 md:h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </a>
                
                <!-- Desktop Profile / Account Button (Cart & Search এর পাশেই) -->
                @auth
                    <!-- যদি লগইন করা থাকে তবে ইউজারের নামের প্রফাইল ড্রপডাউন দেখাবে -->
                    <div x-data="{ open: false }" class="relative hidden md:block">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 px-3 py-1.5 rounded-full border border-gray-200 hover:border-[#FF750F] hover:bg-orange-50 transition shadow-sm bg-white">
                            <div class="w-7 h-7 bg-[#FF750F] text-white rounded-full flex items-center justify-center font-bold text-xs uppercase">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-bold text-gray-800">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" x-transition class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50" style="display: none;">
                            <div class="p-4 bg-orange-50/50 border-b border-gray-50">
                                <p class="text-sm font-extrabold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs font-medium text-gray-500 truncate">{{ auth()->user()->email ?? auth()->user()->phone }}</p>
                            </div>
                            <div class="p-2 space-y-1">
                                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-bold text-gray-700 hover:text-[#FF750F] hover:bg-orange-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    আমার ড্যাশবোর্ড
                                </a>
                                <a href="{{ route('logout') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-bold text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    লগআউট করুন
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- যদি লগইন করা না থাকে তবে লগইন / সাইনআপ বাটন দেখাবে -->
                    <a href="{{ route('account') }}" class="hidden md:flex items-center gap-2 bg-[#FF750F] hover:bg-[#e66a0d] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md transition transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        লগইন / সাইনআপ
                    </a>
                @endauth

                <!-- Cart Counter Component -->
                <livewire:cart-counter />
            </div>
        </div>

        <!-- Mobile Menu Sidebar (Drawer) -->
        <div x-show="mobileMenuOpen" class="fixed inset-0 z-[100] flex md:hidden" style="display: none;">
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition-opacity ease-linear duration-300" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 @click="mobileMenuOpen = false" 
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
            
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="relative flex-1 flex flex-col max-w-[280px] w-full bg-white shadow-2xl h-full rounded-r-2xl overflow-hidden">
                
                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <span class="font-extrabold text-[#FF750F] text-xl tracking-tight">GearX</span>
                    <button @click="mobileMenuOpen = false" class="text-gray-400 hover:text-red-500 bg-white shadow-sm rounded-full p-1.5 border border-gray-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="overflow-y-auto px-4 py-6 space-y-3 no-scrollbar flex-grow">
                    
                    @auth
                        <div class="flex items-center gap-3 mb-6 p-3 bg-orange-50 rounded-xl border border-orange-100">
                            <div class="w-10 h-10 bg-[#FF750F] text-white rounded-full flex items-center justify-center font-bold text-lg uppercase">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm">{{ auth()->user()->name }}</h3>
                                <a href="{{ route('user.dashboard') }}" class="text-xs text-[#FF750F] font-bold hover:underline">ড্যাশবোর্ডে যান</a>
                            </div>
                        </div>
                    @endauth

                    <a href="{{ route('home') }}" class="block px-4 py-3.5 rounded-xl text-base font-bold transition {{ request()->routeIs('home') ? 'bg-orange-50 text-[#FF750F] border border-orange-100' : 'text-gray-700 hover:bg-gray-50 border border-transparent' }}">হোম</a>
                    <a href="{{ route('products.index') }}" class="block px-4 py-3.5 rounded-xl text-base font-bold transition {{ request()->routeIs('products.index') ? 'bg-orange-50 text-[#FF750F] border border-orange-100' : 'text-gray-700 hover:bg-gray-50 border border-transparent' }}">সব পণ্য</a>
                    <a href="{{ route('products.trending') }}" class="block px-4 py-3.5 rounded-xl text-base font-bold transition {{ request()->routeIs('products.trending') ? 'bg-orange-50 text-[#FF750F] border border-orange-100' : 'text-gray-700 hover:bg-gray-50 border border-transparent' }}">ট্রেন্ডিং পণ্য</a>
                    <a href="{{ route('products.new_arrivals') }}" class="block px-4 py-3.5 rounded-xl text-base font-bold transition {{ request()->routeIs('products.new_arrivals') ? 'bg-orange-50 text-[#FF750F] border border-orange-100' : 'text-gray-700 hover:bg-gray-50 border border-transparent' }}">নতুন আসা</a>
                    
                    @guest
                        <div class="my-4 border-t border-gray-100"></div>
                        <a href="{{ route('account') }}" class="flex items-center justify-center gap-2 px-4 py-3.5 rounded-xl bg-gray-900 text-white text-base font-bold shadow-md text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            লগইন / সাইনআপ
                        </a>
                    @else
                        <div class="my-4 border-t border-gray-100"></div>
                        <a href="{{ route('logout') }}" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-red-50 text-red-600 text-sm font-bold shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            লগআউট করুন
                        </a>
                    @endguest
                    
                    <div class="my-4 border-t border-gray-100"></div>
                    <a href="{{ route('checkout') }}" class="block px-4 py-4 rounded-xl bg-[#FF750F] text-white text-base font-bold shadow-lg shadow-orange-500/30 text-center">
                        চেকআউট করুন
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="min-h-[calc(100vh-200px)]">
        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-white py-8 mt-12 mb-16 md:mb-0">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400 font-medium">
            &copy; 2026 GearX. All rights reserved.
        </div>
    </footer>

    <!-- Global Floating Pop-up Notification (Toast) -->
    @if (session()->has('success'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 3500)"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-300 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="fixed bottom-20 md:bottom-6 right-4 md:right-6 z-[9999] flex items-center gap-4 bg-gray-900 text-white px-5 py-4 rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.3)] border border-gray-700"
             style="display: none;">
             
            <!-- Success Check Icon -->
            <div class="w-10 h-10 bg-[#FF750F] rounded-full flex items-center justify-center shrink-0 shadow-inner">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <div class="flex-grow pr-4">
                <h4 class="text-sm font-extrabold text-white">সফল হয়েছে!</h4>
                <p class="text-xs font-medium text-gray-300 mt-0.5">{{ session('success') }}</p>
            </div>

            <button @click="show = false" class="text-gray-400 hover:text-white transition p-1 absolute top-2 right-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    @endif

    @livewireScripts
</body>
</html>