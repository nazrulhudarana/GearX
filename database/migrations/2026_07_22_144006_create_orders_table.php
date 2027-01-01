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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Nullable for Guest Checkout
        $table->string('order_number')->unique(); // e.g., #HGG-2026-000123
        
        // Customer Info (ONLY ONE ADDRESS TEXTAREA)
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->text('customer_address');
        $table->text('order_note')->nullable();
        
        // Payment & Shipping
        $table->string('payment_method'); // COD, bKash, Nagad, SSLCommerz
        $table->string('payment_status')->default('pending');
        $table->string('shipping_method')->nullable();
        $table->decimal('subtotal', 10, 2);
        $table->decimal('shipping_cost', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('total_amount', 10, 2);
        
        // Order Status
        $table->string('status')->default('pending'); // pending, confirmed, packed, etc.
        
        // Courier Tracking Integration (Ready for Webhooks)
        $table->string('courier_name')->nullable();
        $table->string('parcel_id')->nullable();
        $table->string('tracking_id')->nullable();
        $table->string('tracking_url')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
