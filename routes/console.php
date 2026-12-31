<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use App\Models\AbandonedCart;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 🌟 সার্ভার ও ডাটাবেজ অটো-ক্লিনআপ (প্রতিদিন রাত ১২ টায় চলবে) 🌟
Schedule::call(function () {
    // ১. ৩ দিনের বেশি পুরনো Abandoned Carts ডিলিট করা (স্টোরেজ বাঁচাবে)
    if (class_exists(AbandonedCart::class)) {
        AbandonedCart::where('updated_at', '<', now()->subDays(3))->delete();
    }

    // ২. ৭ দিনের বেশি পুরনো Failed Jobs ক্লিয়ার করা
    DB::table('failed_jobs')->where('failed_at', '<', now()->subDays(7))->delete();

    // ৩. এক্সপায়ার হয়ে যাওয়া পাসওয়ার্ড রিসেট টোকেন রিমুভ করা
    Artisan::call('auth:clear-resets');

})->dailyAt('00:00')->name('system:daily-cleanup')->withoutOverlapping();