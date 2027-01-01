<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
    'product_id',
    'name',
    'option_type',
    'color_name',
    'color_code',
    'size',
    'image_path',
    'sku',
    'price_adjustment',
    'stock',
];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Booted method to auto-sync parent product's accumulative stock.
     */
    protected static function booted()
    {
        // When a variant is created or updated
        static::saved(function ($variant) {
            if ($variant->product) {
                $variant->product->syncStockFromVariants();
            }
        });

        // When a variant is deleted
        static::deleted(function ($variant) {
            if ($variant->product) {
                $variant->product->syncStockFromVariants();
            }
        });
    }
}