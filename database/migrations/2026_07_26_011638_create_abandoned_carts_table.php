<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('abandoned_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable(); // 🌟 নতুন Address কলামটি এখানে যুক্ত করা হলো
            $table->json('cart_data')->nullable(); // কার্টের আইটেমগুলো সেভ রাখার জন্য
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('abandoned_carts');
    }
};