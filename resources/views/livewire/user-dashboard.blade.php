<div class="ud">
@php
    /* ---------- helpers (bilingual + icons + safe images) ---------- */
    $bn = app()->getLocale() === 'bn';
    $n  = fn($v) => $bn ? strtr((string) $v, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']) : (string) $v;
    $tk = fn($v) => '৳' . $n(number_format((float) $v));
    $dt = fn($v, $f = 'd M, Y') => $n(\Carbon\Carbon::parse($v)->translatedFormat($f));
    $sl = fn($s) => __(ucwords(str_replace('_', ' ', (string) $s)));
    $pick = function ($v) {
        if (is_array($v)) {
            $l = app()->getLocale();
            return $v[$l] ?? $v['en'] ?? $v['bn'] ?? (reset($v) ?: '');
        }
        return $v;
    };
    $setting = function ($key) use ($settings, $bn) {
        if (!$settings) return null;
        if ($bn && !empty($settings->{$key . '_bn'})) return $settings->{$key . '_bn'};
        return $settings->{$key} ?? null;
    };
    $imgUrl = function ($path, $fallback = null) {
        $fallback = $fallback ?? asset('images/placeholder.png');
        if (is_array($path)) $path = $path[0] ?? null;
        if (!is_string($path) || trim($path) === '') return $fallback;
        $path = trim($path);
        if (preg_match('#^https?://#i', $path)) return $path;
        return asset('storage/' . ltrim(preg_replace('#^(public/|storage/)+#i', '', $path), '/'));
    };

    $P = [
        'grid'   => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
        'user'   => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        'bag'    => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
        'cart'   => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
        'return' => 'M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z',
        'undo'   => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
        'logout' => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
        'right'  => 'M9 5l7 7-7 7',
        'left'   => 'M15 19l-7-7 7-7',
        'down'   => 'M19 9l-7 7-7-7',
        'warn'   => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'clock'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'upload' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12',
        'eye'    => 'M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
        'arrow'  => 'M14 5l7 7m0 0l-7 7m7-7H3',
        'check'  => 'M5 13l4 4L19 7',
        'x'      => 'M6 18L18 6M6 6l12 12',
        'copy'   => 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z',
        'phone'  => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
        'mail'   => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'pin'    => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'tag'    => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'card'   => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
        'box'    => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z',
        'truck'  => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'chat'   => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
        'gear'   => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
    ];
    $ic = fn($name, $cls = 'ud-ic') => '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . ($P[$name] ?? '') . '"/></svg>';
    $star = '<svg class="ud-star-ic" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';

    $tabs = [
        ['home',    'grid',   'Dashboard',          "switchTab('home')"],
        ['orders',  'bag',    'All Orders',         "filterOrders('all')"],
        ['cart',    'cart',   'My Cart',            "switchTab('cart')"],
        ['returns', 'return', 'Returns & Cancels',  "filterOrders('returns')"],
        ['profile', 'user',   'Profile Settings',   "switchTab('profile')"],
    ];
    $tabBadge = ['cart' => count($cart), 'returns' => $stats['returns'] ?? 0];

    $filterTitles = [
        'all' => 'All Orders', 'to_pay' => 'To Pay', 'to_ship' => 'To Ship',
        'to_receive' => 'To Receive', 'to_review' => 'To Review',
    ];
@endphp

<style>
.ud{--gold:#F5A900;--gold-hi:#FCD432;--gold-lo:#D47B02;--gold-deep:#B37A00;--gold-soft:#FFF8E5;--gold-line:#FBE2A0;--ink:#0B0B0C;--ink-2:#17171A;--text:#17171A;--muted:#6B7280;--faint:#9CA3AF;--line:#EBEBEF;--bg:#F5F5F7;--ok:#047857;--ok-bg:#ECFDF5;--ok-line:#A7F3D0;--bad:#B91C1C;--bad-bg:#FEF2F2;--bad-line:#FECACA;--info:#1D4ED8;--info-bg:#EFF6FF;--info-line:#BFDBFE;--warn:#92400E;--warn-bg:#FFFBEB;--warn-line:#FDE68A;background:var(--bg);color:var(--text);min-height:100vh;padding:16px 0 96px;-webkit-font-smoothing:antialiased}
.ud *,.ud *::before,.ud *::after{box-sizing:border-box}
.ud button{cursor:pointer;font-family:inherit}
.ud a{text-decoration:none;color:inherit}
.ud-wrap{max-width:1280px;margin:0 auto;padding:0 16px}
.ud-ic{width:20px;height:20px;flex-shrink:0}
.ud-ic-sm{width:14px;height:14px;flex-shrink:0}
.ud-ic-lg{width:24px;height:24px;flex-shrink:0}
.ud-star-ic{width:14px;height:14px}
.ud-noscroll{scrollbar-width:none}.ud-noscroll::-webkit-scrollbar{display:none}

.ud-hero{position:relative;overflow:hidden;border-radius:22px;background:linear-gradient(135deg,#0B0B0C 0%,#17140C 55%,#2A2008 100%);color:#fff;padding:20px;display:flex;align-items:center;flex-wrap:wrap;gap:16px;isolation:isolate}
.ud-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(520px 240px at 100% 0%,rgba(245,169,0,.38),transparent 62%),radial-gradient(320px 180px at 0% 120%,rgba(252,212,50,.14),transparent 60%)}
.ud-hero::after{content:"";position:absolute;inset:0;z-index:-1;background-image:repeating-linear-gradient(135deg,rgba(255,255,255,.035) 0 1px,transparent 1px 14px)}
.ud-avatar{width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,var(--gold-hi),var(--gold) 55%,var(--gold-lo));color:#111;font-weight:900;font-size:26px;display:grid;place-items:center;flex-shrink:0;box-shadow:0 10px 24px rgba(245,169,0,.35)}
.ud-hero-info{min-width:0;flex:1 1 140px}
.ud-eyebrow{font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-hi);margin:0 0 2px}
.ud-hero h1{font-size:22px;line-height:1.2;font-weight:900;margin:0;letter-spacing:-.01em;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ud-hero-meta{display:flex;flex-wrap:wrap;gap:6px 16px;margin:6px 0 0;font-size:12px;font-weight:600;color:rgba(255,255,255,.72)}
.ud-hero-meta span{display:inline-flex;align-items:center;gap:6px}
.ud-hero-stats{display:none;gap:10px}
.ud-hstat{min-width:92px;padding:10px 14px;border-radius:14px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(6px)}
.ud-hstat b{display:block;font-size:20px;font-weight:900;line-height:1.1;color:#fff}
.ud-hstat span{font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.6)}
.ud-hero-actions{display:flex;align-items:center;gap:8px;margin-left:auto}
.ud-icon-btn{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.14);color:#fff;transition:.2s}
.ud-icon-btn:hover{background:var(--gold);color:#111;border-color:var(--gold)}

.ud-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:42px;padding:0 18px;border-radius:12px;border:1px solid transparent;font-size:13px;font-weight:800;transition:.2s;white-space:nowrap}
.ud-btn:disabled{opacity:.6;cursor:not-allowed}
.ud-btn-sm{height:34px;padding:0 12px;font-size:12px;border-radius:10px}
.ud-btn-block{width:100%}
.ud-btn-gold{background:linear-gradient(135deg,var(--gold-hi),var(--gold) 55%,var(--gold-lo));color:#111;box-shadow:0 8px 20px rgba(245,169,0,.28)}
.ud-btn-gold:hover{filter:brightness(1.05);transform:translateY(-1px)}
.ud-btn-dark{background:var(--ink);color:#fff}
.ud-btn-dark:hover{background:var(--gold);color:#111}
.ud-btn-outline{background:#fff;border-color:var(--line);color:var(--text)}
.ud-btn-outline:hover{border-color:var(--gold);color:var(--gold-deep)}
.ud-btn-ghost{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.16);color:#fff}
.ud-btn-ghost:hover{background:#fff;color:#111}
.ud-btn-danger{background:#fff;border-color:var(--bad-line);color:var(--bad)}
.ud-btn-danger:hover{background:var(--bad-bg)}
.ud-btn-danger-solid{background:#DC2626;color:#fff}
.ud-btn-danger-solid:hover{background:#B91C1C}
.ud-chip{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;border:1px solid transparent;white-space:nowrap}
.ud-chip-ok{background:var(--ok-bg);color:var(--ok);border-color:var(--ok-line)}
.ud-chip-bad{background:var(--bad-bg);color:var(--bad);border-color:var(--bad-line)}
.ud-chip-info{background:var(--info-bg);color:var(--info);border-color:var(--info-line)}
.ud-chip-warn{background:var(--warn-bg);color:var(--warn);border-color:var(--warn-line)}
.ud-chip-gold{background:var(--gold-soft);color:var(--gold-deep);border-color:var(--gold-line)}
.ud-chip-gray{background:#F3F4F6;color:#4B5563;border-color:var(--line)}

.ud-alert{margin-top:12px;width:100%;display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:14px;background:var(--warn-bg);border:1px solid var(--warn-line);color:var(--warn);font-size:12px;font-weight:700;text-align:left}
.ud-alert span{flex:1}

.ud-tabs{display:flex;gap:8px;overflow-x:auto;padding:14px 0 2px;margin:0 -16px;padding-left:16px;padding-right:16px}
.ud-tab{display:inline-flex;align-items:center;gap:8px;height:40px;padding:0 14px;border-radius:999px;background:#fff;border:1px solid var(--line);font-size:12px;font-weight:800;color:#4B5563;white-space:nowrap;transition:.2s}
.ud-tab.is-on{background:var(--ink);border-color:var(--ink);color:#fff}
.ud-tab.is-on .ud-ic{color:var(--gold)}
.ud-count{min-width:20px;height:20px;padding:0 6px;border-radius:999px;display:inline-grid;place-items:center;font-size:10px;font-weight:900;background:var(--gold);color:#111}
.ud-count-dark{background:var(--ink);color:#fff}

.ud-layout{display:flex;flex-direction:column;gap:18px;margin-top:16px}
.ud-side{display:none}
.ud-main{min-width:0;flex:1;position:relative;display:flex;flex-direction:column;gap:18px}
.ud-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:18px;box-shadow:0 1px 2px rgba(16,24,40,.04),0 8px 24px rgba(16,24,40,.03)}
.ud-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
.ud-h2{margin:0;font-size:17px;font-weight:900;letter-spacing:-.01em;color:var(--ink)}
.ud-h2::before{content:"";display:inline-block;width:4px;height:16px;border-radius:2px;background:var(--gold);margin-right:10px;vertical-align:-2px}
.ud-link{display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:800;color:var(--gold-deep);background:none;border:0;padding:0}
.ud-link:hover{text-decoration:underline}
.ud-back{width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:#F3F4F6;border:0;color:#374151;flex-shrink:0}
.ud-back:hover{background:var(--gold);color:#111}
.ud-page-head{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid var(--line);border-radius:18px;padding:12px 16px}
.ud-page-head h2{margin:0;font-size:16px;font-weight:900;color:var(--ink)}

.ud-nav{background:#fff;border:1px solid var(--line);border-radius:22px;padding:10px;box-shadow:0 8px 24px rgba(16,24,40,.04);position:sticky;top:110px}
.ud-nav-item{width:100%;display:flex;align-items:center;gap:12px;padding:13px 14px;border:0;background:transparent;border-radius:14px;font-size:14px;font-weight:800;color:#4B5563;text-align:left;position:relative;transition:.2s}
.ud-nav-item .ud-ic{color:var(--faint)}
.ud-nav-item:hover{background:#F8F8FA;color:var(--ink)}
.ud-nav-item.is-on{background:var(--gold-soft);color:var(--ink)}
.ud-nav-item.is-on .ud-ic{color:var(--gold-lo)}
.ud-nav-item.is-on::before{content:"";position:absolute;left:0;top:10px;bottom:10px;width:4px;border-radius:0 4px 4px 0;background:var(--gold)}
.ud-nav-item .ud-count{margin-left:auto}
.ud-nav-sep{height:1px;background:var(--line);margin:8px 6px}
.ud-nav-item.is-danger{color:var(--bad)}
.ud-nav-item.is-danger .ud-ic{color:var(--bad)}
.ud-nav-item.is-danger:hover{background:var(--bad-bg)}

.ud-tiles{display:grid;grid-template-columns:repeat(5,1fr);gap:8px}
.ud-tile{position:relative;display:flex;flex-direction:column;align-items:center;gap:8px;padding:14px 4px 12px;border-radius:16px;background:#FAFAFB;border:1px solid transparent;transition:.2s}
.ud-tile:hover{background:var(--gold-soft);border-color:var(--gold-line);transform:translateY(-2px)}
.ud-tile-ic{width:44px;height:44px;border-radius:14px;background:#fff;border:1px solid var(--line);display:grid;place-items:center;color:var(--ink);transition:.2s}
.ud-tile:hover .ud-tile-ic{background:var(--gold);border-color:var(--gold)}
.ud-tile span.l{font-size:10px;font-weight:800;line-height:1.25;text-align:center;color:#374151}
.ud-badge{position:absolute;top:6px;left:calc(50% + 8px);min-width:20px;height:20px;padding:0 5px;border-radius:999px;background:#DC2626;color:#fff;font-size:10px;font-weight:900;display:grid;place-items:center;border:2px solid #fff}
.ud-badge-dark{background:var(--ink)}

.ud-prods{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}
.ud-prod{flex:0 0 150px;scroll-snap-align:start;display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);border-radius:16px;padding:10px;transition:.25s}
.ud-prod:hover{border-color:var(--gold-line);box-shadow:0 12px 28px rgba(16,24,40,.09);transform:translateY(-3px)}
.ud-prod-img{aspect-ratio:1/1;border-radius:12px;background:#F5F5F7;overflow:hidden;margin-bottom:10px}
.ud-prod-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
.ud-prod:hover .ud-prod-img img{transform:scale(1.06)}
.ud-prod h3{margin:0 0 8px;font-size:12px;line-height:1.35;font-weight:800;color:var(--ink);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:32px}
.ud-prod-foot{margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:6px}
.ud-price{font-size:14px;font-weight:900;color:var(--ink)}
.ud-price-old{display:block;font-size:10px;font-weight:700;color:var(--faint);text-decoration:line-through;line-height:1}
.ud-prod-go{width:28px;height:28px;border-radius:50%;background:var(--gold-soft);color:var(--gold-deep);display:grid;place-items:center;transition:.2s;flex-shrink:0}
.ud-prod:hover .ud-prod-go{background:var(--gold);color:#111}

.ud-promo{position:relative;overflow:hidden;border-radius:24px;background:var(--ink);color:#fff;padding:24px;display:flex;flex-direction:column;gap:22px;isolation:isolate;box-shadow:0 18px 40px rgba(11,11,12,.22)}
.ud-promo::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(560px 240px at 95% -10%,rgba(245,169,0,.45),transparent 62%),radial-gradient(380px 200px at -5% 115%,rgba(252,212,50,.18),transparent 60%),linear-gradient(135deg,#0B0B0C,#17140C)}
.ud-promo::after{content:"";position:absolute;inset:0;z-index:-1;background-image:repeating-linear-gradient(135deg,rgba(255,255,255,.04) 0 1px,transparent 1px 14px)}
.ud-promo-badge{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:rgba(245,169,0,.14);border:1px solid rgba(245,169,0,.5);color:var(--gold-hi);font-size:10px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;margin-bottom:14px}
.ud-promo-badge i{width:6px;height:6px;border-radius:50%;background:var(--gold);box-shadow:0 0 0 4px rgba(245,169,0,.25)}
.ud-promo h3{margin:0 0 10px;font-size:28px;line-height:1.15;font-weight:900;letter-spacing:-.02em}
.ud-promo h3 span,.ud-promo h3 b,.ud-promo h3 em{color:var(--gold-hi);font-style:normal}
.ud-promo p{margin:0;font-size:13px;line-height:1.6;font-weight:500;color:rgba(255,255,255,.66);max-width:420px}
.ud-promo-side{display:flex;flex-direction:column;gap:12px;width:100%}
.ud-ticket{display:flex;align-items:stretch;background:linear-gradient(180deg,#fff,#FFF6DD);color:var(--ink);border-radius:16px;-webkit-mask:radial-gradient(circle 9px at 0 50%,transparent 97%,#000) left/51% 100% no-repeat,radial-gradient(circle 9px at 100% 50%,transparent 97%,#000) right/51% 100% no-repeat;mask:radial-gradient(circle 9px at 0 50%,transparent 97%,#000) left/51% 100% no-repeat,radial-gradient(circle 9px at 100% 50%,transparent 97%,#000) right/51% 100% no-repeat}
.ud-ticket-main{flex:1;padding:14px 18px 14px 22px;min-width:0}
.ud-ticket-main small{display:block;font-size:9px;font-weight:900;letter-spacing:.16em;text-transform:uppercase;color:var(--gold-deep);margin-bottom:4px}
.ud-ticket-code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:22px;font-weight:900;letter-spacing:.14em;color:var(--ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ud-ticket-copy{flex:0 0 84px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;border:0;border-left:2px dashed #E7CF8B;background:transparent;color:var(--gold-deep);font-size:10px;font-weight:900;letter-spacing:.06em;text-transform:uppercase;padding:0 12px;transition:.2s}
.ud-ticket-copy:hover{background:rgba(245,169,0,.14);color:var(--ink)}
.ud-ticket-copy.is-copied{color:var(--ok)}

.ud-orders{display:grid;gap:16px}
.ud-order{background:#fff;border:1px solid var(--line);border-radius:22px;padding:18px;box-shadow:0 1px 2px rgba(16,24,40,.04),0 8px 24px rgba(16,24,40,.03);transition:box-shadow .25s}
.ud-order:hover{box-shadow:0 14px 34px rgba(16,24,40,.08)}
.ud-order-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;padding-bottom:14px;border-bottom:1px solid var(--line)}
.ud-order-no{margin:0;font-size:17px;font-weight:900;color:var(--ink);letter-spacing:-.01em}
.ud-order-date{display:flex;align-items:center;gap:6px;margin:5px 0 0;font-size:11px;font-weight:700;color:var(--faint)}
.ud-chips{display:flex;flex-wrap:wrap;gap:6px}
.ud-track{display:flex;padding:16px 0 6px}
.ud-step{flex:1;position:relative;text-align:center;min-width:0}
.ud-step::before{content:"";position:absolute;top:13px;left:-50%;width:100%;height:3px;background:#E5E7EB;border-radius:2px}
.ud-step:first-child::before{display:none}
.ud-step.is-done::before,.ud-step.is-now::before{background:var(--gold)}
.ud-dot{position:relative;z-index:1;width:28px;height:28px;margin:0 auto 6px;border-radius:50%;display:grid;place-items:center;background:#fff;border:2px solid #E5E7EB;color:var(--faint);font-size:11px;font-weight:900}
.ud-dot .ud-ic-sm{width:13px;height:13px}
.ud-step.is-done .ud-dot{background:var(--gold);border-color:var(--gold);color:#111}
.ud-step.is-now .ud-dot{background:#fff;border-color:var(--gold);color:var(--gold-deep);box-shadow:0 0 0 5px rgba(245,169,0,.2)}
.ud-step-l{display:block;font-size:10px;font-weight:800;color:var(--faint);line-height:1.25;padding:0 2px}
.ud-step.is-done .ud-step-l,.ud-step.is-now .ud-step-l{color:var(--ink)}
.ud-items{display:grid;gap:10px;margin-top:14px}
.ud-item{background:#FAFAFB;border:1px solid var(--line);border-radius:16px;padding:12px}
.ud-item-row{display:flex;gap:12px;align-items:flex-start}
.ud-thumb{width:60px;height:60px;border-radius:12px;background:#fff;border:1px solid var(--line);overflow:hidden;flex-shrink:0}
.ud-thumb img{width:100%;height:100%;object-fit:cover}
.ud-item-info{flex:1;min-width:0}
.ud-item-info h4{margin:0;font-size:13px;line-height:1.35;font-weight:800;color:var(--ink);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ud-item-info p{margin:4px 0 0;font-size:11px;font-weight:700;color:var(--muted)}
.ud-item-side{text-align:right;flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;gap:8px}
.ud-item-total{font-size:15px;font-weight:900;color:var(--ink)}
.ud-stars{display:flex;gap:2px;color:#E5E7EB;justify-content:flex-end}
.ud-stars .on{color:var(--gold)}
.ud-review-box{margin-top:12px;padding-top:12px;border-top:1px dashed #E1E1E6}
.ud-quote{background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px 12px}
.ud-quote small{display:block;font-size:9px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;color:var(--faint);margin-bottom:4px}
.ud-quote p{margin:0;font-size:12px;font-weight:600;line-height:1.55;color:#374151}
.ud-order-foot{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-top:16px;padding-top:14px;border-top:1px solid var(--line)}
.ud-total-l{display:block;font-size:10px;font-weight:900;letter-spacing:.12em;text-transform:uppercase;color:var(--faint)}
.ud-total-v{display:block;margin-top:2px;font-size:22px;font-weight:900;color:var(--ink);letter-spacing:-.01em;line-height:1}

.ud-form{display:grid;gap:14px}
.ud-field label{display:block;margin-bottom:6px;font-size:11px;font-weight:900;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.ud-input,.ud-select,.ud-textarea{width:100%;padding:12px 14px;border-radius:12px;border:1px solid #E1E1E6;background:#FAFAFB;color:var(--ink);font-family:inherit;font-size:14px;font-weight:700;outline:none;transition:.2s}
.ud-textarea{resize:none}
.ud-input:focus,.ud-select:focus,.ud-textarea:focus{background:#fff;border-color:var(--gold);box-shadow:0 0 0 4px rgba(245,169,0,.18)}
.ud-input[readonly]{color:var(--muted);background:#F3F4F6}
.ud-input.is-bad,.ud-textarea.is-bad{border-color:#EF4444}
.ud-err{display:block;margin-top:5px;font-size:11px;font-weight:700;color:#DC2626}
.ud-sm-form{background:#fff;border:1px solid var(--gold-line);border-radius:14px;padding:14px;display:grid;gap:10px}
.ud-sm-form h4{margin:0;font-size:12px;font-weight:900;color:var(--ink)}
.ud-sm-form .ud-select,.ud-sm-form .ud-textarea{font-size:12px;padding:10px 12px}
.ud-return-form{background:var(--bad-bg);border:1px solid var(--bad-line);border-radius:16px;padding:16px;display:grid;gap:12px;margin-top:14px}
.ud-return-form h4{margin:0;font-size:14px;font-weight:900;color:var(--bad)}
.ud-return-form .ud-textarea{background:#fff;border-color:var(--bad-line);font-size:12px}
.ud-file{display:flex;align-items:center;gap:10px}
.ud-file-prev{width:38px;height:38px;border-radius:10px;overflow:hidden;border:1px solid var(--line)}
.ud-file-prev img{width:100%;height:100%;object-fit:cover}
.ud-row-end{display:flex;justify-content:flex-end;gap:8px}

.ud-cart{display:grid;gap:18px}
.ud-cart-list{display:grid;gap:10px}
.ud-cart-item{display:flex;align-items:center;gap:12px;padding:12px;border-radius:16px;background:#FAFAFB;border:1px solid var(--line)}
.ud-cart-item .ud-thumb{width:68px;height:68px}
.ud-cart-info{flex:1;min-width:0}
.ud-cart-info h4{margin:0;font-size:13px;font-weight:800;line-height:1.35;color:var(--ink);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ud-cart-info p{margin:4px 0 0;font-size:12px;font-weight:800;color:var(--gold-deep)}
.ud-cart-end{display:flex;flex-direction:column;align-items:flex-end;gap:8px;flex-shrink:0}
.ud-qty{display:inline-flex;align-items:center;height:34px;background:#fff;border:1px solid #E1E1E6;border-radius:10px;overflow:hidden}
.ud-qty button{width:34px;height:100%;border:0;background:transparent;font-size:16px;font-weight:900;color:#374151}
.ud-qty button:hover{background:var(--gold);color:#111}
.ud-qty span{min-width:32px;text-align:center;font-size:13px;font-weight:900;border-left:1px solid var(--line);border-right:1px solid var(--line);line-height:34px}
.ud-line-total{font-size:14px;font-weight:900;color:var(--ink)}
.ud-summary{background:#fff;border:1px solid var(--line);border-radius:20px;padding:18px;display:grid;gap:12px;align-self:start}
.ud-sum-row{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:700;color:var(--muted)}
.ud-sum-row.is-total{padding-top:12px;border-top:1px dashed #E1E1E6;color:var(--ink);font-size:14px;font-weight:900}
.ud-sum-row.is-total b{font-size:24px;letter-spacing:-.01em}

.ud-sec-title{display:flex;align-items:center;gap:8px;margin:6px 4px 0;font-size:14px;font-weight:900;color:var(--ink)}
.ud-ret-grid{display:grid;gap:14px}
.ud-ret{position:relative;overflow:hidden;background:#fff;border:1px solid var(--line);border-radius:20px;padding:18px 18px 18px 22px;display:flex;flex-direction:column;gap:14px;box-shadow:0 1px 2px rgba(16,24,40,.04)}
.ud-ret::before{content:"";position:absolute;left:0;top:0;bottom:0;width:5px;background:#D1D5DB}
.ud-ret.s-pending::before{background:#F59E0B}
.ud-ret.s-proc::before{background:#3B82F6}
.ud-ret.s-ok::before{background:#10B981}
.ud-ret.s-bad::before{background:#EF4444}
.ud-ret-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
.ud-ret-top p{margin:0}
.ud-ret-top .t{font-size:15px;font-weight:900;color:var(--ink)}
.ud-ret-top .s{margin-top:3px;font-size:10px;font-weight:700;color:var(--faint)}
.ud-mini-items{display:flex;flex-wrap:wrap;gap:10px}
.ud-mini{position:relative}
.ud-mini .ud-thumb{width:52px;height:52px}
.ud-mini i{position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;border-radius:50%;background:var(--ink);color:#fff;font-size:9px;font-weight:900;font-style:normal;display:grid;place-items:center;border:2px solid #fff}
.ud-reason{background:#FAFAFB;border:1px solid var(--line);border-radius:14px;padding:12px;margin-top:auto}
.ud-reason small{display:block;font-size:9px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;color:var(--faint);margin-bottom:6px}
.ud-reason p{margin:0;font-size:12px;font-weight:600;line-height:1.55;color:#374151}
.ud-bars{display:flex;gap:6px}
.ud-bars i{flex:1;height:5px;border-radius:3px;background:#E5E7EB}
.ud-bars i.on{background:#10B981}
.ud-bars i.bad{background:#EF4444}
.ud-bar-l{display:flex;justify-content:space-between;margin-top:6px;font-size:9px;font-weight:900;letter-spacing:.1em;text-transform:uppercase;color:var(--faint)}
.ud-cancel{background:#fff;border:1px solid var(--line);border-radius:18px;padding:16px;opacity:.9;transition:.2s}
.ud-cancel:hover{opacity:1}
.ud-faces{display:flex}
.ud-faces .ud-thumb{width:32px;height:32px;border-radius:50%;border:2px solid #fff;margin-left:-8px}
.ud-faces .ud-thumb:first-child{margin-left:0}
.ud-faces img{filter:grayscale(1);opacity:.75}

.ud-empty{text-align:center;padding:48px 20px;background:#fff;border:1px dashed #D9D9DF;border-radius:22px}
.ud-empty-ic{width:68px;height:68px;margin:0 auto 14px;border-radius:50%;background:var(--gold-soft);color:var(--gold-lo);display:grid;place-items:center}
.ud-empty h3{margin:0;font-size:16px;font-weight:900;color:var(--ink)}
.ud-empty p{margin:6px 0 16px;font-size:13px;font-weight:600;color:var(--muted)}

.ud-loading{position:absolute;inset:0;z-index:40;align-items:center;justify-content:center;background:rgba(245,245,247,.7);backdrop-filter:blur(2px);border-radius:22px}
.ud-spin{width:40px;height:40px;color:var(--gold);animation:ud-spin 1s linear infinite}
@keyframes ud-spin{to{transform:rotate(360deg)}}

.ud-pager{margin-top:6px}
.ud-pager nav{font-size:13px}

@media (min-width:640px){
  .ud-hero{padding:24px 26px}
  .ud-hero h1{font-size:26px}
  .ud-hero-stats{display:flex}
  .ud-card{padding:24px}
  .ud-prod{flex-basis:170px}
  .ud-tile-ic{width:50px;height:50px}
  .ud-tile span.l{font-size:12px}
  .ud-ret-grid{grid-template-columns:1fr 1fr}
  .ud-step-l{font-size:11px}
}
@media (min-width:768px){
  .ud-promo{flex-direction:row;align-items:center;justify-content:space-between;padding:32px 36px}
  .ud-promo-side{width:340px;flex-shrink:0}
  .ud-promo h3{font-size:32px}
}
@media (min-width:1024px){
  .ud{padding-top:28px}
  .ud-tabs{display:none}
  .ud-layout{flex-direction:row;align-items:flex-start;gap:24px;margin-top:22px}
  .ud-side{display:block;width:272px;flex-shrink:0}
  .ud-prods{display:grid;grid-template-columns:repeat(4,1fr);overflow:visible}
  .ud-prod{flex-basis:auto}
  .ud-cart{grid-template-columns:1fr 340px}
  .ud-summary{position:sticky;top:96px}
  .ud-order{padding:22px}
}
@media (max-width:1023px){
  .ud-btn-ghost .t{display:none}
  .ud-btn-ghost{width:42px;padding:0}
}
</style>

<div class="ud-wrap">

    {{-- ========== HERO ========== --}}
    <section class="ud-hero">
        <div class="ud-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>

        <div class="ud-hero-info">
            <p class="ud-eyebrow">{{ __('Welcome back') }}</p>
            <h1>{{ $user->name }}</h1>
            <div class="ud-hero-meta">
                <span>{!! $ic('phone', 'ud-ic-sm') !!}{{ $user->phone ? $n($user->phone) : __('Add your phone number') }}</span>
                @if(!empty($user->email))
                    <span>{!! $ic('mail', 'ud-ic-sm') !!}{{ $user->email }}</span>
                @endif
            </div>
        </div>

        <div class="ud-hero-stats">
            <div class="ud-hstat"><b>{{ $n($stats['total'] ?? 0) }}</b><span>{{ __('Orders') }}</span></div>
            <div class="ud-hstat"><b>{{ $n($stats['delivered'] ?? 0) }}</b><span>{{ __('Delivered') }}</span></div>
            <div class="ud-hstat"><b>{{ $n(count($cart)) }}</b><span>{{ __('In Cart') }}</span></div>
        </div>

        <div class="ud-hero-actions">
            <button wire:click="logout" wire:loading.attr="disabled" class="ud-btn ud-btn-ghost" aria-label="{{ __('Logout') }}">
                {!! $ic('logout') !!}<span class="t">{{ __('Logout') }}</span>
            </button>
        </div>

        @if(empty($user->address))
            <button type="button" wire:click="switchTab('profile')" class="ud-alert">
                {!! $ic('warn') !!}
                <span>{{ __('Add your delivery address to place orders') }}</span>
                {!! $ic('right', 'ud-ic-sm') !!}
            </button>
        @endif
    </section>

    {{-- ========== MOBILE / TABLET TABS ========== --}}
    <nav class="ud-tabs ud-noscroll" aria-label="{{ __('Dashboard') }}">
        @foreach($tabs as [$key, $icon, $label, $action])
            <button wire:click="{{ $action }}" class="ud-tab {{ $activeTab === $key ? 'is-on' : '' }}">
                {!! $ic($icon, 'ud-ic-sm') !!}{{ __($label) }}
                @if(($tabBadge[$key] ?? 0) > 0)<span class="ud-count {{ $key === 'returns' ? 'ud-count-dark' : '' }}">{{ $n($tabBadge[$key]) }}</span>@endif
            </button>
        @endforeach
    </nav>

    <div class="ud-layout">

        {{-- ========== DESKTOP SIDEBAR ========== --}}
        <aside class="ud-side">
            <nav class="ud-nav">
                @foreach($tabs as [$key, $icon, $label, $action])
                    <button wire:click="{{ $action }}" class="ud-nav-item {{ $activeTab === $key ? 'is-on' : '' }}">
                        {!! $ic($icon) !!}{{ __($label) }}
                        @if(($tabBadge[$key] ?? 0) > 0)<span class="ud-count {{ $key === 'returns' ? 'ud-count-dark' : '' }}">{{ $n($tabBadge[$key]) }}</span>@endif
                    </button>
                @endforeach
                <div class="ud-nav-sep"></div>
                <button wire:click="logout" wire:loading.attr="disabled" class="ud-nav-item is-danger">{!! $ic('logout') !!}{{ __('Logout') }}</button>
            </nav>
        </aside>

        {{-- ========== MAIN ========== --}}
        <main class="ud-main">

            <div class="ud-loading" style="display:none" wire:loading.flex wire:target="switchTab, filterOrders, submitReturn, updateProfile, submitReview">
                <svg class="ud-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle style="opacity:.25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path style="opacity:.8" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>

            {{-- ===== HOME ===== --}}
            @if($activeTab === 'home')
                <section class="ud-card">
                    <div class="ud-card-head">
                        <h2 class="ud-h2">{{ __('My Orders') }}</h2>
                        <button wire:click="filterOrders('all')" class="ud-link">{{ __('View All') }} {!! $ic('right', 'ud-ic-sm') !!}</button>
                    </div>

                    <div class="ud-tiles">
                        @foreach([['to_pay','card','To Pay'],['to_ship','box','To Ship'],['to_receive','truck','To Receive'],['to_review','chat','To Review'],['returns','undo','Returns & Cancels']] as [$k, $icon, $label])
                            <button wire:click="filterOrders('{{ $k }}')" class="ud-tile">
                                @if(($stats[$k] ?? 0) > 0)<span class="ud-badge {{ $k === 'returns' ? 'ud-badge-dark' : '' }}">{{ $n($stats[$k]) }}</span>@endif
                                <span class="ud-tile-ic">{!! $ic($icon, 'ud-ic-lg') !!}</span>
                                <span class="l">{{ __($label) }}</span>
                            </button>
                        @endforeach
                    </div>
                </section>

                @if(count($recommendedProducts) > 0)
                    <section class="ud-card">
                        <div class="ud-card-head">
                            <h2 class="ud-h2">{{ __('Special for You') }}</h2>
                            <a href="{{ route('products.index') }}" class="ud-link">{{ __('View More') }} {!! $ic('right', 'ud-ic-sm') !!}</a>
                        </div>

                        <div class="ud-prods ud-noscroll">
                            @foreach($recommendedProducts as $product)
                                @php
                                    $hasOffer = !empty($product->offer_price) && $product->regular_price > $product->offer_price;
                                @endphp
                                <a href="{{ route('product.details', $product->slug ?? $product->id) }}" class="ud-prod" wire:key="rec-{{ $product->id }}">
                                    <div class="ud-prod-img">
                                        <img loading="lazy" alt="" src="{{ $imgUrl($product->thumbnail ?? null) }}">
                                    </div>
                                    <h3>{{ $pick($product->name) }}</h3>
                                    <div class="ud-prod-foot">
                                        <div>
                                            @if($hasOffer)<span class="ud-price-old">{{ $tk($product->regular_price) }}</span>@endif
                                            <span class="ud-price">{{ $tk($product->offer_price ?? $product->regular_price) }}</span>
                                        </div>
                                        <span class="ud-prod-go">{!! $ic('arrow', 'ud-ic-sm') !!}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(isset($settings) && $settings->promo_banner_active)
                    @php
                        $promoBadge = $setting('promo_badge_text');
                        $promoTitle = $setting('promo_banner_title');
                        $promoSub   = $setting('promo_banner_subtitle');
                        $promoCode  = $setting('promo_code');
                    @endphp
                    <section class="ud-promo">
                        <div>
                            @if(!empty($promoBadge))
                                <span class="ud-promo-badge"><i></i>{{ $promoBadge }}</span>
                            @endif
                            <h3>{!! $promoTitle ?: __('Flat <span>৳200</span> Discount!') !!}</h3>
                            <p>{{ $promoSub ?: __('Use the promo code at checkout on gearx.com and enjoy a guaranteed discount. Limited time offer!') }}</p>
                        </div>

                        <div class="ud-promo-side">
                            @if(!empty($promoCode))
                                <div class="ud-ticket" x-data="{ copied: false }">
                                    <div class="ud-ticket-main">
                                        <small>{{ __('Your Promo Code') }}</small>
                                        <div class="ud-ticket-code">{{ $promoCode }}</div>
                                    </div>
                                    <button type="button" class="ud-ticket-copy" :class="copied ? 'is-copied' : ''"
                                        @click="navigator.clipboard && navigator.clipboard.writeText(@js($promoCode)); copied = true; setTimeout(() => copied = false, 1800)">
                                        <span x-show="!copied" style="display:contents">{!! $ic('copy') !!}{{ __('Copy') }}</span>
                                        <span x-show="copied" style="display:none">{!! $ic('check') !!}{{ __('Copied!') }}</span>
                                    </button>
                                </div>
                            @endif
                            <a href="{{ route('products.index') }}" class="ud-btn ud-btn-gold ud-btn-block" style="height:48px;font-size:14px">
                                {{ __('Shop Now') }} {!! $ic('arrow') !!}
                            </a>
                        </div>
                    </section>
                @endif
            @endif

            {{-- ===== PROFILE ===== --}}
            @if($activeTab === 'profile')
                <section class="ud-card">
                    <div class="ud-card-head" style="padding-bottom:16px;border-bottom:1px solid var(--line)">
                        <div style="display:flex;align-items:center;gap:12px">
                            <button wire:click="switchTab('home')" class="ud-back" aria-label="{{ __('Back') }}">{!! $ic('left') !!}</button>
                            <h2 class="ud-h2">{{ __('Account Settings') }}</h2>
                        </div>
                    </div>

                    <form wire:submit.prevent="updateProfile" class="ud-form">
                        <div class="ud-field">
                            <label>{{ __('Your Name') }} *</label>
                            <input type="text" wire:model="editName" class="ud-input @error('editName') is-bad @enderror" required>
                            @error('editName') <span class="ud-err">{{ $message }}</span> @enderror
                        </div>
                        <div class="ud-field">
                            <label>{{ __('Mobile Number') }} *</label>
                            <input type="tel" wire:model="editPhone" class="ud-input @error('editPhone') is-bad @enderror" required>
                            @error('editPhone') <span class="ud-err">{{ $message }}</span> @enderror
                        </div>
                        @if(!empty($user->email))
                            <div class="ud-field">
                                <label>{{ __('Email Address') }}</label>
                                <input type="email" value="{{ $user->email }}" class="ud-input" readonly>
                            </div>
                        @endif
                        <div class="ud-field">
                            <label>{{ __('Delivery Address (used for auto-fill)') }} *</label>
                            <textarea wire:model="editAddress" rows="3" class="ud-textarea @error('editAddress') is-bad @enderror" required></textarea>
                            @error('editAddress') <span class="ud-err">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" wire:loading.attr="disabled" class="ud-btn ud-btn-gold ud-btn-block" style="height:48px;font-size:14px">
                            {{ __('Save Changes') }}
                        </button>
                    </form>
                </section>
            @endif

            {{-- ===== ORDERS ===== --}}
            @if($activeTab === 'orders')
                <div class="ud-page-head">
                    <button wire:click="switchTab('home')" class="ud-back" aria-label="{{ __('Back') }}">{!! $ic('left') !!}</button>
                    <h2>{{ __($filterTitles[$orderFilter] ?? 'All Orders') }}</h2>
                </div>

                @if(count($orders) > 0)
                    <div class="ud-orders">
                        @foreach($orders as $order)
                            @php
                                $st    = $order->status;
                                $isBad = in_array($st, ['cancelled', 'returned', 'refunded', 'pickup_cancelled']);
                                $step  = $st === 'delivered' ? 4 : (in_array($st, ['shipped','assigned_for_pickup','picked_up','in_transit','sorting','out_for_delivery']) ? 3 : ($st === 'processing' ? 2 : 1));
                                $chip  = $st === 'delivered' ? 'ok' : ($isBad ? 'bad' : 'gold');
                                $isCod = $order->payment_method === 'COD';
                            @endphp
                            <article wire:key="order-card-{{ $order->id }}" class="ud-order" x-data="{ showReturn: false }">

                                <div class="ud-order-head">
                                    <div>
                                        <h3 class="ud-order-no">{{ __('Order') }} #{{ $order->order_number }}</h3>
                                        <p class="ud-order-date">{!! $ic('clock', 'ud-ic-sm') !!}{{ $dt($order->date) }}</p>
                                    </div>
                                    <div class="ud-chips">
                                        <span class="ud-chip ud-chip-{{ $chip }}">{{ $sl($st) }}</span>
                                        <span class="ud-chip ud-chip-gray">{{ $isCod ? __('Cash on Delivery') : $order->payment_method }}</span>
                                        <span class="ud-chip {{ $order->payment_status === 'paid' ? 'ud-chip-ok' : 'ud-chip-warn' }}">{{ $sl($order->payment_status) }}</span>
                                    </div>
                                </div>

                                @unless($isBad)
                                    <div class="ud-track" aria-label="{{ __('Order progress') }}">
                                        @foreach(['Order Placed', 'Processing', 'On the Way', 'Delivered'] as $i => $lbl)
                                            @php
                                                $pos  = $i + 1;
                                                $done = $pos < $step || $step === 4;
                                                $now  = $pos === $step && $step < 4;
                                            @endphp
                                            <div class="ud-step {{ $done ? 'is-done' : '' }} {{ $now ? 'is-now' : '' }}">
                                                <span class="ud-dot">@if($done){!! $ic('check', 'ud-ic-sm') !!}@else{{ $n($pos) }}@endif</span>
                                                <span class="ud-step-l">{{ __($lbl) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endunless

                                <div class="ud-items">
                                    @foreach($order->items as $item)
                                        <div wire:key="order-item-{{ $order->id }}-{{ $item->product_id }}" class="ud-item" x-data="{ showReview: false }">
                                            <div class="ud-item-row">
                                                <div class="ud-thumb"><img src="{{ $imgUrl($item->image) }}" alt="" loading="lazy"></div>

                                                <div class="ud-item-info">
                                                    <h4>{{ $item->name }}</h4>
                                                    <p>{{ $tk($item->price) }} × {{ $n($item->qty) }}</p>
                                                </div>

                                                <div class="ud-item-side">
                                                    <span class="ud-item-total">{{ $tk($item->price * $item->qty) }}</span>

                                                    @if($order->status === 'delivered')
                                                        @if($item->has_reviewed)
                                                            <div>
                                                                <div class="ud-stars">
                                                                    @for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $item->review_rating ? 'on' : '' }}">{!! $star !!}</span>@endfor
                                                                </div>
                                                                <span class="ud-chip {{ $item->review_status === 'Published' ? 'ud-chip-ok' : 'ud-chip-warn' }}" style="margin-top:6px">{{ __($item->review_status) }}</span>
                                                            </div>
                                                        @else
                                                            <button type="button" @click="showReview = !showReview" class="ud-btn ud-btn-dark ud-btn-sm">
                                                                {!! $ic('chat', 'ud-ic-sm') !!}{{ __('Write a Review') }}
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>

                                            @if($item->has_reviewed)
                                                <div class="ud-review-box">
                                                    <div class="ud-quote">
                                                        <small>{{ __('Your Review') }}</small>
                                                        <p>"{{ $item->review_comment }}"</p>
                                                    </div>
                                                </div>
                                            @else
                                                <div x-show="showReview" x-transition style="display:none" class="ud-review-box">
                                                    <form wire:submit.prevent="submitReview({{ $item->product_id }})" class="ud-sm-form">
                                                        <h4>{{ __('Review this product') }}</h4>

                                                        <select wire:model="rating" class="ud-select">
                                                            <option value="5">⭐⭐⭐⭐⭐ {{ __('Excellent') }} ({{ $n('5/5') }})</option>
                                                            <option value="4">⭐⭐⭐⭐ {{ __('Good') }} ({{ $n('4/5') }})</option>
                                                            <option value="3">⭐⭐⭐ {{ __('Average') }} ({{ $n('3/5') }})</option>
                                                            <option value="2">⭐⭐ {{ __('Poor') }} ({{ $n('2/5') }})</option>
                                                            <option value="1">⭐ {{ __('Very Poor') }} ({{ $n('1/5') }})</option>
                                                        </select>

                                                        <div>
                                                            <textarea wire:model="comment" rows="2" placeholder="{{ __('How was the product? (at least 5 characters)...') }}" class="ud-textarea @error('comment') is-bad @enderror"></textarea>
                                                            @error('comment') <span class="ud-err">{{ $message }}</span> @enderror
                                                        </div>

                                                        <div x-data="{ photoPreview: null }">
                                                            <input type="file" style="display:none" wire:model="reviewImage" x-ref="reviewPhoto" accept="image/*"
                                                                x-on:change="const f = $refs.reviewPhoto.files[0]; if (f) { const r = new FileReader(); r.onload = (e) => { photoPreview = e.target.result }; r.readAsDataURL(f) }">
                                                            <div class="ud-file">
                                                                <button type="button" x-on:click="$refs.reviewPhoto.click()" class="ud-btn ud-btn-outline ud-btn-sm">
                                                                    {!! $ic('upload', 'ud-ic-sm') !!}{{ __('Add Photo (optional)') }}
                                                                </button>
                                                                <div x-show="photoPreview" style="display:none" class="ud-file-prev"><img x-bind:src="photoPreview" alt=""></div>
                                                            </div>
                                                            @error('reviewImage') <span class="ud-err">{{ $message }}</span> @enderror
                                                        </div>

                                                        <div class="ud-row-end">
                                                            <button type="button" @click="showReview = false" class="ud-btn ud-btn-outline ud-btn-sm">{{ __('Cancel') }}</button>
                                                            <button type="submit" wire:loading.attr="disabled" class="ud-btn ud-btn-gold ud-btn-sm">
                                                                <span wire:loading.remove wire:target="submitReview">{{ __('Submit') }}</span>
                                                                <span wire:loading wire:target="submitReview">{{ __('Processing...') }}</span>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="ud-order-foot">
                                    <div>
                                        <span class="ud-total-l">{{ __('Total Payment') }}</span>
                                        <span class="ud-total-v">{{ $tk($order->total) }}</span>
                                    </div>

                                    @if($order->status === 'delivered')
                                        @if($order->is_returnable)
                                            <button type="button" @click="showReturn = !showReturn" class="ud-btn ud-btn-danger">
                                                {!! $ic('return', 'ud-ic-sm') !!}{{ __('Request Return (7 days)') }}
                                            </button>
                                        @elseif($order->has_return_request)
                                            <span class="ud-chip ud-chip-gold">{{ __('Return request pending') }}</span>
                                        @else
                                            <span class="ud-chip ud-chip-gray">{{ __('Return window closed') }}</span>
                                        @endif
                                    @endif
                                </div>

                                @if($order->status === 'delivered' && $order->is_returnable)
                                    <div x-show="showReturn" x-transition style="display:none">
                                        <form wire:submit.prevent="submitReturn('{{ $order->id }}')" class="ud-return-form">
                                            <h4>{{ __('Fill out the return form') }}</h4>

                                            <div>
                                                <textarea wire:model="returnReason" rows="3" placeholder="{{ __('Explain why you want to return (at least 10 characters)...') }}" class="ud-textarea @error('returnReason') is-bad @enderror"></textarea>
                                                @error('returnReason') <span class="ud-err">{{ $message }}</span> @enderror
                                            </div>

                                            <div x-data="{ photoPreview: null }">
                                                <input type="file" style="display:none" wire:model="returnImage" x-ref="photo" accept="image/*"
                                                    x-on:change="const f = $refs.photo.files[0]; if (f) { const r = new FileReader(); r.onload = (e) => { photoPreview = e.target.result }; r.readAsDataURL(f) }">
                                                <div class="ud-file">
                                                    <button type="button" x-on:click="$refs.photo.click()" class="ud-btn ud-btn-danger ud-btn-sm">
                                                        {!! $ic('upload', 'ud-ic-sm') !!}{{ __('Select Photo') }}
                                                    </button>
                                                    <div x-show="photoPreview" style="display:none" class="ud-file-prev"><img x-bind:src="photoPreview" alt=""></div>
                                                </div>
                                                @error('returnImage') <span class="ud-err">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="ud-row-end">
                                                <button type="button" @click="showReturn = false" class="ud-btn ud-btn-outline ud-btn-sm">{{ __('Cancel') }}</button>
                                                <button type="submit" wire:loading.attr="disabled" class="ud-btn ud-btn-danger-solid ud-btn-sm">
                                                    <span wire:loading.remove wire:target="submitReturn">{{ __('Submit') }}</span>
                                                    <span wire:loading wire:target="submitReturn">{{ __('Processing...') }}</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    @if(method_exists($paginatedOrders, 'hasPages') && $paginatedOrders->hasPages())
                        <div class="ud-pager">{{ $paginatedOrders->links() }}</div>
                    @endif
                @else
                    <div class="ud-empty">
                        <div class="ud-empty-ic">{!! $ic('bag', 'ud-ic-lg') !!}</div>
                        <h3>{{ __('No orders found') }}</h3>
                        <p>{{ __('Your order history is currently empty.') }}</p>
                        <a href="{{ route('products.index') }}" class="ud-btn ud-btn-gold">{{ __('Start Shopping') }} {!! $ic('arrow', 'ud-ic-sm') !!}</a>
                    </div>
                @endif
            @endif

            {{-- ===== CART ===== --}}
            @if($activeTab === 'cart')
                <div class="ud-page-head">
                    <button wire:click="switchTab('home')" class="ud-back" aria-label="{{ __('Back') }}">{!! $ic('left') !!}</button>
                    <h2>{{ __('My Cart') }}</h2>
                </div>

                @if(count($cart) > 0)
                    @php $totalPrice = $cart->sum('total'); @endphp
                    <div class="ud-cart">
                        <div class="ud-card" style="padding:14px">
                            <div class="ud-cart-list">
                                @foreach($cart as $item)
                                    <div class="ud-cart-item" wire:key="cart-{{ $item->cart_id }}">
                                        <div class="ud-thumb"><img src="{{ $imgUrl($item->image) }}" alt="" loading="lazy"></div>
                                        <div class="ud-cart-info">
                                            <h4>{{ $item->name }}</h4>
                                            <p>{{ $tk($item->price) }}</p>
                                        </div>
                                        <div class="ud-cart-end">
                                            <div class="ud-qty">
                                                <button type="button" wire:click="decrementQuantity({{ $item->cart_id }})" aria-label="{{ __('Decrease quantity') }}">−</button>
                                                <span>{{ $n($item->quantity) }}</span>
                                                <button type="button" wire:click="incrementQuantity({{ $item->cart_id }})" aria-label="{{ __('Increase quantity') }}">+</button>
                                            </div>
                                            <span class="ud-line-total">{{ $tk($item->total) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="ud-summary">
                            <h3 class="ud-h2">{{ __('Order Summary') }}</h3>
                            <div class="ud-sum-row"><span>{{ __('Subtotal') }} ({{ $n(count($cart)) }} {{ __('items') }})</span><span>{{ $tk($totalPrice) }}</span></div>
                            <div class="ud-sum-row"><span>{{ __('Delivery Charge') }}</span><span>{{ __('Calculated at checkout') }}</span></div>
                            <div class="ud-sum-row is-total"><span>{{ __('Total') }}</span><b>{{ $tk($totalPrice) }}</b></div>
                            <a href="{{ route('checkout') }}" class="ud-btn ud-btn-gold ud-btn-block" style="height:48px;font-size:14px">
                                {{ __('Proceed to Checkout') }} {!! $ic('arrow', 'ud-ic-sm') !!}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="ud-empty">
                        <div class="ud-empty-ic">{!! $ic('cart', 'ud-ic-lg') !!}</div>
                        <h3>{{ __('Your cart is empty') }}</h3>
                        <p>{{ __('Add some products to get started') }}</p>
                        <a href="{{ route('products.index') }}" class="ud-btn ud-btn-gold">{{ __('Start Shopping') }} {!! $ic('arrow', 'ud-ic-sm') !!}</a>
                    </div>
                @endif
            @endif

            {{-- ===== RETURNS & CANCELS ===== --}}
            @if($activeTab === 'returns')
                <div class="ud-page-head">
                    <button wire:click="switchTab('home')" class="ud-back" aria-label="{{ __('Back') }}">{!! $ic('left') !!}</button>
                    <h2>{{ __('Returns & Cancellation History') }}</h2>
                </div>

                @if(count($returns) > 0 || count($cancelledOrders) > 0)

                    @if(count($returns) > 0)
                        <h3 class="ud-sec-title"><span style="color:var(--gold-lo)">{!! $ic('return') !!}</span>{{ __('Your Return Requests') }}</h3>
                        <div class="ud-ret-grid">
                            @foreach($returns as $returnItem)
                                @php
                                    $rs = $returnItem->status;
                                    $cls = $rs === 'pending' ? 's-pending' : (in_array($rs, ['approved','returning','returned']) ? 's-proc' : ($rs === 'refunded' ? 's-ok' : ($rs === 'rejected' ? 's-bad' : '')));
                                @endphp
                                <article class="ud-ret {{ $cls }}" wire:key="return-{{ $returnItem->id }}">
                                    <div class="ud-ret-top">
                                        <div>
                                            <p class="t">{{ __('Order') }}: #{{ $returnItem->order_number }}</p>
                                            <p class="s">{{ __('Requested on') }}: {{ $dt($returnItem->created_at, 'd M, Y - h:i A') }}</p>
                                        </div>
                                        @if($rs === 'pending')
                                            <span class="ud-chip ud-chip-warn">{{ __('Pending') }}</span>
                                        @elseif(in_array($rs, ['approved','returning','returned']))
                                            <span class="ud-chip ud-chip-info">{{ __('Refund Processing') }}</span>
                                        @elseif($rs === 'refunded')
                                            <span class="ud-chip ud-chip-ok">{{ __('Refunded') }}</span>
                                        @elseif($rs === 'rejected')
                                            <span class="ud-chip ud-chip-bad">{{ __('Rejected') }}</span>
                                        @else
                                            <span class="ud-chip ud-chip-gray">{{ $sl($rs) }}</span>
                                        @endif
                                    </div>

                                    @if($returnItem->order && $returnItem->order->items)
                                        <div class="ud-mini-items">
                                            @foreach($returnItem->order->items as $item)
                                                <div class="ud-mini">
                                                    <div class="ud-thumb"><img src="{{ $imgUrl($item->image) }}" alt="" loading="lazy"></div>
                                                    <i>{{ $n($item->qty) }}</i>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="ud-reason">
                                        <small>{{ __('Return Reason & Details') }}</small>
                                        <p>{{ $returnItem->reason }}</p>
                                        @if($returnItem->image_path)
                                            <a href="{{ $imgUrl($returnItem->image_path) }}" target="_blank" rel="noopener" class="ud-btn ud-btn-outline ud-btn-sm" style="margin-top:10px">
                                                {!! $ic('eye', 'ud-ic-sm') !!}{{ __('View Attachment') }}
                                            </a>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="ud-bars">
                                            <i class="{{ in_array($rs, ['pending','approved','returning','returned','refunded']) ? 'on' : '' }}"></i>
                                            <i class="{{ in_array($rs, ['approved','returning','returned','refunded']) ? 'on' : '' }}"></i>
                                            <i class="{{ $rs === 'refunded' ? 'on' : ($rs === 'rejected' ? 'bad' : '') }}"></i>
                                        </div>
                                        <div class="ud-bar-l">
                                            <span>{{ __('Requested') }}</span>
                                            <span>{{ __('Processing') }}</span>
                                            <span style="{{ $rs === 'rejected' ? 'color:#DC2626' : ($rs === 'refunded' ? 'color:#059669' : '') }}">{{ $rs === 'rejected' ? __('Rejected') : __('Refunded') }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if(count($cancelledOrders) > 0)
                        <h3 class="ud-sec-title" style="margin-top:14px"><span style="color:#DC2626">{!! $ic('x') !!}</span>{{ __('Cancelled Orders') }}</h3>
                        <div class="ud-ret-grid">
                            @foreach($cancelledOrders as $order)
                                <article class="ud-cancel" wire:key="cancel-{{ $order->id }}">
                                    <div class="ud-ret-top">
                                        <div>
                                            <p class="t">#{{ $order->order_number }}</p>
                                            <p class="s">{{ __('Order date') }}: {{ $dt($order->date) }}</p>
                                        </div>
                                        <span class="ud-chip ud-chip-bad">{{ $sl($order->status) }}</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--line)">
                                        <div class="ud-faces">
                                            @foreach($order->items->take(3) as $item)
                                                <div class="ud-thumb"><img src="{{ $imgUrl($item->image) }}" alt="" loading="lazy"></div>
                                            @endforeach
                                        </div>
                                        <span style="margin-left:auto;font-size:14px;font-weight:900;color:#DC2626;text-decoration:line-through">{{ $tk($order->total) }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                @else
                    <div class="ud-empty">
                        <div class="ud-empty-ic">{!! $ic('return', 'ud-ic-lg') !!}</div>
                        <h3>{{ __('No history yet') }}</h3>
                        <p>{{ __('You have no returned or cancelled orders.') }}</p>
                    </div>
                @endif
            @endif

        </main>
    </div>
</div>