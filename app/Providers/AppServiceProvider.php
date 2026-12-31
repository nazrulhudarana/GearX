<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Gate; // 🌟 Gate ফেসাড যুক্ত করা হয়েছে
use Illuminate\Database\Eloquent\Model; // 🌟 মেমরি অপ্টিমাইজেশনের জন্য
use Illuminate\Support\Facades\DB; // 🌟 ডাটাবেজ মনিটরিংয়ের জন্য

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 🌟 Super Admin-এর জন্য গ্লোবাল বাইপাস (Super Admin-কে কোনো লিংকেই আটকাবে না)
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // Ngrok বা লাইভ সার্ভারে (Production) হোস্টিংয়ের সময় CSS/JS ভেঙে যাওয়া রোধ করতে HTTPS ফোর্স করা হলো
        if (request()->server('HTTP_X_FORWARDED_PROTO') === 'https' || app()->environment('production')) {
            URL::forceScheme('https');
        }

        // ==========================================
        // 🚀 SERVER & MEMORY OPTIMIZATION FOR SHARED HOSTING
        // ==========================================
        
        // ১. গ্লোবালি N+1 কুয়েরি ব্লক করা: 
        // এটি চালু থাকলে ডেভেলপমেন্টের সময় কোনো পেজে মেমরি লিক হলে তা এরর দিয়ে জানিয়ে দেবে, ফলে লাইভ সার্ভারে যাওয়ার আগেই ফিক্স করা যাবে।
        Model::preventLazyLoading(! app()->isProduction());

        // ২. ভারী ডাটাবেজ কুয়েরি মনিটরিং (স্লো-ডাউন বা ক্র্যাশ রোধ করতে):
        // যদি কোনো কুয়েরি ৫০০ মিলি-সেকেন্ডের বেশি সময় নেয়, তবে তা সার্ভার ক্র্যাশ না করিয়ে লগে সেভ করে রাখবে।
        if (app()->isProduction()) {
            DB::whenQueryingForLongerThan(500, function ($connection, $event) {
                \Log::warning("Database queries exceeded 500ms on {$connection->getName()} - Possible bottleneck detected!");
            });
        }
    }
}