<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $pixels = \Illuminate\Support\Facades\Cache::rememberForever('frontend_pixels', function() {
            return \App\Models\Pixel::all()->keyBy('platform');
        });

        $gtmPixel = $pixels->get('gtm');
        $fbPixel = $pixels->get('facebook');
        $tiktokPixel = $pixels->get('tiktok');
        $ga4Pixel = $pixels->get('ga4');

        $footerSettings = \App\Models\Setting::getSettings();
        $globalCategories = \Illuminate\Support\Facades\Cache::remember('tt_nav_categories_v1', 300, fn () => \App\Models\Category::with('children.children')->get()->filter(fn($c) => empty($c->parent_id))->values());
        $footerBrands = \Illuminate\Support\Facades\Cache::remember('footer_brands_v1', 3600, function () {
            if (!class_exists(\App\Models\Brand::class)) {
                return collect();
            }
            return \App\Models\Brand::where('is_active', true)
                ->whereNotNull('logo')
                ->where('logo', '!=', '')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->take(24)
                ->get(['id', 'name', 'slug', 'logo']);
        });
        $pageViewEventId = 'pv_' . uniqid() . time();

        $optimizePixelCode = function($code, $platform, $eventId) {
            if (empty($code)) return '';
            $code = preg_replace('/<script\b(?![^>]*data-navigate-track)([^>]*)>/i', '<script data-navigate-track="false"$1>', $code);
            if ($platform === 'facebook') {
                $code = preg_replace("/fbq\(\s*['\"]track['\"]\s*,\s*['\"]PageView['\"]\s*\);/i", "fbq('track', 'PageView', {}, { eventID: '{$eventId}' });", $code);
            } elseif ($platform === 'tiktok') {
                $code = preg_replace("/ttq\.page\(\);/i", "ttq.page({ event_id: '{$eventId}' });", $code);
            }
            return $code;
        };

        // ---------- SEO values (GearX - Sports Shop BD) ----------
        $seoLocale   = app()->getLocale();
        $isBn        = $seoLocale === 'bn';
        $brandName   = 'GearX';
        $brandDomain = 'gearx.com';

        $catLabel = function ($c) use ($seoLocale) {
            $n = $c->name;
            return is_array($n) ? ($n[$seoLocale] ?? $n['en'] ?? reset($n)) : $n;
        };

        $seoPhone   = $footerSettings->phone ?? '+8801316055586';
        $seoAddress = $footerSettings->address ?? 'House 13, Road 2, Block A, Banasree, Rampura, Dhaka, Bangladesh';
        $seoEmail   = $footerSettings->email ?? null;
        $seoCity    = $footerSettings->city ?? 'Dhaka';

        $phoneRaw = preg_replace('/[^\d+]/', '', (string) $seoPhone);
        if (preg_match('/^01\d{9}$/', $phoneRaw))       { $phoneRaw = '+88' . $phoneRaw; }
        elseif (preg_match('/^8801\d{9}$/', $phoneRaw)) { $phoneRaw = '+' . $phoneRaw; }

        $topCats = $globalCategories->take(8)->map($catLabel)->filter()->values();

        // ---- Title: Clean & concise so mobile SERP doesn't truncate awkwardly ----
        $defaultTitle = $isBn
            ? 'GearX | সেরা ভ্যাপ শপ BD – পড ও ই-লিকুইড'
            : 'GearX | Best Sports Shop in BD';
        $pageTitleIn = $title ?? null;
        $seoTitle = filled($pageTitleIn)
            ? (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($pageTitleIn), 'GearX')
                ? $pageTitleIn
                : $pageTitleIn . ' | GearX BD')
            : $defaultTitle;

        // ---- Description: High-intent BD vape terms + clean snippet ----
        $defaultDesc = $isBn
            ? 'GearX-এ পাচ্ছেন ১০০% অরিজিনাল ডিসপোজেবল ভ্যাপ, পড সিস্টেম, সল্ট নিক ই-লিকুইড ও কয়েল। ঢাকা ও সারাদেশে দ্রুত ডেলিভারি।'
            : 'Shop 100% authentic disposable vapes, pod systems, salt nic e-liquids & coils at GearX BD. Fast delivery in Dhaka & nationwide.';
        $seoDesc = \Illuminate\Support\Str::limit(trim($metaDescription ?? $defaultDesc), 160, '…');

        // ---- Dhaka locations & vape/commerce query coverage ----
        $dhakaAreas = [
            'Banasree', 'Rampura', 'Khilgaon', 'Malibagh', 'Mouchak', 'Moghbazar', 'Shantinagar',
            'Gulshan', 'Gulshan 1', 'Gulshan 2', 'Banani', 'Banani DOHS', 'Mohakhali', 'Baridhara',
            'Bashundhara R/A', 'Kuril', 'Nikunja', 'Khilkhet', 'Uttara', 'Uttara Sector 1-14', 'Dakshinkhan', 'Uttarkhan',
            'Mirpur', 'Mirpur 1', 'Mirpur 2', 'Mirpur 6', 'Mirpur 10', 'Mirpur 11', 'Mirpur 12', 'Pallabi', 'Kazipara', 'Shewrapara',
            'Dhanmondi', 'Mohammadpur', 'Lalmatia', 'Shyamoli', 'Adabor', 'Farmgate', 'Tejgaon', 'Panthapath', 'Kalabagan', 'New Market', 'Elephant Road', 'Science Lab',
            'Motijheel', 'Paltan', 'Fakirapool', 'Kakrail', 'Segunbagicha', 'Shahbagh', 'Ramna', 'Siddheshwari',
            'Jatrabari', 'Demra', 'Sayedabad', 'Wari', 'Old Dhaka', 'Sadarghat', 'Sutrapur', 'Lalbagh', 'Chawkbazar', 'Azimpur',
            'Badda', 'Middle Badda', 'North Badda', 'Merul Badda', 'Hatirjheel', 'Aftabnagar', 'Savar', 'Keraniganj', 'Narayanganj',
        ];

        // Short, relevant list only (long stuffed keyword lists slow the page and look like spam)
        $seoKeywords = $metaKeywords ?? collect(['Sports Shop in bd', 'Sports Shop dhaka', 'vape price in bangladesh', 'disposable vape bd', 'pod system bd', 'salt nic bd', 'vape coil bangladesh', 'GearX'])
            ->merge($topCats)->unique()->implode(', ');

        // ---- Canonical / robots / image ----
        $seoCanonical = $canonical ?? url()->current();
        $seoNoindex = ($noindex ?? false) || request()->routeIs('products.search', 'checkout', 'cart.index', 'account', 'user.*', 'lang.switch', 'logout');
        $seoRobots = $seoNoindex
            ? 'noindex, follow'
            : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
        $seoImage = $metaImage ?? asset('images/gearx-logo.webp');
        $seoOgType = $ogType ?? 'website';

        // ---- Structured Data (JSON-LD graph: Store + WebSite + Categories + Breadcrumbs) ----
        $orgId  = url('/') . '#organization';
        $siteId = url('/') . '#website';

        $sameAs = collect([
            $footerSettings->facebook_url ?? null, $footerSettings->instagram_url ?? null,
            $footerSettings->tiktok_url ?? null, $footerSettings->youtube_url ?? null,
        ])->filter(fn($u) => filled($u) && $u !== '#')->values()->all();

        $offerCatalog = $globalCategories->take(12)->map(function ($c) use ($catLabel) {
            $node = ['@type' => 'OfferCatalog', 'name' => $catLabel($c), 'url' => route('category.show', $c->slug)];
            $kids = ($c->children ?? collect())->take(10)->map(fn($s) => [
                '@type' => 'OfferCatalog', 'name' => $catLabel($s), 'url' => route('category.show', $s->slug),
            ])->values()->all();
            if ($kids) { $node['itemListElement'] = $kids; }
            return $node;
        })->values()->all();

        $navItems = $globalCategories->take(12)->values()->map(fn($c, $i) => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $catLabel($c), 'url' => route('category.show', $c->slug),
        ])->all();

        $address = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $seoAddress,
            'addressLocality' => $seoCity,
            'addressRegion' => 'Dhaka',
            'addressCountry' => 'BD',
        ]);

        $areaServedList = collect($dhakaAreas)->map(fn($a) => [
            '@type' => 'Place',
            'name' => "{$a}, Dhaka, Bangladesh",
        ])->prepend(['@type' => 'Country', 'name' => 'Bangladesh'])->values()->all();

        $organization = array_filter([
            '@type' => ['Store', 'Organization'],
            '@id' => $orgId,
            'name' => $brandName,
            'alternateName' => [$brandDomain, 'গিয়ারএক্স', 'GearX Sports Shop BD'],
            'url' => url('/'),
            'logo' => ['@type' => 'ImageObject', 'url' => asset('images/gearx-logo.webp')],
            'image' => $seoImage,
            'description' => 'GearX (gearx.com) is an authentic Sports Shop in Dhaka, Bangladesh offering original pod systems, disposable vapes, salt nic e-liquids, coils and accessories with nationwide delivery.',
            'slogan' => 'Authentic All-in-One Sports E-Commerce Platform',
            'telephone' => $phoneRaw ?: null,
            'email' => $seoEmail ?: null,
            'address' => count($address) > 1 ? $address : null,
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 23.7654146,
                'longitude' => 90.4257436,
            ],
            'priceRange' => '৳৳',
            'currenciesAccepted' => 'BDT',
            'areaServed' => $areaServedList,
            'contactPoint' => $phoneRaw ? [[
                '@type' => 'ContactPoint', 'contactType' => 'customer service', 'telephone' => $phoneRaw,
                'areaServed' => 'BD', 'availableLanguage' => ['Bengali', 'English'],
            ]] : null,
            'sameAs' => $sameAs ?: null,
            'hasOfferCatalog' => $offerCatalog ? ['@type' => 'OfferCatalog', 'name' => 'Vape & Pod Categories', 'itemListElement' => $offerCatalog] : null,
        ], fn($v) => !is_null($v));

        $schemaGraph = [
            '@context' => 'https://schema.org',
            '@graph' => array_values(array_filter([
                $organization,
                [
                    '@type' => 'WebSite',
                    '@id' => $siteId,
                    'url' => url('/'),
                    'name' => $brandName,
                    'alternateName' => [$brandDomain],
                    'inLanguage' => $isBn ? 'bn-BD' : 'en-BD',
                    'publisher' => ['@id' => $orgId],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('products.search') . '?q={search_term_string}'],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                $navItems ? ['@type' => 'ItemList', '@id' => url('/') . '#categories', 'name' => 'Shop Vape Categories', 'itemListElement' => $navItems] : null,
                !empty($breadcrumbs) ? [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => collect($breadcrumbs)->values()->map(fn($b, $i) => [
                        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $b[0], 'item' => $b[1] ?? null,
                    ])->all(),
                ] : null,
            ])),
        ];
        $schemaJson = json_encode($schemaGraph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="{{ $brandName }}">
    <meta name="application-name" content="{{ $brandName }}">
    <meta name="apple-mobile-web-app-title" content="{{ $brandName }}">
    <meta name="theme-color" content="#3B0964">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="googlebot" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=3" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v=3">

    <!-- Local / geo signals -->
    <meta name="geo.region" content="BD-C">
    <meta name="geo.placename" content="{{ $seoCity ?: 'Dhaka, Bangladesh' }}">
    <meta name="ICBM" content="23.7654146, 90.4257436">
    @if($seoPhone)<meta name="contact" content="{{ $seoPhone }}">@endif

    <!-- Open Graph -->
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="{{ $seoTitle }}">
    <meta property="og:locale" content="{{ $isBn ? 'bn_BD' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ $isBn ? 'en_US' : 'bn_BD' }}">
    @if($seoPhone)<meta property="business:contact_data:phone_number" content="{{ $seoPhone }}">@endif
    @if($seoAddress)<meta property="business:contact_data:street_address" content="{{ $seoAddress }}">@endif
    <meta property="business:contact_data:country_name" content="Bangladesh">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <script type="application/ld+json">{!! $schemaJson !!}</script>
    @stack('structured-data')
    @stack('head')

    <!-- Tracking pixels -->
    @if($ga4Pixel && !empty($ga4Pixel->base_code)) {!! $optimizePixelCode($ga4Pixel->base_code, 'ga4', $pageViewEventId) !!} @endif
    @if($gtmPixel && !empty($gtmPixel->base_code)) {!! $optimizePixelCode($gtmPixel->base_code, 'gtm', $pageViewEventId) !!} @endif
    @if($fbPixel && !empty($fbPixel->base_code)) {!! $optimizePixelCode($fbPixel->base_code, 'facebook', $pageViewEventId) !!} @endif
    @if($tiktokPixel && !empty($tiktokPixel->base_code)) {!! $optimizePixelCode($tiktokPixel->base_code, 'tiktok', $pageViewEventId) !!} @endif

    <!-- Age check: runs before paint so verified visitors never see a flash -->
    <script data-navigate-track="false">
        try {
            var ttAt = parseInt(localStorage.getItem('tt_age_verified_18') || '0', 10);
            if (ttAt && Date.now() - ttAt <= 2592000000) document.documentElement.classList.add('tt-age-ok');
        } catch (e) {}
    </script>

    <!-- Font & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        html, body { background-color: #faf8fc; } body { font-family: 'Hind Siliguri', sans-serif; color: #111827; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
        .logo-font { font-family: 'Arial Black', Impact, sans-serif; }
        .tv-dli{position:relative}
        .tv-fly{display:none;position:absolute;left:100%;top:0;min-width:230px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.15);padding:4px 0;z-index:60}
        .tv-dli:hover>.tv-fly{display:block}
        .tv-fly-item{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 16px;font-size:13px;font-weight:700;color:#111}
        .tv-fly-item:hover{background:#fffbeb;color:#b37a00}
        .tv-dli2{position:relative}
        .tv-fly2{top:-4px}
        .tv-dli2:hover>.tv-fly2{display:block}
        .tv-logo-drawer{height:64px;width:auto}
        .tt-drawer-head{position:relative;flex-shrink:0;display:flex;justify-content:center;padding:14px 16px;background:linear-gradient(180deg,#F6EEFC,#fff);border-bottom:3px solid #F5A900}
        .tt-drawer h3{font-size:13px;letter-spacing:0;text-transform:none;color:#3B0964}
        .tt-drawer .space-y-3>a,.tt-drawer .space-y-1>button{min-height:46px;padding:6px 8px;border-radius:12px}
        .tt-drawer .space-y-3>a:hover,.tt-drawer .space-y-3>a[class*="text-[#F5A900]"]{background:rgba(59,9,100,.06)}
        .tt-drawer .space-y-3>a[class*="text-[#F5A900]"]{color:#3B0964}
        .tt-drawer .space-y-3>a>div,.tt-drawer button .w-8{background:#3B0964;border-color:#3B0964;color:#FFD15B}
        .tt-navlogo{height:44px;width:auto;max-width:none}
        @media (min-width:1024px){.tt-navlogo{height:96px}.tv-head-row{height:96px}}
        .tv-drawer-top{min-height:76px}
        .tv-mobile-category-image{width:40px;height:40px}
        @media (min-width:1024px){.tv-head-row{height:80px}}

        /* 18+ Age Gate */
        .tt-age{position:fixed;inset:0;z-index:2147483640;overflow-y:auto;background:rgba(14,3,26,.45)}
        html.tt-age-ok .tt-age{display:none}
        html:not(.tt-age-ok):has(.tt-age){overflow:hidden}
        .tt-age-wrap{box-sizing:border-box;min-height:100%;display:flex;align-items:center;justify-content:center;padding:16px}
        .tt-age-card{width:100%;max-width:300px;box-sizing:border-box;padding:18px;text-align:center;background:#fff;color:#24083f;border-radius:16px;box-shadow:0 16px 40px rgba(0,0,0,.25)}
        .tt-age-icon{width:36px;height:36px;margin:0 auto 8px;color:#3B0964}
        .tt-age-card h2{font-size:17px;font-weight:700;line-height:1.3}
        .tt-age-text{font-size:12.5px;line-height:1.45;color:#6b7280;margin:4px 0 12px}
        .tt-age-actions{display:flex;gap:8px}
        .tt-age-btn{flex:1;min-height:40px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer}
        .tt-age-yes{background:#3B0964;color:#fff}
        .tt-age-no{border:1px solid #e5e7eb;color:#4b5563}
        .tt-age-btn:focus-visible{outline:2px solid #F5A900;outline-offset:2px}
        .tt-age-warn{margin-top:10px;font-size:10.5px;color:#6b7280}

        /* Drawer brand grid */
        .tt-mbrands{margin-top:24px}
        .tt-mbrands h3{margin-bottom:10px;font-weight:800}
        .tt-mbrands-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
        .tt-mbrands-grid a{display:flex;align-items:center;justify-content:center;height:46px;padding:6px 8px;border:1px solid #eee6f6;border-radius:12px;background:#fff;font-size:11px;font-weight:700;color:#24083f;text-align:center;overflow:hidden}
        .tt-mbrands-grid a:active{border-color:#F5A900;background:#fffbeb}
        .tt-mbrands-grid img{max-width:100%;max-height:100%;object-fit:contain}
        .tt-mbrands button{width:100%;margin-top:8px;padding:8px;font-size:12px;font-weight:700;color:#3B0964}

        /* Mobile search bar */
        .tt-msearch{margin-top:10px;display:flex;align-items:center;gap:8px;padding:3px 3px 3px 12px;border:2px solid #F5A900;border-radius:999px;background:#fff;color:#3B0964}
        .tt-msearch svg{flex-shrink:0}
        .tt-msearch input{flex:1;min-width:0;height:36px;border:0;outline:0;background:transparent;font-size:16px;color:#24083f}
        .tt-msearch button{height:36px;padding:0 16px;border-radius:999px;background:#3B0964;color:#fff;font-size:13px;font-weight:700}
        @media (max-width:1023px){.tt-sg{max-height:48vh}}

        /* Header search suggestions */
        .tt-sg{position:absolute;z-index:80;background:#fff;border:1px solid #eee6f6;border-radius:14px;box-shadow:0 16px 36px rgba(36,8,63,.18);max-height:min(65vh,460px);overflow-y:auto;text-align:left}
        .tt-sg a{display:flex;align-items:center;gap:10px;padding:8px 12px;font-size:13px;font-weight:600;color:#24182f;line-height:1.35}
        .tt-sg a:hover,.tt-sg a.on{background:#f6f0fc}
        .tt-sg img{width:40px;height:40px;border-radius:8px;object-fit:cover;flex-shrink:0;background:#f6f0fc}
        .tt-sg svg{width:16px;height:16px;flex-shrink:0;color:#3B0964}
        .tt-sg em{display:block;font-style:normal;font-size:12px;color:#56128c}
        .tt-sg small{display:block;font-size:12px;font-weight:700;color:#A86B00}
        .tt-sg small i{font-style:normal;color:#9ca3af;margin-left:6px}

        /* Footer */
        .tt-foot{background:#17051F;border-top:3px solid #F5A900;color:#C9BBD4;padding:40px 0 96px;font-size:14px}
        .tt-foot-in{max-width:1200px;margin:0 auto;padding:0 20px}
        .tt-foot-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px 16px;align-items:start}
        .tt-foot-brand,.tt-foot-social{grid-column:1/-1;text-align:center}
        .tt-foot-links-right{text-align:right}
        .tt-foot-links-right ul{list-style:none;margin:0;padding:0}
        .tt-foot-logo{height:108px;width:auto;margin:0 auto 14px}
        .tt-foot-brand p{max-width:360px;margin:0 auto;line-height:1.65}
        .tt-foot-contact{margin-top:14px;color:#fff}
        .tt-foot-contact b{color:#FFD15B;font-weight:600}
        .tt-foot h3{color:#fff;font-size:15px;font-weight:700;margin-bottom:10px}
        .tt-foot li a{display:inline-block;padding:5px 0}
        .tt-foot li a:hover,.tt-foot-contact a:hover{color:#F5A900}
        .tt-social{display:flex;justify-content:center;gap:12px}
        .tt-social a{width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:50%;color:#fff;transition:transform .15s}
        .tt-social a:hover{transform:translateY(-2px)}
        .tt-fb{background:#1877F2}.tt-ig{background:linear-gradient(45deg,#F58529,#DD2A7B 55%,#8134AF)}.tt-tk{background:#000;box-shadow:-2px 0 0 #25F4EE,2px 0 0 #FE2C55}.tt-yt{background:#FF0000}

        /* Footer Brands Strip: single line on mobile, clean wrap on desktop */
        .tt-foot-brands{margin-top:26px;padding:14px 16px;border-radius:16px;border:1px solid rgba(245,169,0,.22);background:rgba(255,255,255,.03)}
        .tt-foot-brands-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px}
        .tt-foot-brands-title{margin:0;font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#FFD15B}
        .tt-foot-brands-strip{display:flex;flex-wrap:nowrap;gap:10px;overflow-x:auto;padding-bottom:4px;scrollbar-width:thin;scrollbar-color:#F5A900 transparent;-webkit-overflow-scrolling:touch}
        .tt-foot-brands-strip::-webkit-scrollbar{height:4px}
        .tt-foot-brands-strip::-webkit-scrollbar-thumb{background:#F5A900;border-radius:999px}
        .tt-foot-brand-chip{flex:0 0 auto;white-space:nowrap;display:inline-flex;align-items:center;justify-content:center;height:40px;padding:6px 12px;border-radius:10px;background:#fff;border:1px solid rgba(245,169,0,.35);transition:transform .15s ease,box-shadow .15s ease}
        .tt-foot-brand-chip:hover{transform:translateY(-2px);box-shadow:0 6px 16px rgba(245,169,0,.2)}
        .tt-foot-brand-chip img{height:24px;width:auto;max-width:96px;object-fit:contain;display:block}
        @media (min-width:768px){
            .tt-foot-grid{grid-template-columns:1.6fr 1fr 1fr 1fr;gap:40px}
            .tt-foot-brand,.tt-foot-social{grid-column:auto;text-align:left}
            .tt-foot-links-right{text-align:left}
            .tt-foot-logo,.tt-foot-brand p{margin-left:0}
            .tt-social{justify-content:flex-start}
            .tt-foot-brands-strip{flex-wrap:wrap;overflow-x:visible;justify-content:center}
        }

        .tt-foot-warn{margin:24px 0 0;padding:12px 14px;border-radius:12px;border:1px solid rgba(245,169,0,.35);background:rgba(245,169,0,.08);color:#FFD98A;text-align:center;font-size:13px}
        .tt-foot-bottom{margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center;font-size:12px}
        .tt-foot-dev{display:flex;align-items:center;gap:8px;background:#fff;padding:6px 12px;border-radius:999px;color:#4B5563}
        .tt-foot-map{margin-top:24px;border:1px solid rgba(245,169,0,.35);border-radius:16px;overflow:hidden;background:#120419}
        .tt-foot-map-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:12px 16px;background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.08)}
        .tt-foot-map-title{font-size:14px;font-weight:700;color:#fff;margin:0}
        .tt-foot-map-sub{font-size:12px;color:#C9BBD4;margin:2px 0 0}
        .tt-foot-dir{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;background:#F5A900;color:#140424;font-size:12px;font-weight:700;text-decoration:none;transition:background-color .15s}
        .tt-foot-dir:hover{background:#FFC23D}
        .tt-foot-map-frame{display:block;width:100%;height:210px;border:0}
        @media (min-width:1024px){.tt-foot{padding:56px 0 28px}.tt-foot-bottom{flex-direction:row;justify-content:space-between}}


        /* Mobile floating glass dock */
        .tt-dock{position:fixed;left:10px;right:10px;bottom:calc(8px + env(safe-area-inset-bottom,0px));z-index:45;max-width:500px;height:60px;margin:0 auto;padding:0 5px;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));border-radius:24px;border:1px solid rgba(255,255,255,.85);background:linear-gradient(135deg,rgba(255,255,255,.78),rgba(243,234,252,.62));-webkit-backdrop-filter:blur(18px) saturate(180%);backdrop-filter:blur(18px) saturate(180%);box-shadow:0 10px 30px rgba(36,8,63,.22),0 0 0 1px rgba(59,9,100,.08),inset 0 1px 0 #fff}
        .tt-dock-item{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;min-width:0;font-size:10px;font-weight:700;line-height:1.2;color:#4a3b5c;-webkit-tap-highlight-color:transparent}
        .tt-dock-ico{display:flex;align-items:center;justify-content:center;width:40px;height:30px;border-radius:999px;transition:background-color .2s,color .2s,transform .12s}
        .tt-dock-ico svg{width:21px;height:21px}
        .tt-dock-item:active .tt-dock-ico{transform:scale(.9)}
        .tt-dock-item.is-on{color:#3B0964}
        .tt-dock-item.is-on .tt-dock-ico{background:#3B0964;color:#FFD15B;box-shadow:0 4px 10px rgba(59,9,100,.3)}
        .tt-dock-home{justify-content:flex-end;padding-bottom:5px;color:#3B0964}
        .tt-dock-home .tt-dock-ico{width:52px;height:52px;margin-top:-20px;border-radius:50%;color:#24083f;background:linear-gradient(145deg,#FFD15B,#F5A900);border:3px solid rgba(255,255,255,.92);box-shadow:0 8px 18px rgba(245,169,0,.45),inset 0 1px 0 rgba(255,255,255,.6)}
        .tt-dock-home .tt-dock-ico svg{width:25px;height:25px}
        .tt-dock-home.is-on .tt-dock-ico{background:linear-gradient(145deg,#FFD15B,#F5A900);color:#24083f;box-shadow:0 0 0 2px #3B0964,0 8px 18px rgba(245,169,0,.45)}
        .tt-dock-item:focus-visible{outline:2px solid #3B0964;outline-offset:-4px;border-radius:18px}
        @supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){.tt-dock{background:#fff}}

        /* WhatsApp + back to top */
        .tt-fabs{position:fixed;right:14px;bottom:calc(84px + env(safe-area-inset-bottom,0px));display:flex;flex-direction:column;align-items:center;gap:10px;z-index:40}
        .tt-top{width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:50%;color:#FFD15B;background:rgba(36,8,63,.72);border:1px solid rgba(255,255,255,.3);-webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);box-shadow:0 8px 18px rgba(36,8,63,.25)}
        @media (max-width:1023px){
            .tt-fabs .tt-wa{width:48px;height:48px}
            .tt-fabs .tt-wa svg{width:27px;height:27px}
            .tt-foot{padding-bottom:calc(100px + env(safe-area-inset-bottom,0px))}
        }
        @media (min-width:1024px){.tt-dock{display:none}.tt-fabs{right:16px;bottom:32px}}

        html.tt-menu-lock{overflow:hidden}
        .tv-dli:focus-within>.tv-fly,.tv-dli2:focus-within>.tv-fly2{display:block}
        @media (prefers-reduced-motion:reduce){.tt-age-card,.animate-ping{animation:none!important}}
    </style>
</head>
<body class="antialiased selection:bg-[#F5A900] selection:text-white" x-data="{ scrollToTopOpen: false }" @scroll.window="scrollToTopOpen = (window.pageYOffset > 300)">

    <!-- ============================================== -->
    <!-- DESKTOP TOP BAR (Premium Purple) -->
    <!-- ============================================== -->
    <div class="hidden md:block text-gray-200 py-2 text-xs font-semibold shadow-inner" style="background-color: #3B0964;">
        <div class="max-w-[1400px] mx-auto px-4 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a @if($phoneRaw) href="tel:{{ $phoneRaw }}" @endif class="flex items-center gap-2 hover:text-[#F5A900] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    {{ $seoPhone ?? '+88 01X XX XX XX XX' }}
                </a>
                @if($seoAddress)
                    <span class="hidden xl:flex items-center gap-2 text-gray-300 max-w-[420px] truncate" title="{{ $seoAddress }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="truncate">{{ $seoAddress }}</span>
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('track.order') }}" class="hover:text-[#F5A900] transition">{{ __('Track Order') }}</a>
                <a href="{{ route('about') }}" class="hover:text-[#F5A900] transition">{{ __('About GearX') }}</a>

                <!-- EN/BN Toggle -->
                <div class="flex items-center gap-1 bg-black/20 rounded-full p-1 shadow-inner border border-[#F5A900]/30">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-full {{ app()->getLocale() == 'en' ? 'bg-[#F5A900] text-black font-bold shadow-md' : 'text-gray-300 hover:text-[#F5A900]' }} transition">EN</a>
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-3 py-1 rounded-full {{ app()->getLocale() == 'bn' ? 'bg-[#F5A900] text-black font-bold shadow-md' : 'text-gray-300 hover:text-[#F5A900]' }} transition">BN</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- MAIN HEADER (White / Light Mode) -->
    <!-- ============================================== -->
    <header x-data="{ mobileMenuOpen: false, searchBarOpen: false, categoryDropdownOpen: false }" class="bg-white shadow-sm sticky top-0 z-50"
        x-effect="document.documentElement.classList.toggle('tt-menu-lock', mobileMenuOpen)"
        @keydown.escape.window="mobileMenuOpen = false; searchBarOpen = false; categoryDropdownOpen = false">
        <div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-3 lg:py-2">

            <div class="flex items-center justify-between w-full h-14 tv-head-row relative">

                <!-- Left for Mobile (Hamburger) & Left for Desktop (Logo) -->
                <div class="flex items-center gap-3 lg:w-1/4 z-10">
                    <button @click="mobileMenuOpen = true" type="button" aria-label="Open menu" class="lg:hidden p-1 text-gray-700 hover:text-[#F5A900] flex-shrink-0">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <a href="{{ route('home') }}" class="absolute left-1/2 -translate-x-1/2 lg:static lg:translate-x-0 flex-shrink-0 transition transform hover:scale-105 flex items-center justify-center gap-1.5 lg:gap-2.5">
                        <img src="{{ asset('images/gearx-logo.webp') }}?v=2" alt="GearX (gearx.com) – Authentic All-in-One Sports E-Commerce Platform" class="tt-navlogo" fetchpriority="high" decoding="async">
                    </a>
                </div>

                <!-- Center: Desktop Search Bar -->
                <div class="hidden lg:flex flex-1 justify-center max-w-2xl px-6">
                    <form action="{{ route('products.search') }}" method="GET" data-tt-search class="w-full flex items-center border-2 border-gray-200 hover:border-[#F5A900] focus-within:border-[#F5A900] rounded-full overflow-hidden bg-gray-50 focus-within:bg-white transition-colors shadow-sm">
                        <input type="text" name="q" autocomplete="off" maxlength="100" placeholder="{{ __('Search for vapes, pods, e-liquids...') }}" class="w-full px-6 py-2.5 bg-transparent outline-none text-sm font-semibold text-gray-700 placeholder-gray-400">
                        <button type="submit" class="bg-[#F5A900] hover:bg-[#D49300] text-black px-10 py-2.5 transition flex items-center justify-center font-bold text-sm">
                            {{ __('Search') }}
                        </button>
                    </form>
                </div>

                <!-- Right Icons -->
                <div class="flex items-center justify-end gap-3 lg:gap-5 lg:w-1/4 z-10">
                    @auth
                        <div x-data="{ profileDropdown: false }" class="relative hidden lg:block">
                            <button @click="profileDropdown = !profileDropdown" @click.away="profileDropdown = false" class="flex items-center gap-2 focus:outline-none">
                                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center border border-amber-200 shadow-sm text-amber-800 font-black text-sm">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </button>

                            <div x-show="profileDropdown" x-cloak x-transition class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-2xl border border-gray-100 py-2 z-50 overflow-hidden" style="display: none;">
                                <div class="px-5 py-3.5 border-b border-gray-50 bg-amber-50/40">
                                    <p class="text-sm font-black text-gray-900 leading-tight">{{ auth()->user()->name }}</p>
                                    <p class="text-xs font-bold text-gray-500 mt-0.5">{{ auth()->user()->phone ?? 'No Phone' }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-5 py-3 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        My Profile
                                    </a>
                                    <a href="{{ route('logout') }}" class="flex items-center gap-3 px-5 py-3 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('account') }}" class="hidden lg:flex items-center gap-2 text-sm font-bold text-black bg-[#F5A900] border-2 border-[#F5A900] px-6 py-2.5 rounded-full hover:bg-[#D49300] hover:border-[#D49300] transition shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            {{ __('Login / Sign Up') }}
                        </a>
                    @endauth

                    <livewire:cart-counter />
                </div>
            </div>

            <!-- Mobile Search Bar (always visible) -->
            <div class="lg:hidden">
                <form action="{{ route('products.search') }}" method="GET" data-tt-search class="tt-msearch">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="search" name="q" autocomplete="off" maxlength="100" enterkeyhint="search" aria-label="{{ __('Search Product...') }}"
                        placeholder="{{ $isBn ? 'ফ্লেভার, কালার, ব্র্যান্ড খুঁজুন' : 'Search flavour, colour, brand' }}"
                        data-hints="{{ $isBn ? 'যেমন: Triple Mango|যেমন: Pod Kit|যেমন: Salt Nic|যেমন: Coil' : 'Try: Triple Mango|Try: Pod Kit|Try: Salt Nic|Try: Coil' }}">
                    <button type="submit">{{ __('Search') }}</button>
                </form>
            </div>
        </div>

        <!-- ============================================== -->
        <!-- DESKTOP NAVIGATION STRIP (Dynamic Categories) -->
        <!-- ============================================== -->
        <div class="hidden lg:block bg-[#0A0A0A] shadow-md relative">
            <div class="max-w-[1400px] mx-auto px-4 lg:px-8 flex relative">

                <div x-ref="catToggle" @click="categoryDropdownOpen = !categoryDropdownOpen" @keydown.enter="categoryDropdownOpen = !categoryDropdownOpen" role="button" tabindex="0" :aria-expanded="categoryDropdownOpen" class="w-64 bg-[#F5A900] text-black font-black text-sm py-3.5 px-4 cursor-pointer flex justify-between items-center transition hover:bg-[#D49300] shadow-lg relative">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <span>{{ __('ALL CATEGORIES') }}</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': categoryDropdownOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                </div>

                <div x-show="categoryDropdownOpen" @click.outside="if (!$refs.catToggle.contains($event.target)) categoryDropdownOpen = false" x-cloak x-transition class="absolute left-4 lg:left-8 top-full w-64 bg-white shadow-2xl border border-gray-100 rounded-b-xl z-50" style="display: none;">
                    <ul class="flex flex-col py-2">
                        @forelse($globalCategories as $cat)
                            @php $subs = $cat->children ?? collect(); @endphp
                            <li class="tv-dli">
                                <a href="{{ route('category.show', $cat->slug) }}" class="flex items-center justify-between px-6 py-3 text-sm font-bold text-gray-700 hover:text-[#F5A900] hover:bg-orange-50 transition border-b border-gray-50">
                                    <span>{{ $catLabel($cat) }}</span>
                                    @if($subs->count())<svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>@endif
                                </a>
                                @if($subs->count())
                                    <div class="tv-fly">
                                        @foreach($subs as $sub)
                                            @php $subs2 = $sub->children ?? collect(); @endphp
                                            <div class="tv-dli2">
                                                <a href="{{ route('category.show', $sub->slug) }}" class="tv-fly-item">
                                                    <span>{{ $catLabel($sub) }}</span>
                                                    @if($subs2->count())<svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>@endif
                                                </a>
                                                @if($subs2->count())
                                                    <div class="tv-fly tv-fly2">
                                                        @foreach($subs2 as $sub2)
                                                            <a href="{{ route('category.show', $sub2->slug) }}" class="tv-fly-item"><span>{{ $catLabel($sub2) }}</span></a>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li><span class="block px-6 py-3 text-sm font-medium text-gray-400">{{ __('No categories found') }}</span></li>
                        @endforelse
                    </ul>
                </div>

                <nav aria-label="Main navigation" class="flex gap-8 items-center px-8 text-white font-bold text-sm">
                    <a href="{{ route('home') }}" class="hover:text-[#F5A900] transition {{ request()->routeIs('home') ? 'text-[#F5A900]' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('products.index') }}" class="hover:text-[#F5A900] transition {{ request()->routeIs('products.index') ? 'text-[#F5A900]' : '' }}">{{ __('Shop') }}</a>
                    <a href="{{ route('products.trending') }}" class="hover:text-[#F5A900] transition {{ request()->routeIs('products.trending') ? 'text-[#F5A900]' : '' }}">{{ __('Trending') }}</a>
                    <a href="{{ route('products.new_arrivals') }}" class="hover:text-[#F5A900] transition {{ request()->routeIs('products.new_arrivals') ? 'text-[#F5A900]' : '' }}">{{ __('New Arrivals') }}</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#F5A900] transition {{ request()->routeIs('contact') ? 'text-[#F5A900]' : '' }}">{{ __('Contact') }}</a>
                </nav>
            </div>
        </div>

        <!-- ============================================== -->
        <!-- MOBILE DRAWER MENU -->
        <!-- ============================================== -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-[100] flex lg:hidden" style="display: none;">
            <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="mobileMenuOpen = false" x-transition.opacity></div>
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="tt-drawer relative w-[300px] max-w-[86vw] bg-white h-full shadow-2xl flex flex-col overflow-y-auto pb-20 border-r border-gray-100">

                <div class="tt-drawer-head">
                    <a href="{{ route('home') }}" class="flex-shrink-0 flex justify-center">
                        <img src="{{ asset('images/gearx-logo.webp') }}?v=2" alt="GearX logo" class="tv-logo-drawer object-contain" loading="lazy" decoding="async">
                    </a>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Close menu" class="absolute right-3 top-3 text-gray-400 hover:text-red-500 bg-white rounded-full p-2 border border-gray-200 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-5">
                    <div class="mb-5 pb-4 border-b border-gray-100 flex items-center justify-between">
                        <span class="text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('Language') }}</span>
                        <div class="flex items-center gap-1 bg-gray-100 rounded-full p-1 border border-gray-200">
                            <a href="{{ route('lang.switch', 'en') }}" class="px-4 py-1 rounded-full text-xs {{ app()->getLocale() == 'en' ? 'bg-[#F5A900] text-black font-bold shadow-sm' : 'text-gray-600' }} transition">EN</a>
                            <a href="{{ route('lang.switch', 'bn') }}" class="px-4 py-1 rounded-full text-xs {{ app()->getLocale() == 'bn' ? 'bg-[#F5A900] text-black font-bold shadow-sm' : 'text-gray-600' }} transition">BN</a>
                        </div>
                    </div>

                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">{{ __('Navigation') }}</h3>
                    <div class="space-y-3 font-bold text-gray-700 text-sm">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs('home') ? 'text-[#F5A900]' : '' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></div>
                            {{ __('Home') }}
                        </a>

                        <a href="{{ route('products.index') }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs('products.index') ? 'text-[#F5A900]' : '' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16l-1 13H5L4 7zm4 0V5a4 4 0 018 0v2"></path></svg></div>
                            {{ __('Shop') }}
                        </a>

                        <a href="{{ route('track.order') }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs('track.order') ? 'text-[#F5A900]' : '' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg></div>
                            {{ __('Track Order') }}
                        </a>

                        <div x-data="{ catOpen: true }" class="space-y-1">
                            <button @click="catOpen = !catOpen" class="w-full flex items-center justify-between gap-3 text-gray-800 hover:text-[#F5A900] transition py-1">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    </div>
                                    <span>{{ __('All Categories') }}</span>
                                </div>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': catOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <div x-show="catOpen" x-transition class="pl-3 py-2 border-l-2 border-[#F5A900]/30 ml-4">
                                @forelse($globalCategories as $cat)
                                    @php $subs = $cat->children ?? collect(); @endphp
                                    <div x-data="{ sub: false }" class="border-b border-gray-50 last:border-0">
                                        <div class="flex items-center gap-2.5 py-1.5">
                                            <a href="{{ route('category.show', $cat->slug) }}" aria-label="{{ $catLabel($cat) }}" class="tv-mobile-category-image w-10 h-10 rounded-xl bg-gradient-to-br from-amber-50 to-white border border-amber-100 shadow-sm flex items-center justify-center overflow-hidden shrink-0 transition duration-200 hover:border-[#F5A900] hover:shadow-md active:scale-95">
                                                @if(!empty($cat->image))
                                                    <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $catLabel($cat) }}" loading="lazy" decoding="async" class="w-full h-full object-contain p-0.5" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <span class="hidden w-full h-full items-center justify-center text-lg font-black text-amber-500" aria-hidden="true"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4"/></svg></span>
                                                @else
                                                    <span class="flex w-full h-full items-center justify-center text-lg font-black text-amber-500" aria-hidden="true"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4"/></svg></span>
                                                @endif
                                            </a>
                                            <a href="{{ route('category.show', $cat->slug) }}" class="flex-1 min-w-0 text-xs font-extrabold text-gray-700 hover:text-[#F5A900] transition py-2.5 leading-snug">{{ $catLabel($cat) }}</a>
                                            @if($subs->count())
                                                <button type="button" @click="sub = !sub" class="p-2 text-gray-400 hover:text-[#F5A900]">
                                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{'rotate-180': sub}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                                </button>
                                            @endif
                                        </div>
                                        @if($subs->count())
                                            <div x-show="sub" x-transition class="pl-3 pb-2 ml-1 border-l border-gray-200 space-y-0.5" style="display:none;">
                                                @foreach($subs as $sub)
                                                    @php $subs2 = $sub->children ?? collect(); @endphp
                                                    <a href="{{ route('category.show', $sub->slug) }}" class="block text-xs font-semibold text-gray-600 hover:text-[#F5A900] transition py-1.5">{{ $catLabel($sub) }}</a>
                                                    @foreach($subs2 as $sub2)
                                                        <a href="{{ route('category.show', $sub2->slug) }}" class="block text-[11px] font-medium text-gray-500 hover:text-[#F5A900] transition py-1 pl-3">– {{ $catLabel($sub2) }}</a>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <span class="block text-xs text-gray-400">{{ __('No categories found') }}</span>
                                @endforelse
                            </div>
                        </div>

                        <a href="{{ route('products.trending') }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs('products.trending') ? 'text-[#F5A900]' : '' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg></div>
                            {{ __('Trending') }}
                        </a>
                        <a href="{{ route('products.new_arrivals') }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs('products.new_arrivals') ? 'text-[#F5A900]' : '' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg></div>
                            {{ __('New Arrivals') }}
                        </a>
                    </div>

                    @if($footerBrands->isNotEmpty())
                        <div class="tt-mbrands" x-data="{ all: false }">
                            <h3>{{ $isBn ? 'ব্র্যান্ড' : 'Brands' }}</h3>
                            <div class="tt-mbrands-grid">
                                @foreach($footerBrands as $brand)
                                    <a href="{{ !empty($brand->slug) && \Illuminate\Support\Facades\Route::has('brand.show') ? route('brand.show', $brand->slug) : route('products.search', ['q' => $brand->name]) }}"
                                       title="{{ $brand->name }}" @if($loop->index >= 9) x-show="all" x-cloak @endif>
                                        <img src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}" alt="{{ $brand->name }}" loading="lazy" decoding="async"
                                             onerror="this.replaceWith(this.alt)">
                                    </a>
                                @endforeach
                            </div>
                            @if($footerBrands->count() > 9)
                                <button type="button" @click="all = !all" :aria-expanded="all">
                                    <span x-show="!all">{{ $isBn ? 'সব ব্র্যান্ড দেখুন' : 'Show all brands' }} ({{ $footerBrands->count() }})</span>
                                    <span x-show="all" x-cloak>{{ $isBn ? 'কম দেখুন' : 'Show less' }}</span>
                                </button>
                            @endif
                        </div>
                    @endif

                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-8 mb-4">{{ __('Customer Care') }}</h3>
                    <div class="space-y-3 font-bold text-gray-700 text-sm">
                        @foreach([
                            ['contact', 'Contact Us', 'M4 13v-1a8 8 0 0116 0v1M4 13h3v5H5a1 1 0 01-1-1v-4zm16 0h-3v5h2a1 1 0 001-1v-4zm-2 5c0 2-2 3-5 3'],
                            ['privacy', 'Privacy Policy', 'M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6l8-3zM9 12l2 2 4-4'],
                            ['refund', 'Return Policy', 'M9 14L4 9l5-5M4 9h10a6 6 0 010 12h-3'],
                            ['delivery.rules', 'Delivery Rules', 'M3 6h11v10H3V6zm11 4h4l3 3v3h-7v-6zM7 16a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z'],
                            ['terms', 'Terms & Conditions', 'M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zm7 0v5h5M9 13h6M9 17h6'],
                        ] as [$careRoute, $careLabel, $careIcon])
                            <a href="{{ route($careRoute) }}" class="flex items-center gap-3 hover:text-[#F5A900] transition {{ request()->routeIs($careRoute) ? 'text-[#F5A900]' : '' }}">
                                <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-100 text-[#F5A900]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $careIcon }}"/></svg>
                                </div>
                                {{ __($careLabel) }}
                            </a>
                        @endforeach
                    </div>

                    @guest
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <a href="{{ route('account') }}" class="flex items-center justify-center gap-2 w-full bg-[#F5A900] text-black py-3.5 rounded-xl font-bold shadow-md">
                                {{ __('Login / Sign Up') }}
                            </a>
                        </div>
                    @else
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <a href="{{ route('logout') }}" class="flex items-center justify-center gap-2 w-full bg-red-50 hover:bg-red-500 hover:text-white text-red-500 py-3.5 rounded-xl font-bold transition shadow-sm border border-red-100">
                                {{ __('Logout') }}
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="min-h-screen pb-24 lg:pb-0" style="background-color: #faf8fc;">
        {{ $slot }}
    </main>

    <!-- ============================================== -->
    <!-- DESKTOP & MOBILE FOOTER -->
    <!-- ============================================== -->
    <footer class="tt-foot">
        <div class="tt-foot-in">
            <div class="tt-foot-grid">
                <div class="tt-foot-brand">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/gearx-logo-footer.webp') }}?v=2" alt="GearX" class="tt-foot-logo" loading="lazy" decoding="async">
                    </a>
                    <p>{{ __('Authentic All-in-One Sports E-Commerce Platform. Shop 100% original pod systems, disposable vapes, salt nic e-liquids, coils & accessories with fast nationwide delivery.') }}</p>
                    <div class="tt-foot-contact">
                        <p><b>{{ __('Shop:') }}</b> {{ $seoAddress }}</p>
                        <p><b>{{ __('Cell:') }}</b> <a href="tel:{{ $phoneRaw }}">{{ $seoPhone }}</a></p>
                    </div>
                </div>
                <div>
                    <h3>{{ __('Useful Link') }}</h3>
                    <ul class="list-none m-0 p-0">
                        <li><a href="{{ route('about') }}">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('contact') }}">{{ __('Contact Us') }}</a></li>
                        <li><a href="{{ route('home') }}#faq">{{ __('Order Procedure') }}</a></li>
                    </ul>
                </div>
                <div class="tt-foot-links-right">
                    <h3>{{ __('Link') }}</h3>
                    <ul>
                        <li><a href="{{ route('delivery.rules') }}">{{ __('Delivery Rules') }}</a></li>
                        <li><a href="{{ route('refund') }}">{{ __('Return Policy') }}</a></li>
                        <li><a href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="{{ route('terms') }}">{{ __('Terms & Conditions') }}</a></li>
                    </ul>
                </div>
                <div class="tt-foot-social">
                    <h3>{{ __('Stay Connected') }}</h3>
                    <div class="tt-social">
                        <a href="{{ $footerSettings->facebook_url ?? '#' }}" aria-label="Facebook" @if(filled($footerSettings->facebook_url ?? null) && $footerSettings->facebook_url !== '#') target="_blank" rel="noopener noreferrer" @endif class="tt-fb"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                        <a href="{{ $footerSettings->instagram_url ?? '#' }}" aria-label="Instagram" @if(filled($footerSettings->instagram_url ?? null) && $footerSettings->instagram_url !== '#') target="_blank" rel="noopener noreferrer" @endif class="tt-ig">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="{{ $footerSettings->tiktok_url ?? '#' }}" aria-label="TikTok" @if(filled($footerSettings->tiktok_url ?? null) && $footerSettings->tiktok_url !== '#') target="_blank" rel="noopener noreferrer" @endif class="tt-tk">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                        </a>
                        <a href="{{ $footerSettings->youtube_url ?? '#' }}" aria-label="YouTube" @if(filled($footerSettings->youtube_url ?? null) && $footerSettings->youtube_url !== '#') target="_blank" rel="noopener noreferrer" @endif class="tt-yt"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
                    </div>
                </div>
            </div>

            @if(!empty($footerBrands) && $footerBrands->count() > 0)
                <div class="tt-foot-brands" aria-label="{{ __('Brands') }}">
                    <div class="tt-foot-brands-head">
                        <h3 class="tt-foot-brands-title">{{ $isBn ? 'আমাদের ব্র্যান্ডসমূহ' : 'Available Brands' }}</h3>
                    </div>
                    <div class="tt-foot-brands-strip">
                        @foreach($footerBrands as $brand)
                            @php
                                $brandHref = (!empty($brand->slug) && \Illuminate\Support\Facades\Route::has('brand.show'))
                                    ? route('brand.show', $brand->slug)
                                    : route('products.index');
                            @endphp
                            <a href="{{ $brandHref }}"
                               class="tt-foot-brand-chip"
                               title="{{ $brand->name }}"
                               aria-label="{{ $brand->name }}">
                                <img src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}"
                                     alt="{{ $brand->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.closest('a').remove();">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="tt-foot-map">
                <div class="tt-foot-map-head">
                    <div>
                        <h3 class="tt-foot-map-title" style="margin:0">{{ $isBn ? 'আমাদের শোরুমের লোকেশন' : 'Visit Our Shop' }}</h3>
                        <p class="tt-foot-map-sub">{{ $seoAddress }}</p>
                    </div>
                    <a href="https://www.google.com/maps/dir//Trendy+Transform,+Block+A,+House+13+Road+2,+Dhaka+1219/@23.7654146,90.4257436,16z"
                       target="_blank" rel="noopener noreferrer" class="tt-foot-dir">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $isBn ? 'দিকনির্দেশনা দেখুন' : 'Get Directions' }}
                    </a>
                </div>
                <iframe
                    class="tt-foot-map-frame"
                    title="GearX Shop Location - House 13, Road 2, Block A, Banasree, Rampura, Dhaka 1219"
                    src="https://maps.google.com/maps?q=23.7654146,90.4257436+(Trendy+Transform)&t=&z=16&ie=UTF8&iwloc=B&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>

            <p class="tt-foot-warn"><strong>18+</strong> {{ $isBn ? 'শুধুমাত্র প্রাপ্তবয়স্কদের জন্য। নিকোটিন একটি আসক্তিকর উপাদান।' : 'For adults only. Nicotine is an addictive chemical.' }}</p>

            <div class="tt-foot-bottom">
                <div>{{ __('Copyright © 2026 GearX. All Rights Reserved.') }}</div>
                <div class="tt-foot-dev">
                    <span>{{ __('Developed by') }}</span>
                    <a href="{{ route('developer.profile') }}" target="_blank" rel="noopener noreferrer" class="hover:opacity-80 transition hover:scale-105 transform inline-block">
                        <img src="data:image/webp;base64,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" alt="Huda IT Solutions" width="360" height="168" style="height:30px;width:auto" loading="lazy" decoding="async">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================== -->
    <!-- MOBILE BOTTOM NAVIGATION -->
    <!-- ============================================== -->
    <nav class="tt-dock" aria-label="Mobile navigation">
        <a href="{{ route('products.index') }}" class="tt-dock-item {{ request()->routeIs('products.index') ? 'is-on' : '' }}" @if(request()->routeIs('products.index')) aria-current="page" @endif>
            <span class="tt-dock-ico"><svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg></span>
            <span>{{ __('Category') }}</span>
        </a>
        <a href="{{ route('track.order') }}" class="tt-dock-item {{ request()->routeIs('track.order') ? 'is-on' : '' }}" @if(request()->routeIs('track.order')) aria-current="page" @endif>
            <span class="tt-dock-ico"><svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg></span>
            <span>{{ __('Tracking') }}</span>
        </a>
        <a href="{{ route('home') }}" class="tt-dock-item tt-dock-home {{ request()->routeIs('home') ? 'is-on' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>
            <span class="tt-dock-ico"><svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M11.47 3.84a.75.75 0 011.06 0l8.99 9a.75.75 0 11-1.06 1.06l-.46-.46V20a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4h-4v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-6.56l-.46.46a.75.75 0 11-1.06-1.06l8.99-9zM6 12.44V20h3v-4a2 2 0 012-2h2a2 2 0 012 2v4h3v-7.56l-6-6.01-6 6.01z"></path></svg></span>
            <span>{{ __('Home') }}</span>
        </a>
        <a href="{{ route('cart.index') }}" class="tt-dock-item {{ request()->routeIs('cart.index') ? 'is-on' : '' }}" @if(request()->routeIs('cart.index')) aria-current="page" @endif>
            <span class="tt-dock-ico"><svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></span>
            <span>{{ __('Cart') }}</span>
        </a>
        <a href="{{ auth()->check() ? (auth()->user()->is_admin ? route('admin.dashboard') : route('user.dashboard')) : route('account') }}" class="tt-dock-item {{ request()->routeIs('account', 'user.dashboard', 'admin.dashboard') ? 'is-on' : '' }}" @if(request()->routeIs('account', 'user.dashboard', 'admin.dashboard')) aria-current="page" @endif>
            <span class="tt-dock-ico"><svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
            <span>{{ __('Profile') }}</span>
        </a>
    </nav>

    <!-- Floating Actions (WhatsApp & Scroll Top) -->
    <div class="tt-fabs">
        <button type="button" x-cloak aria-label="Back to top" x-show="scrollToTopOpen" @click="window.scrollTo({top: 0, behavior: 'smooth'})" x-transition.opacity class="tt-top">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path></svg>
        </button>

        @php
            $waNumber = preg_replace('/[^0-9]/', '', (string) ($footerSettings->floating_whatsapp ?? $footerSettings->phone ?? ''));
            if (preg_match('/^01\d{9}$/', $waNumber)) { $waNumber = '88' . $waNumber; }
            $waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hello GearX, I need some help.');
        @endphp
        @if($waNumber)
        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with GearX on WhatsApp" title="WhatsApp" class="tt-wa relative w-14 h-14 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform">
            <span class="absolute inset-0 rounded-full bg-[#25D366] opacity-40 animate-ping"></span>
            <svg class="relative w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
        @endif
    </div>

    <!-- ============================================== -->
    <!-- PREMIUM 18+ AGE VERIFICATION MODAL -->
    <!-- ============================================== -->
    <div class="tt-age" data-nosnippet
         x-data="{
            showAgeGate: true,
            init() {
                let ok = window.__ttAgeOk === true;
                try {
                    const at = parseInt(localStorage.getItem('tt_age_verified_18') || '0', 10);
                    ok = ok || (at > 0 && Date.now() - at <= 30 * 24 * 3600 * 1000);
                } catch (e) {}
                this.showAgeGate = !ok;
                document.documentElement.classList.toggle('tt-age-ok', ok);
                if (!ok) this.$nextTick(() => this.$refs.yes.focus());
            },
            confirmAge() {
                window.__ttAgeOk = true;
                try { localStorage.setItem('tt_age_verified_18', String(Date.now())); } catch (e) {}
                this.showAgeGate = false;
                document.documentElement.classList.add('tt-age-ok');
            },
            exitSite() {
                window.location.replace('https://www.google.com');
            },
            trapFocus() {
                (document.activeElement === this.$refs.yes ? this.$refs.no : this.$refs.yes).focus();
            }
         }"
         x-show="showAgeGate"
         @keydown.tab.prevent="trapFocus()"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tt-age-title"
         aria-describedby="tt-age-desc">

        <div class="tt-age-wrap">
            <div class="tt-age-card">
                <svg class="tt-age-icon" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.200 7.800-8 9-4.800-1.200-8-4.500-8-9V6l8-3zM9 12l2 2 4-4"/></svg>
                <h2 id="tt-age-title">{{ $isBn ? 'আপনার বয়স কি ১৮ বা তার বেশি?' : 'Are you 18 or older?' }}</h2>
                <p id="tt-age-desc" class="tt-age-text">{{ $isBn ? 'এই স্টোরের পণ্য শুধুমাত্র প্রাপ্তবয়স্কদের জন্য।' : 'This store sells nicotine products to adults only.' }}</p>
                <div class="tt-age-actions">
                    <button type="button" x-ref="no" @click="exitSite()" class="tt-age-btn tt-age-no">{{ $isBn ? 'না' : 'No' }}</button>
                    <button type="button" x-ref="yes" @click="confirmAge()" class="tt-age-btn tt-age-yes">{{ $isBn ? 'হ্যাঁ, আমি ১৮+' : 'Yes, I am 18+' }}</button>
                </div>
                <p class="tt-age-warn">{{ $isBn ? 'সতর্কতা: নিকোটিন একটি আসক্তিকর উপাদান।' : 'Warning: Nicotine is an addictive chemical.' }}</p>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('swal:alert', (event) => {
                const data = event[0];
                Swal.fire({
                    icon: data.icon,
                    title: data.title,
                    text: data.text,
                    confirmButtonText: 'OK',
                    background: '#ffffff',
                    confirmButtonColor: '#0A0A0A',
                    customClass: { popup: 'rounded-[24px] shadow-2xl border border-gray-100', title: 'font-black text-gray-900', htmlContainer: 'font-bold text-gray-500' }
                });
            });
        });
    </script>

    <!-- Tracking Pixel Fallback -->
    @if(session()->has('purchase_data'))
        @php $purchaseData = session()->pull('purchase_data'); @endphp
        <script data-navigate-track="false">
            window.__ttPurchasePixelState = window.__ttPurchasePixelState || { meta: false, tiktok: false };
            function triggerPurchasePixel() {
                const data = @json($purchaseData);
                const eventId = data.transaction_id || data.order_number || null;
                const value = Number(data.value || 0);
                const currency = data.currency || 'BDT';
                const contentIds = Array.isArray(data.content_ids) ? data.content_ids : [];
                const contents = Array.isArray(data.contents) ? data.contents : [];

                if (window.__ttPurchasePixelState.id !== eventId) {
                    window.__ttPurchasePixelState = { id: eventId, meta: false, tiktok: false };
                }

                if (!window.__ttPurchasePixelState.meta && typeof window.fbq === 'function') {
                    const metaParams = { value: value, currency: currency, content_ids: contentIds, content_type: 'product' };
                    if (eventId) window.fbq('track', 'Purchase', metaParams, { eventID: String(eventId) });
                    else window.fbq('track', 'Purchase', metaParams);
                    window.__ttPurchasePixelState.meta = true;
                }

                if (!window.__ttPurchasePixelState.tiktok && typeof window.ttq?.track === 'function') {
                    const tiktokParams = { value: value, currency: currency, contents: contents, content_ids: contentIds, content_type: 'product' };
                    if (eventId) window.ttq.track('Purchase', tiktokParams, { event_id: String(eventId) });
                    else window.ttq.track('Purchase', tiktokParams);
                    window.__ttPurchasePixelState.tiktok = true;
                }
            }
            document.addEventListener('DOMContentLoaded', triggerPurchasePixel);
            document.addEventListener('livewire:navigated', triggerPurchasePixel);
            triggerPurchasePixel();
        </script>
    @endif

    <script data-navigate-track="false">
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('tiktok-track', (e) => {
                const payload = Array.isArray(e) ? e[0] : e;
                if (typeof window.ttq?.track === 'function' && payload && payload.event) {
                    const options = payload.event_id || payload.eventId ? { event_id: payload.event_id || payload.eventId } : undefined;
                    ttq.track(payload.event, payload.data || {}, options);
                }
            });
        });
    </script>

    @if(\Illuminate\Support\Facades\Route::has('products.suggest'))
    <script data-navigate-once>
    (() => {
        const SRC = @js(route('products.suggest', [], false)), ALL = @js(route('products.search', [], false));
        const L = @js($isBn ? ['all' => 'সব ফলাফল দেখুন', 'out' => 'স্টক আউট', 'fl' => 'ফ্লেভার', 'co' => 'কালার'] : ['all' => 'See all results', 'out' => 'Out of stock', 'fl' => 'Flavour', 'co' => 'Color']);
        const BN = {'ভ্যাপ':'vape','পড':'pod','কয়েল':'coil','লিকুইড':'liquid'};
        const icon = '<svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>';
        let data, loading, box;
        const norm = s => String(s).toLowerCase().replace(/[^\p{L}\p{M}\p{N}]+/gu, ' ').trim();
        const esc = s => String(s).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
        const load = () => loading ||= fetch(SRC, {headers: {Accept: 'application/json'}})
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(d => { d.p.forEach(x => { x.h = norm(x[4]); x.j = x.h.replace(/ /g, ''); x.w = x.h.split(' '); x.n = norm(x[0]); (x[6] || []).forEach(v => { v.n = norm(v[0]); v.w = v.n.split(' '); }); }); data = d; })
            .catch(() => { loading = null; });
        // one typo (wrong, missing, extra or swapped letter) against the start of a word
        const near = (t, w) => [t.length - 1, t.length, t.length + 1].some(len => {
            const s = w.slice(0, len);
            let i = 0; while (i < t.length && t[i] === s[i]) i++;
            const a = t.slice(i), b = s.slice(i);
            return a.slice(1) === b.slice(1) || a.slice(1) === b || a === b.slice(1) || (a[0] === b[1] && a[1] === b[0] && a.slice(2) === b.slice(2));
        });
        const score = (x, q, tokens) => {
            let n = x.n.startsWith(q) ? 100 : x.n.includes(q) ? 60 : 0;
            for (const t of tokens) {
                if (x.h.includes(t) || x.j.includes(t)) n += 10;
                else if (t.length > 3 && x.w.some(w => near(t, w))) n += 4;
                else return 0;
            }
            return n + x[5];
        };
        const has = (h, words, t) => h.includes(t) || h.replace(/ /g, '').includes(t) || (t.length > 3 && words.some(w => near(t, w)));
        // flavour / colour matches: each word must be in the variant or the product, at least one in the variant
        const variantsFor = (x, q, tokens) => (x[6] || [])
            .filter(v => tokens.some(t => has(v.n, v.w, t)) && tokens.every(t => has(v.n, v.w, t) || has(x.h, x.w, t)))
            .sort((a, b) => (b.n.includes(q) - a.n.includes(q)) || (b[3] - a[3]));
        const row = ([n, x, m]) => {
            const v = m[0];
            const href = v ? x[1] + '?v=' + encodeURIComponent(v[0]) : x[1];
            const tag = v ? `<em>${v[1] ? L.fl : L.co}: ${esc(v[0])}${m.length > 1 ? ' +' + (m.length - 1) : ''}</em>` : '';
            const stock = (v ? v[3] : x[5]) ? '' : '<i>' + L.out + '</i>';
            return `<a href="${esc(href)}"><img src="${esc(v && v[2] || x[2])}" alt="" width="40" height="40" decoding="async"><span>${esc(x[0])}${tag}<small>৳${Number(x[3]).toLocaleString('en-US')}${stock}</small></span></a>`;
        };
        const close = () => { box?.remove(); box = null; };
        const render = async input => {
            const form = input.form, raw = input.value.trim();
            let q = norm(raw);
            if (!q) return close();
            await load();
            if (!data || input.value.trim() !== raw || document.activeElement !== input) return;
            for (const k in BN) q = q.replaceAll(k, BN[k]);
            const tokens = q.split(' ');
            const links = [...data.c, ...data.b].filter(x => norm(x[0]).includes(q)).slice(0, 3);
            const items = data.p.map(x => {
                const m = variantsFor(x, q, tokens);
                const n = m.length ? (m[0].n.includes(q) ? 80 : 30) + x[5] : score(x, q, tokens);
                return [n, x, m];
            }).filter(r => r[0]).sort((a, b) => b[0] - a[0]).slice(0, 8);
            close();
            box = document.createElement('div');
            box.className = 'tt-sg';
            box.innerHTML = links.map(x => `<a href="${esc(x[1])}">${icon}<span>${esc(x[0])}</span></a>`).join('')
                + items.map(row).join('')
                + `<a href="${esc(ALL + '?q=' + encodeURIComponent(raw))}">${icon}<span>${L.all}: ${esc(raw)}</span></a>`;
            const host = form.parentElement;
            if (getComputedStyle(host).position === 'static') host.style.position = 'relative';
            Object.assign(box.style, {left: form.offsetLeft + 'px', width: form.offsetWidth + 'px', top: form.offsetTop + form.offsetHeight + 6 + 'px'});
            host.appendChild(box);
        };
        const field = e => e.target.matches?.('[data-tt-search] input[name=q]') ? e.target : null;
        let timer;
        document.addEventListener('focusin', e => { const i = field(e); if (i) { load(); render(i); } });
        document.addEventListener('input', e => { const i = field(e); if (i) { clearTimeout(timer); timer = setTimeout(() => render(i), 90); } });
        document.addEventListener('click', e => { if (box && !box.contains(e.target) && !field(e)) close(); });
        document.addEventListener('keydown', e => {
            if (!box || !field(e)) return;
            if (e.key === 'Escape') return close();
            const a = [...box.children]; let i = a.findIndex(x => x.classList.contains('on'));
            if (e.key === 'Enter' && i > -1) { e.preventDefault(); a[i].click(); return; }
            if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
            e.preventDefault();
            a[i]?.classList.remove('on');
            i = e.key === 'ArrowDown' ? (i + 1) % a.length : (i <= 0 ? a.length - 1 : i - 1);
            a[i].classList.add('on'); a[i].scrollIntoView({block: 'nearest'});
        });
        document.addEventListener('livewire:navigating', close);
        // rotating example text, so visitors see what they can search for
        let n = 0;
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => {
            const i = document.querySelector('input[data-hints]');
            if (!i || document.hidden || i === document.activeElement || i.value) return;
            const hints = i.dataset.hints.split('|');
            i.placeholder = hints[n++ % hints.length];
        }, 2500);
    })();
    </script>
    @endif

    @livewireScripts
</body>
</html>