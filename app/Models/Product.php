<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'brand', 'name', 'slug', 'sku', 'buying_price',
        'regular_price', 'offer_price', 'stock', 'description',
        'specifications', 'highlights', 'features', 'thumbnail', 'video_url',
        'is_active', 'is_featured', 'is_trending', 'is_new', 'is_free_delivery', 'is_pinned', 'views'
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'specifications' => 'array',
        'highlights' => 'array',
        'features' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'is_new' => 'boolean',
        'is_free_delivery' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function ($product) {
            $sitemapUrl = urlencode(url('/sitemap.xml'));
            @file_get_contents("https://www.google.com/ping?sitemap={$sitemapUrl}");
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brandRelation(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Logic: Sync parent product stock with the total sum of all variant stocks.
     */
    public function syncStockFromVariants()
    {
        if ($this->variants()->count() > 0) {
            $this->stock = $this->variants()->sum('stock');
            $this->saveQuietly();
        }
    }
}