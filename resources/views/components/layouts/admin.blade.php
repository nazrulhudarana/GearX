<!DOCTYPE html>
<html lang="en" x-data="{ lang: localStorage.getItem('admin_lang') || 'en', sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GearX | Admin Panel' }}</title>

    <!-- Favicon & PWA Home Screen Icons -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/about.PNG') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('images/about.PNG') }}">
    <link rel="manifest" href="{{ asset('admin-manifest.json') }}">
    <meta name="theme-color" content="#F5A900">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="GearX Admin">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-gold: #F5A900;
            --brand-gold-dark: #A86B00;
            --surface-bg: #F6F8FC;
        }
        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            background-color: var(--surface-bg);
        }
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #CBD5E1; border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #94A3B8; }
        button, a { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 2px solid #F5A900; outline-offset: 3px; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>

    @livewireStyles
</head>
<body class="antialiased text-slate-800 selection:bg-amber-200/70 selection:text-slate-950">
    <div class="flex h-screen overflow-hidden">

        <!-- Desktop Sidebar -->
        <aside class="hidden md:flex w-[292px] bg-white/95 backdrop-blur-xl border-r border-slate-200/80 flex-col shadow-[10px_0_34px_rgba(15,23,42,0.035)] shrink-0 z-50">
            <!-- Brand Logo -->
            <div class="h-24 flex items-center px-6 border-b border-slate-100 bg-gradient-to-r from-white via-amber-50/25 to-amber-50/60">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 shrink-0 transition-transform duration-200 hover:scale-[1.02]">
                    <img src="{{ asset('images/gearx-logo.webp') }}" alt="GearX Logo" class="h-12 w-auto max-w-[175px] object-contain">
                    <span class="bg-gradient-to-r from-amber-200/80 to-amber-100 text-amber-950 text-[9px] font-black px-2.5 py-1 rounded-full uppercase tracking-[0.16em] ring-1 ring-amber-300/70 shadow-2xs">Admin</span>
                </a>
            </div>

            <!-- Desktop Navigation Menu -->
            <nav class="flex-grow p-4 overflow-y-auto custom-scrollbar space-y-1.5" x-data="{ activeMenu: 'dashboard' }">
                @include('components.admin.sidebar-menu')

                <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.brands.*') ? 'bg-amber-100/90 text-amber-950 ring-1 ring-amber-300/70 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    <span x-text="lang === 'bn' ? 'ব্র্যান্ডস' : 'Brands'">Brands</span>
                </a>
            </nav>

            <!-- Store Front Link & POS Button Container -->
            <div class="p-4 border-t border-slate-100 bg-gradient-to-b from-white to-slate-50/90 space-y-2.5">
                <a href="{{ route('admin.pos') }}" class="flex items-center justify-center gap-2 w-full py-3.5 bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-2xl text-xs font-extrabold shadow-[0_10px_22px_rgba(249,115,22,0.2)] hover:from-orange-600 hover:to-amber-600 transition-all duration-200 active:scale-[0.98] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    <span x-text="lang === 'bn' ? 'POS টার্মিনাল' : 'POS Terminal'">POS Terminal</span>
                </a>

                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-3.5 bg-slate-950 text-amber-400 rounded-2xl text-xs font-extrabold shadow-[0_10px_22px_rgba(15,23,42,0.14)] hover:bg-slate-800 transition-all duration-200 active:scale-[0.98] cursor-pointer ring-1 ring-amber-400/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span x-text="lang === 'bn' ? 'মেইন সাইটে যান' : 'Visit Storefront'">Visit Storefront</span>
                </a>
            </div>
        </aside>

        <!-- Mobile Drawer Menu -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-[100] flex md:hidden" x-cloak>
            <div @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-slate-950/45 backdrop-blur-sm"></div>
            <div x-transition.transform.translate-x.left class="relative flex-1 flex flex-col max-w-[320px] w-full bg-white shadow-[24px_0_64px_rgba(15,23,42,0.2)] h-full overflow-hidden rounded-r-3xl">

                <div class="h-24 border-b border-slate-100 bg-gradient-to-r from-white to-amber-50/50 flex justify-between items-center px-6 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 shrink-0">
                        <img src="{{ asset('images/gearx-logo.webp') }}" alt="GearX Logo" class="h-11 w-auto max-w-[170px] object-contain">
                        <span class="bg-[#F5A900] text-slate-950 text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-widest shadow-2xs">Admin</span>
                    </a>

                    <button @click="sidebarOpen = false" class="p-2.5 bg-slate-100 text-slate-600 rounded-xl hover:bg-red-50 hover:text-red-600 transition cursor-pointer" aria-label="Close Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <nav class="flex-grow p-4 overflow-y-auto custom-scrollbar space-y-1.5" x-data="{ activeMenu: 'dashboard' }">
                    @include('components.admin.sidebar-menu')

                    <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.brands.*') ? 'bg-amber-100/90 text-amber-950 ring-1 ring-amber-300/70 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span x-text="lang === 'bn' ? 'ব্র্যান্ডস' : 'Brands'">Brands</span>
                    </a>
                </nav>

                <!-- Mobile POS & Storefront Links -->
                <div class="p-4 border-t border-slate-100 bg-gradient-to-b from-white to-slate-50/90 space-y-2.5 shrink-0">
                    <a href="{{ route('admin.pos') }}" class="flex items-center justify-center gap-2 w-full py-3.5 bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-2xl text-xs font-extrabold shadow-[0_10px_22px_rgba(249,115,22,0.2)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span x-text="lang === 'bn' ? 'POS টার্মিনাল' : 'POS Terminal'">POS Terminal</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-3.5 bg-slate-950 text-amber-400 rounded-2xl text-xs font-extrabold shadow-[0_10px_22px_rgba(15,23,42,0.14)] ring-1 ring-amber-400/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        <span x-text="lang === 'bn' ? 'মেইন সাইটে যান' : 'Visit Storefront'">Visit Storefront</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-grow flex flex-col h-screen overflow-hidden bg-[#F6F8FC]">
            <header class="bg-white/90 backdrop-blur-xl shadow-[0_8px_30px_rgba(15,23,42,0.04)] h-20 flex items-center justify-between px-4 sm:px-8 border-b border-slate-200/75 shrink-0 z-40 relative">

                <!-- Left: Sidebar Toggle Button (Mobile) -->
                <div class="flex items-center gap-4 z-10">
                    <button @click="sidebarOpen = true" class="md:hidden p-2.5 rounded-xl text-slate-700 bg-slate-50 hover:bg-[#F5A900] hover:text-slate-950 transition-all duration-200 shadow-xs border border-slate-200/80 cursor-pointer" aria-label="Open Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <!-- Desktop Title -->
                    <div class="hidden md:flex items-center gap-3">
                        <span class="h-6 w-1 rounded-full bg-gradient-to-b from-[#F5A900] to-amber-600"></span>
                        <h2 class="text-lg md:text-xl font-extrabold text-slate-900 tracking-[-0.03em]" x-text="lang === 'bn' ? 'ম্যানেজমেন্ট ড্যাশবোর্ড' : 'Management Dashboard'">Dashboard</h2>
                    </div>
                </div>

                <!-- Mobile Logo (Absolute Center) -->
                <div class="md:hidden absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 shrink-0">
                        <img src="{{ asset('images/gearx-logo.webp') }}" alt="GearX Logo" class="h-10 w-auto max-w-[165px] object-contain">
                    </a>
                </div>

                <!-- Right: Notification & Profile -->
                <div class="flex items-center gap-3 md:gap-4 z-10">

                    <!-- Enable Phone Alert Button (Shows only if notification permission not granted yet) -->
                    <button id="enable-push-btn" onclick="requestAdminNotificationPermission()" style="display:none;" class="px-3 py-1.5 rounded-xl bg-amber-100/90 text-amber-950 hover:bg-[#F5A900] hover:text-slate-950 text-[11px] font-extrabold transition flex items-center gap-1.5 shadow-xs ring-1 ring-amber-300/60 cursor-pointer" title="Enable Order Alerts on Phone">
                        <span>🔔</span>
                        <span class="hidden sm:inline" x-text="lang === 'bn' ? 'অর্ডার অ্যালার্ট চালু করুন' : 'Enable Alerts'">Enable Alerts</span>
                    </button>

                    <!-- Notification Bell -->
                    <livewire:admin.components.notification-bell />

                    <!-- Language Toggle (Hidden on Mobile) -->
                    <div class="hidden md:flex bg-slate-100/95 p-1 rounded-xl items-center gap-1 text-xs font-bold ring-1 ring-slate-200/80 shadow-inner">
                        <button @click="lang = 'en'; localStorage.setItem('admin_lang', 'en')" :class="lang === 'en' ? 'bg-white text-slate-950 shadow-xs rounded-lg font-black' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 transition-all cursor-pointer">EN</button>
                        <button @click="lang = 'bn'; localStorage.setItem('admin_lang', 'bn')" :class="lang === 'bn' ? 'bg-[#F5A900] text-slate-950 shadow-xs rounded-lg font-black' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 transition-all cursor-pointer">BN</button>
                    </div>

                    <!-- Profile & Logout Dropdown -->
                    <div x-data="{ profileOpen: false }" class="relative pl-3 md:pl-4 border-l border-slate-200/80">
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-3 cursor-pointer group focus:outline-none">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-black text-slate-900 leading-tight group-hover:text-[#A86B00] transition">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-[10px] font-black text-[#A86B00] uppercase tracking-wider" x-text="lang === 'bn' ? 'সুপার অ্যাডমিন' : 'Super Admin'">Super Admin</p>
                            </div>
                            <div class="w-11 h-11 rounded-full overflow-hidden bg-gradient-to-br from-amber-100 via-amber-50 to-orange-100 text-amber-950 font-extrabold flex items-center justify-center text-sm shadow-xs ring-2 ring-amber-200/80 group-hover:ring-[#F5A900] transition-all">
                                @if(auth()->user()->avatar)
                                    <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    {{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}
                                @endif
                            </div>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="profileOpen" x-transition class="absolute right-0 mt-3 w-60 bg-white rounded-2xl shadow-[0_20px_54px_rgba(15,23,42,0.16)] border border-slate-200/80 overflow-hidden z-50" style="display: none;">
                            <div class="p-3.5 bg-gradient-to-r from-amber-50/80 to-white border-b border-slate-100">
                                <p class="text-xs font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] font-medium text-slate-500 truncate">{{ auth()->user()->phone ?? auth()->user()->email }}</p>
                            </div>
                            <div class="p-1.5 space-y-1">
                                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:text-[#A86B00] hover:bg-amber-50/80 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span x-text="lang === 'bn' ? 'মাই প্রোফাইল' : 'My Profile'">My Profile</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 transition text-left cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        <span x-text="lang === 'bn' ? 'লগআউট করুন' : 'Logout'">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            <!-- Page Content (Slot) -->
            <main class="flex-grow p-4 md:p-8 lg:p-9 overflow-y-auto custom-scrollbar">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts

    <!-- SweetAlert Listener + Admin PWA & Live Order Push Notification Script -->
    <script>
        window.addEventListener('swal:alert', event => {
            const detail = event.detail[0] || event.detail;

            Swal.fire({
                icon: detail.icon,
                title: detail.title,
                text: detail.text,
                confirmButtonColor: '#F5A900'
            });
        });

        // 1. Register Admin Service Worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/admin-sw.js').catch(() => {});
        }

        // 2. Check & Request Notification Permission
        function updatePushBtnVisibility() {
            const btn = document.getElementById('enable-push-btn');
            if (!btn || !('Notification' in window)) return;
            btn.style.display = (Notification.permission === 'default') ? 'inline-flex' : 'none';
        }

        function requestAdminNotificationPermission() {
            if (!('Notification' in window)) {
                Swal.fire('Info', 'প্রথমে পেজটি ফোনের Add to Home Screen করুন, তারপর অ্যাডমিন অ্যাপ ওপেন করে এটি চাপুন।', 'info');
                return;
            }
            Notification.requestPermission().then(permission => {
                updatePushBtnVisibility();
                if (permission === 'granted') {
                    playOrderChime();
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Alerts Enabled!',
                        text: 'এখন নতুন অর্ডার আসলেই আপনার ফোনে নোটিফিকেশন ও সাউন্ড বাজবে।',
                        confirmButtonColor: '#F5A900'
                    });
                }
            });
        }

        // 3. Play Notification Chime (Web Audio API - No external MP3 needed)
        function playOrderChime() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const notes = [587.33, 880]; // D5 -> A5 chime
                notes.forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + idx * 0.16);
                    gain.gain.setValueAtTime(0.25, ctx.currentTime + idx * 0.16);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + idx * 0.16 + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + idx * 0.16);
                    osc.stop(ctx.currentTime + idx * 0.16 + 0.35);
                });
            } catch (e) {}
        }

        // 4. Poll for New Orders Every 15 Seconds
        async function checkLatestAdminOrder() {
            try {
                const res = await fetch('/admin/api/latest-order-check', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!data.has_order) return;

                const lastSeenId = parseInt(localStorage.getItem('gearx_last_order_id') || '0', 10);

                // First time load: store current latest ID silently
                if (lastSeenId === 0) {
                    localStorage.setItem('gearx_last_order_id', data.id);
                    return;
                }

                // New Order Detected!
                if (data.id > lastSeenId) {
                    localStorage.setItem('gearx_last_order_id', data.id);
                    playOrderChime();

                    const title = `🛍️ New Order ${data.order_number}!`;
                    const body = `${data.customer_name} placed an order of ৳${data.total}`;

                    // Trigger Native Phone Notification via Service Worker
                    if ('Notification' in window && Notification.permission === 'granted') {
                        if ('serviceWorker' in navigator) {
                            const reg = await navigator.serviceWorker.getRegistration('/admin-sw.js');
                            if (reg) {
                                reg.showNotification(title, {
                                    body: body,
                                    icon: '/images/about.PNG',
                                    badge: '/images/favicon.ico',
                                    vibrate: [200, 100, 200],
                                    data: { url: data.url }
                                });
                            } else {
                                new Notification(title, { body: body, icon: '/images/about.PNG' });
                            }
                        }
                    }

                    // Also show SweetAlert Toast inside dashboard
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: title,
                        text: body,
                        showConfirmButton: true,
                        confirmButtonText: 'View Order',
                        confirmButtonColor: '#F5A900',
                        timer: 10000
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = data.url;
                        }
                    });
                }
            } catch (err) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            updatePushBtnVisibility();
            checkLatestAdminOrder();
            setInterval(checkLatestAdminOrder, 15000);
        });
    </script>
</body>
</html>