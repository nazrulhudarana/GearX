<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LandingPageView extends Model
{
    protected $fillable = ['landing_page_id', 'view_date', 'views'];
}