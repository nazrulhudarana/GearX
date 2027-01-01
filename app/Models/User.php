<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone', 
        'address', 
        'password',
        'is_admin', 
        'is_partner',               // 🌟 পার্টনার স্ট্যাটাস সেভ করার জন্য
        'profit_share_percentage',  // 🌟 প্রফিট শেয়ার পার্সেন্টেজ সেভ করার জন্য
        'avatar',
    ];
    
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_partner' => 'boolean', // 🌟 বুলিয়ান হিসেবে কাস্ট করা হলো
        ];
    }
}