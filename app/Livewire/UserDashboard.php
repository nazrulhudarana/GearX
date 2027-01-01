<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Review;
use App\Models\Product;
use App\Models\Setting;
use App\Models\AdminNotification;

class UserDashboard extends Component
{
    use WithFileUploads, WithPagination;

    public $activeTab = 'home';
    public $orderFilter = 'all';

    public $editName;
    public $editPhone;
    public $editAddress;

    public $reviewProductId;
    public $rating = 5;
    public $comment;
    public $reviewImage;

    public $returnReason;
    public $returnImage;

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->to(route('account'));
        }
        $user = Auth::user();
        $this->editName = $user->name;
        $this->editPhone = $user->phone;
        $this->editAddress = $user->address;
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->orderFilter = 'all';
        $this->resetPage();
    }

    public function filterOrders($status)
    {
        if ($status === 'returns') {
            $this->activeTab = 'returns';
        } else {
            $this->activeTab = 'orders';
        }
        $this->orderFilter = $status;
        $this->resetPage();
    }

    public function updateProfile()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editPhone' => 'required|string|max:20',
            'editAddress' => 'required|string|min:10',
        ], [
            'editName.required' => __('Please enter your name.'),
            'editPhone.required' => __('Please enter your mobile number.'),
            'editAddress.required' => __('Please enter your delivery address.'),
            'editAddress.min' => __('Address must be at least 10 characters.')
        ]);

        try {
            $user = Auth::user();
            $user->update([
                'name' => $this->editName,
                'phone' => $this->editPhone,
                'address' => $this->editAddress,
            ]);

            $this->dispatch('swal:alert', [
                'icon' => 'success',
                'title' => __('Update successful!'),
                'text' => __('Your account and delivery information has been saved.')
            ]);
        } catch (\Exception $e) {
            $this->dispatch('swal:alert', [
                'icon' => 'error',
                'title' => __('Failed!'),
                'text' => __('Could not update your information. Please try again.')
            ]);
        }
    }

    public function incrementQuantity($cartId)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('id', $cartId)->first();
        if ($cartItem) {
            $cartItem->increment('quantity');
            $this->dispatch('cart-updated');
        }
    }

    public function decrementQuantity($cartId)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('id', $cartId)->first();
        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
            } else {
                $cartItem->delete();
            }
            $this->dispatch('cart-updated');
        }
    }

    public function submitReview($productId)
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
            'reviewImage' => 'nullable|image|max:2048'
        ], [
            'comment.required' => __('Please write your feedback.'),
            'comment.min' => __('Your feedback must be at least 5 characters.'),
            'reviewImage.image' => __('The file must be an image.'),
        ]);

        if (Review::where('user_id', Auth::id())->where('product_id', $productId)->exists()) {
            $this->dispatch('swal:alert', ['icon' => 'warning', 'title' => __('Oops!'), 'text' => __('You have already reviewed this product.')]);
            return;
        }

        $imagePath = null;
        if ($this->reviewImage) {
            $imagePath = $this->reviewImage->store('reviews', 'public');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'image_path' => $imagePath,
            'is_approved' => false
        ]);

        AdminNotification::create([
            'type' => 'review',
            'title' => 'নতুন রিভিউ জমা হয়েছে',
            'message' => 'একটি প্রোডাক্টে নতুন ' . $this->rating . '-Star রিভিউ এসেছে। রিভিউটি অ্যাপ্রুভ করুন।',
            'link' => route('admin.reviews.index')
        ]);

        $this->reset(['rating', 'comment', 'reviewImage']);
        $this->dispatch('swal:alert', [
            'icon' => 'success',
            'title' => __('Thank you!'),
            'text' => __('Review submitted! It will appear after admin approval.')
        ]);
    }

    public function submitReturn($orderId)
    {
        $this->validate([
            'returnReason' => 'required|string|min:10',
            'returnImage' => 'required|image|max:2048'
        ], [
            'returnReason.required' => __('Please describe the reason for the return.'),
            'returnReason.min' => __('The reason must be at least 10 characters.'),
            'returnImage.required' => __('Please attach a clear photo of the product.'),
            'returnImage.image' => __('The file must be an image.'),
            'returnImage.max' => __('Image size must not exceed 2 MB.')
        ]);

        try {
            $order = Order::where('user_id', Auth::id())
                ->where(function ($q) use ($orderId) {
                    $q->where('id', $orderId)->orWhere('order_number', $orderId);
                })
                ->first();

            if ($order) {
                if (DB::table('returns')->where('order_id', $order->id)->exists()) {
                    $this->dispatch('swal:alert', ['icon' => 'warning', 'title' => __('Already Requested'), 'text' => __('A return request has already been made for this order.')]);
                    return;
                }

                $imagePath = $this->returnImage->store('returns', 'public');

                DB::table('returns')->insert([
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'reason' => $this->returnReason,
                    'image_path' => $imagePath,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                AdminNotification::create([
                    'type' => 'return',
                    'title' => 'নতুন রিটার্ন রিকোয়েস্ট',
                    'message' => 'অর্ডার #' . $order->order_number . ' এর জন্য একটি রিটার্ন রিকোয়েস্ট এসেছে।',
                    'link' => route('admin.orders.returns')
                ]);

                $this->reset(['returnReason', 'returnImage']);

                $this->dispatch('swal:alert', [
                    'icon' => 'success',
                    'title' => __('Request submitted!'),
                    'text' => __('Your return request was submitted successfully. Check its status in the list below.')
                ]);

                $this->activeTab = 'returns';
            }
        } catch (\Exception $e) {
            $this->dispatch('swal:alert', ['icon' => 'error', 'title' => __('Server error!'), 'text' => __('Something went wrong, please try again!')]);
        }
    }

    protected function resolveImageUrl($path): string
    {
        if (is_array($path)) {
            $path = $path[0] ?? null;
        }
        if (!is_string($path) || trim($path) === '') {
            return asset('images/placeholder.png');
        }
        $path = trim($path);
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return asset('storage/' . ltrim(preg_replace('#^(public/|storage/)+#i', '', $path), '/'));
    }

    public function getRealOrders()
    {
        $userId = Auth::id();
        $userReviews = Review::where('user_id', $userId)->get()->keyBy('product_id');
        $returnedOrderIds = DB::table('returns')->where('user_id', $userId)->pluck('order_id')->all();

        return Order::where('user_id', $userId)
            ->with(['items.product'])
            ->latest()
            ->paginate(10)
            ->through(function ($order) use ($userReviews, $returnedOrderIds) {
                $isWithin7Days = $order->updated_at->diffInDays(now()) <= 7;
                $hasReturnRequest = in_array($order->id, $returnedOrderIds);

                return (object)[
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'date' => $order->created_at->format('Y-m-d'),
                    'updated_at' => $order->updated_at,
                    'total' => $order->total_amount,
                    'status' => $order->status,
                    'shipping_cost' => $order->shipping_cost,
                    'payment_method' => strtoupper($order->payment_method),
                    'payment_status' => strtolower($order->payment_status),
                    'is_returnable' => $order->status === 'delivered' && $isWithin7Days && !$hasReturnRequest,
                    'has_return_request' => $hasReturnRequest,
                    'items' => $order->items->map(function ($item) use ($userReviews) {
                        $review = $userReviews->get($item->product_id);
                        return (object)[
                            'product_id' => $item->product_id,
                            'name' => $this->localizedName($item->product, $item->product_name),
                            'price' => $item->unit_price,
                            'qty' => $item->quantity,
                            'image' => $this->resolveImageUrl($item->product->thumbnail ?? null),
                            'has_reviewed' => $review ? true : false,
                            'review_rating' => $review ? $review->rating : null,
                            'review_comment' => $review ? $review->comment : null,
                            'review_status' => $review ? ($review->is_approved ? 'Published' : 'Pending') : null,
                        ];
                    })
                ];
            });
    }

    protected function localizedName($product, $fallback = '')
    {
        $name = $product->name ?? null;
        if (is_array($name)) {
            $locale = app()->getLocale();
            return $name[$locale] ?? $name['en'] ?? $name['bn'] ?? ($fallback ?: reset($name));
        }
        return $name ?: $fallback;
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('account');
    }

    public function render()
    {
        if (!Auth::check()) {
            return redirect()->to(route('account'));
        }

        $user = Auth::user();
        $settings = Setting::first();

        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($item) {
                $product = $item->product;
                if (!$product) return null;
                $price = $product->offer_price ?? $product->regular_price;
                return (object)[
                    'cart_id' => $item->id,
                    'id' => $product->id,
                    'name' => $this->localizedName($product, __('Product')),
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'total' => $price * $item->quantity,
                    'image' => $this->resolveImageUrl($product->thumbnail ?? null),
                ];
            })->filter()->values();

        $paginatedOrders = $this->getRealOrders();
        $allOrdersCollection = Order::where('user_id', $user->id)->get();

        $displayOrders = collect($paginatedOrders->items());
        if ($this->orderFilter !== 'all') {
            if ($this->orderFilter === 'to_pay') {
                $displayOrders = $displayOrders->filter(fn($o) => $o->payment_method !== 'COD' && $o->payment_status === 'pending' && !in_array($o->status, ['cancelled', 'returned', 'refunded']));
            } elseif ($this->orderFilter === 'to_ship') {
                $displayOrders = $displayOrders->filter(fn($o) => in_array($o->status, ['pending', 'processing']) && !($o->payment_method !== 'COD' && $o->payment_status === 'pending'));
            } elseif ($this->orderFilter === 'to_receive') {
                $displayOrders = $displayOrders->filter(fn($o) => in_array($o->status, ['shipped', 'assigned_for_pickup', 'picked_up', 'in_transit', 'sorting', 'out_for_delivery']));
            } elseif ($this->orderFilter === 'to_review') {
                $displayOrders = $displayOrders->filter(fn($o) => $o->status === 'delivered');
            }
        }

        $cancelledOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['cancelled', 'pickup_cancelled'])
            ->with('items.product')
            ->latest()
            ->get()
            ->map(function ($o) {
                return (object)[
                    'id' => $o->id,
                    'order_number' => $o->order_number,
                    'date' => $o->created_at->format('Y-m-d'),
                    'status' => $o->status,
                    'total' => $o->total_amount,
                    'items' => $o->items->map(fn($i) => (object)[
                        'qty' => $i->quantity,
                        'image' => $this->resolveImageUrl($i->product->thumbnail ?? null),
                    ]),
                ];
            });

        $stats = [
            'total' => $allOrdersCollection->count(),
            'delivered' => $allOrdersCollection->where('status', 'delivered')->count(),
            'to_pay' => $allOrdersCollection->filter(fn($o) => $o->payment_method !== 'COD' && strtolower($o->payment_status) === 'pending' && !in_array($o->status, ['cancelled', 'returned', 'refunded']))->count(),
            'to_ship' => $allOrdersCollection->filter(fn($o) => in_array($o->status, ['pending', 'processing']) && !($o->payment_method !== 'COD' && strtolower($o->payment_status) === 'pending'))->count(),
            'to_receive' => $allOrdersCollection->filter(fn($o) => in_array($o->status, ['shipped', 'assigned_for_pickup', 'picked_up', 'in_transit', 'sorting', 'out_for_delivery']))->count(),
            'to_review' => $allOrdersCollection->where('status', 'delivered')->count(),
            'returns' => DB::table('returns')->where('user_id', $user->id)->count() + count($cancelledOrders),
        ];

        $returns = DB::table('returns')
            ->join('orders', 'returns.order_id', '=', 'orders.id')
            ->where('returns.user_id', $user->id)
            ->select('returns.*', 'orders.order_number')
            ->orderBy('returns.created_at', 'desc')
            ->get()
            ->map(function ($ret) use ($paginatedOrders) {
                $ret->order = collect($paginatedOrders->items())->firstWhere('id', $ret->order_id);
                return $ret;
            });

        $recommendedProducts = Product::where('is_active', true)->take(8)->get();

        return view('livewire.user-dashboard', [
            'user' => $user,
            'cart' => $cartItems,
            'orders' => $displayOrders,
            'paginatedOrders' => $paginatedOrders,
            'cancelledOrders' => $cancelledOrders,
            'stats' => $stats,
            'returns' => $returns,
            'recommendedProducts' => $recommendedProducts,
            'settings' => $settings
        ])->layout('components.layouts.app', [
            'title' => __('My Account') . ' | GearX',
            'metaDescription' => 'Manage your GearX account, vape orders, cart, and return requests.',
            'canonical' => route('user.dashboard'),
            'noindex' => true,
        ]);
    }
}