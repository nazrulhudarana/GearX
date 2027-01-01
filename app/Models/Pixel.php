<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pixel extends Model
{
    protected $fillable = [
        'platform', 'pixel_id', 'base_code', 'access_token', 'is_active'
    ];
}