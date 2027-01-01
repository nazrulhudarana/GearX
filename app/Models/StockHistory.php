<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $fillable = [
        'product_id', 'product_variant_id', 'user_id', 'action_type',
        'quantity_changed', 'previous_stock', 'new_stock', 
        'reference_type', 'reference_id', 'note'
    ];

    public function product() { return $this->belongsTo(Product::class); }
    public function variant() { return $this->belongsTo(ProductVariant::class, 'product_variant_id'); }
    public function user() { return $this->belongsTo(User::class); }
}