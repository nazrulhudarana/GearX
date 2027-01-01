<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        // কন্টাক্ট ও জেনারেল ইনফো
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->text('address')->nullable();
        $table->string('floating_whatsapp')->nullable();
        
        // হোমপেজ ব্যানার
        $table->string('hero_title_en')->nullable();
        $table->string('hero_title_bn')->nullable();
        $table->text('hero_subtitle_en')->nullable();
        $table->text('hero_subtitle_bn')->nullable();
        $table->string('hero_banner_image')->nullable();
        
        // পলিসি পেজ কন্টেন্ট
        $table->longText('privacy_policy')->nullable();
        $table->longText('refund_policy')->nullable();
        
        // ফুটার ও সোশ্যাল লিংক
        $table->string('facebook_url')->nullable();
        $table->string('instagram_url')->nullable();
        $table->string('youtube_url')->nullable();
        $table->string('tiktok_url')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
