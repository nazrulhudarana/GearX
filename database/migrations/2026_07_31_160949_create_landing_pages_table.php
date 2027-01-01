<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('landing_pages', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // ল্যান্ডিং পেজের নাম (যেমন: Smart Watch Offer)
        $table->string('slug')->unique(); // URL এর জন্য (যেমন: /offer/smart-watch)
        $table->string('template_type')->default('single'); // 'single' বা 'multi'
        $table->unsignedBigInteger('primary_product_id')->nullable(); // সিঙ্গেল প্রোডাক্টের ক্ষেত্রে
        $table->json('multi_product_ids')->nullable(); // মাল্টি প্রোডাক্টের ক্ষেত্রে
        $table->json('related_product_ids')->nullable(); // নিচে দেখানোর জন্য রিলেটেড প্রোডাক্ট
        $table->string('headline')->nullable(); // হিরো সেকশনের বড় লেখা
        $table->text('sub_headline')->nullable(); // ছোট বর্ণনা
        $table->longText('description')->nullable(); // বিস্তারিত বর্ণনা (Rich Text)
        $table->boolean('is_active')->default(true); // পেজটি চালু আছে কিনা
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
