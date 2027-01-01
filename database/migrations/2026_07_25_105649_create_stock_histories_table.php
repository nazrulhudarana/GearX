<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // কোন অ্যাডমিন আপডেট করেছে
            $table->string('action_type'); // 'manual_update', 'order_deduction', 'order_return'
            $table->integer('quantity_changed'); // + বা - কত পিস পরিবর্তন হলো
            $table->integer('previous_stock'); // আগের স্টক
            $table->integer('new_stock'); // নতুন স্টক
            $table->string('reference_type')->nullable(); // 'Order' বা অন্য কিছু
            $table->string('reference_id')->nullable(); // অর্ডার আইডি বা ট্র্যাকিং নাম্বার
            $table->string('note')->nullable(); // রিমার্কস বা নোট
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_histories');
    }
};