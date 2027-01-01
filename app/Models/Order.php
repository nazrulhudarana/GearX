<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 🌟 Added SoftDeletes
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use SoftDeletes; // 🌟 Order will be archived, never lost

    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'customer_phone', 
        'customer_address', 'order_note', 'payment_method', 'payment_status', 
        'shipping_method', 'subtotal', 'shipping_cost', 'discount', 
        'coupon_code', 'total_amount', 'status', 'courier_name', 'parcel_id', 
        'tracking_id', 'tracking_url', 'source', 'notes', 'delivery_area', 'tracking_number'
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}