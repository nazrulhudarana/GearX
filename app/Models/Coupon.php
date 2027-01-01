<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
    'code', 'type', 'value', 'product_id', 'min_spend', 'usage_limit', 'used_count', 'expires_at', 'is_active',
];

public function product()
{
    return $this->belongsTo(Product::class);
}
}