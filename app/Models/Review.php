<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    // রিয়েলেশনশিপ: একটি রিভিউ একজন ইউজারের
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // রিয়েলেশনশিপ: একটি রিভিউ একটি প্রোডাক্টের
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}