<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbandonedCart extends Model
{
    protected $fillable = [
        'session_id', 
        'name', 
        'phone', 
        'address', // 🌟 এই লাইনটি যুক্ত করা হয়েছে
        'cart_data', 
        'total_amount'
    ];
    
    protected $casts = [
        'cart_data' => 'array'
    ];
}