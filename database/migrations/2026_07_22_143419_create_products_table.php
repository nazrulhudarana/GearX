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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->json('name'); // Translatable (Bangla/English)
        $table->string('slug')->unique();
        $table->string('sku')->unique();
        
        // Pricing & Stock
        $table->decimal('regular_price', 10, 2);
        $table->decimal('offer_price', 10, 2)->nullable();
        $table->integer('stock')->default(0);
        
        // Details
        $table->json('description')->nullable();
        $table->json('specifications')->nullable(); // JSON for dynamic specs
        $table->json('highlights')->nullable();
        $table->json('features')->nullable();
        
        // Media
        $table->string('thumbnail')->nullable();
        $table->string('video_url')->nullable();
        
        // Status & SEO
        $table->boolean('is_active')->default(true);
        $table->boolean('is_featured')->default(false);
        $table->integer('views')->default(0);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
