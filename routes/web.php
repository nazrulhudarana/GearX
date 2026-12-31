<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use App\Livewire\HomePage;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;
use App\Livewire\ShopPage;
use App\Livewire\AboutPage;
use App\Livewire\ContactPage;
use App\Livewire\ProductDetails;
use App\Livewire\PrivacyPolicy;
use App\Livewire\RefundPolicy;
use App\Livewire\SearchPage;
use App\Livewire\CategoryPage;
use App\Livewire\BrandPage;
use App\Livewire\TrendingProducts;
use App\Livewire\NewArrivals;
use App\Livewire\HotDeals;
use App\Livewire\FreeDeliveryProducts;
use App\Livewire\AuthPage;
use App\Livewire\UserDashboard;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\WebsiteSettings;
use App\Http\Controllers\BkashController;
use App\Livewire\DeliveryRules;
use App\Livewire\TermsConditions;
use App\Livewire\CartPage;
use App\Livewire\Admin\Pos\PosManager;
use App\Http\Controllers\Admin\StockStatementController;
use App\Http\Middleware\AdminMiddleware;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;

// ==========================================
// Language Switcher Route (GearX)
// ==========================================
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        Session::put('locale', $locale);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/', HomePage::class)->name('home');
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/order-success/{orderId}', OrderSuccess::class)->name('order.success');
Route::get('/shop', ShopPage::class)->name('products.index');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/product/{slug}', ProductDetails::class)->name('product.details');

// Landing Page Frontend Route
Route::get('/offer/{slug}', \App\Livewire\Frontend\LandingPage::class)->name('landing.page');

Route::get('/privacy-policy', PrivacyPolicy::class)->name('privacy');
Route::get('/refund-policy', RefundPolicy::class)->name('refund');
Route::get('/delivery-rules', DeliveryRules::class)->name('delivery.rules');
Route::get('/terms-and-conditions', TermsConditions::class)->name('terms');
Route::get('/search', SearchPage::class)->name('products.search');
Route::get('/search-suggest', \App\Http\Controllers\SearchSuggestController::class)->name('products.suggest');
// old category link (renamed): send visitors and Google to the new one
Route::permanentRedirect('/category/cartridge-system', '/category/pre-filled-cartridge');
Route::get('/category/{slug}', CategoryPage::class)->name('category.show');
Route::get('/brand/{slug}', BrandPage::class)->name('brand.show');
Route::get('/trending-products', TrendingProducts::class)->name('products.trending');
Route::get('/new-arrivals', NewArrivals::class)->name('products.new_arrivals');
Route::get('/hot-deals', HotDeals::class)->name('products.hot_deals');
Route::get('/cart', CartPage::class)->name('cart.index');
Route::get('/free-delivery', FreeDeliveryProducts::class)->name('products.free_delivery');

// Order Tracking Public Route
Route::get('/track-order', \App\Livewire\OrderTrack::class)->name('track.order');

// Developer Profile
Route::get('/developer', function () {
    return view('livewire.frontend.developer-profile');
})->name('developer.profile');

// Customer Account & Dashboard Routes
Route::get('/account', AuthPage::class)->name('account');
Route::get('/my-account', UserDashboard::class)->name('user.dashboard')->middleware('auth');

// Separate Admin Login Route
Route::get('/admin/login', \App\Livewire\Admin\Auth\AdminLogin::class)->name('admin.login');

// Global Logout Route
Route::match(['get', 'post'], '/logout', function () {
    $isAdmin = Auth::check() && Auth::user()->is_admin;

    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    session()->flash('success', 'আপনি সফলভাবে লগআউট হয়েছেন।');

    if ($isAdmin) {
        return redirect()->route('admin.login');
    }

    return redirect()->route('home');
})->name('logout');

// Login Route Redirector
Route::get('/login', function () {
    if (Auth::check()) {
        return Auth::user()->is_admin ? redirect()->route('admin.dashboard') : redirect()->route('user.dashboard');
    }
    return redirect()->route('account');
})->name('login');

// bKash Callback & Create Routes
Route::match(['get', 'post'], '/bkash/create', [BkashController::class, 'createPayment'])->name('bkash.create');
Route::get('/bkash/callback', [BkashController::class, 'callback'])->name('bkash.callback');

// Admin Panel Routes
Route::prefix('admin')->middleware(['auth', AdminMiddleware::class])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard')->middleware('permission:view dashboard');
    Route::get('/profile', \App\Livewire\Admin\Auth\AdminProfile::class)->name('admin.profile');
    Route::get('/website-settings', WebsiteSettings::class)->name('admin.website.settings')->middleware('permission:manage website settings');
    Route::get('/finance', \App\Livewire\Admin\FinanceDashboard::class)->name('admin.finance.index')->middleware('permission:manage finance');

    Route::middleware(['permission:manage products'])->group(function () {
        Route::get('/products', App\Livewire\Admin\Products\Index::class)->name('admin.products.index');
        Route::get('/products/create', App\Livewire\Admin\Products\Create::class)->name('admin.products.create');
        Route::get('/products/bulk-import', App\Livewire\Admin\Products\BulkImport::class)->name('admin.products.bulk-import');
        Route::get('/products/{product}/edit', App\Livewire\Admin\Products\Edit::class)->name('admin.products.edit');
        Route::get('/products/{product}/view', App\Livewire\Admin\Products\Show::class)->name('admin.products.view');
        Route::get('/products/barcode-print/{productId?}', \App\Livewire\Admin\Products\BarcodePrint::class)->name('admin.products.barcode');
    });

    Route::get('/categories', App\Livewire\Admin\Categories\Index::class)->name('admin.categories.index')->middleware('permission:manage categories');
    Route::get('/brands', \App\Livewire\Admin\Brands\Index::class)->name('admin.brands.index')->middleware('permission:manage categories');
    Route::get('/reviews', \App\Livewire\Admin\Products\ProductReviews::class)->name('admin.reviews.index')->middleware('permission:manage reviews');

    Route::get('/inventory', \App\Livewire\Admin\Inventory\InventoryIndex::class)->name('admin.inventory.index')->middleware('permission:manage inventory');
    Route::get('/inventory/statement', [StockStatementController::class, 'show'])
        ->name('admin.inventory.statement')
        ->middleware(['permission:manage inventory']);

    Route::get('/orders', \App\Livewire\Admin\Orders\OrderIndex::class)->name('admin.orders.index')->middleware('permission:manage orders');
    Route::get('/orders/parser', \App\Livewire\Admin\Orders\OrderParser::class)->name('admin.orders.parser')->middleware('permission:use smart order parser');
    Route::get('/orders/abandoned', \App\Livewire\Admin\Orders\AbandonedCheckout::class)->name('admin.orders.abandoned')->middleware('permission:manage abandoned checkouts');
    Route::get('/orders/returns', \App\Livewire\Admin\Orders\ReturnRequests::class)->name('admin.orders.returns')->middleware('permission:manage return requests');
    Route::get('/orders/{id}', \App\Livewire\Admin\Orders\OrderShow::class)->name('admin.orders.show')->middleware('permission:manage orders');

    // Live Order Notification Checker Route for Admin PWA
    Route::get('/api/latest-order-check', function () {
        $latestOrder = \App\Models\Order::latest('id')->first();
        if (!$latestOrder) {
            return response()->json(['has_order' => false]);
        }
        return response()->json([
            'has_order' => true,
            'id' => $latestOrder->id,
            'order_number' => $latestOrder->order_number ?? ('#' . $latestOrder->id),
            'customer_name' => $latestOrder->customer_name ?? $latestOrder->name ?? 'Customer',
            'total' => number_format($latestOrder->total_amount ?? $latestOrder->grand_total ?? $latestOrder->total ?? 0),
            'url' => route('admin.orders.show', $latestOrder->id),
        ]);
    })->name('admin.latest.order.check');

    Route::get('/customers', \App\Livewire\Admin\Customers\CustomerIndex::class)->name('admin.customers.index')->middleware('permission:manage customers');
    Route::get('/customers/fraud-checker', \App\Livewire\Admin\Customers\FraudChecker::class)->name('admin.customers.fraud')->middleware('permission:use fraud checker');

    Route::get('/pos', PosManager::class)->name('admin.pos')->middleware('permission:manage pos');

    Route::get('/settings/courier-api', \App\Livewire\Admin\Settings\CourierApiSetup::class)->name('admin.settings.courier_api')->middleware('permission:manage courier api');
    Route::get('/settings/pixels', \App\Livewire\Admin\Settings\PixelSettings::class)->name('admin.settings.pixels')->middleware('permission:manage pixels');
    Route::get('/settings/payment-gateways', \App\Livewire\Admin\Settings\PaymentGateways::class)->name('admin.settings.payment_gateways')->middleware('permission:manage payment gateways');

    Route::middleware(['permission:manage landing pages'])->group(function () {
        Route::get('/landing-pages', \App\Livewire\Admin\LandingPages\Index::class)->name('admin.landing_pages.index');
        Route::get('/landing-pages/create', \App\Livewire\Admin\LandingPages\Create::class)->name('admin.landing_pages.create');
        Route::get('/landing-pages/edit/{id}', \App\Livewire\Admin\LandingPages\Edit::class)->name('admin.landing_pages.edit');
    });

    Route::middleware(['permission:manage coupons'])->group(function () {
        Route::get('/coupons', \App\Livewire\Admin\Coupons\Index::class)->name('admin.coupons.index');
        Route::get('/coupons/create', \App\Livewire\Admin\Coupons\Create::class)->name('admin.coupons.create');
        Route::get('/coupons/edit/{id}', \App\Livewire\Admin\Coupons\Edit::class)->name('admin.coupons.edit');
    });

    Route::middleware(['role:Super Admin'])->group(function () {
        Route::get('/roles', \App\Livewire\Admin\RoleManagement::class)->name('admin.roles');
        Route::get('/staffs', \App\Livewire\Admin\StaffManagement::class)->name('admin.staffs');
    });
});

// Dynamic XML Sitemap (Active Products, Categories & Brands)
Route::get('/sitemap.xml', function () {
    $products = Product::where('is_active', true)
        ->select('id', 'slug', 'name', 'thumbnail', 'updated_at')
        ->latest('updated_at')
        ->get();

    $categories = Category::where('is_active', true)
        ->select('id', 'slug', 'name', 'image', 'updated_at')
        ->get();

    $brands = class_exists(Brand::class)
        ? Brand::where('is_active', true)->select('id', 'slug', 'name', 'logo', 'updated_at')->get()
        : collect();

    return response()
        ->view('sitemap', compact('products', 'categories', 'brands'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap.xml');

// Google Merchant Center Dynamic Product Feed Route
Route::get('/google-merchant-feed.xml', function () {
    $products = Product::with(['category', 'images', 'brandRelation'])
        ->where('is_active', true)
        ->latest()
        ->get();

    return response()
        ->view('feeds.google-merchant', compact('products'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('google.merchant.feed');