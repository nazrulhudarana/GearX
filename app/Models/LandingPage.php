<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $fillable = [
        'title', 'slug', 'template_type', 'primary_product_id', 
        'multi_product_ids', 'related_product_ids', 'headline', 
        'sub_headline', 'description', 'is_active', 'banner', 'video_url'
    ];

    protected $casts = [
        'multi_product_ids' => 'array',
        'related_product_ids' => 'array',
    ];

    public function primaryProduct()
    {
        return $this->belongsTo(Product::class, 'primary_product_id');
    }

    public function pageViews()
    {
        return $this->hasMany(LandingPageView::class);
    }

    public function getViewsTodayAttribute() {
        return $this->pageViews()->where('view_date', now()->toDateString())->sum('views');
    }

    public function getViewsThisWeekAttribute() {
        return $this->pageViews()->where('view_date', '>=', now()->startOfWeek()->toDateString())->sum('views');
    }

    public function getViewsThisMonthAttribute() {
        return $this->pageViews()->where('view_date', '>=', now()->startOfMonth()->toDateString())->sum('views');
    }

    public function getViewsLastSixMonthsAttribute() {
        return $this->pageViews()->where('view_date', '>=', now()->subMonths(6)->toDateString())->sum('views');
    }

    public function getViewsThisYearAttribute() {
        return $this->pageViews()->where('view_date', '>=', now()->startOfYear()->toDateString())->sum('views');
    }
    
    public function getTotalViewsAttribute() {
        return $this->pageViews()->sum('views');
    }
}