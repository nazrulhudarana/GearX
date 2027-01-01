<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // কুপন কোড (যেমন: EID500)
            $table->enum('type', ['fixed', 'percent'])->default('fixed'); // ডিসকাউন্টের ধরন
            $table->decimal('value', 10, 2); // ডিসকাউন্ট এমাউন্ট (যেমন: ৫০০ বা ১০%)
            $table->decimal('min_spend', 10, 2)->nullable(); // মিনিমাম কত টাকার অর্ডার করতে হবে
            $table->integer('usage_limit')->nullable(); // মোট কতজন ব্যবহার করতে পারবে
            $table->integer('used_count')->default(0); // কতজন ব্যবহার করেছে
            $table->date('expires_at')->nullable(); // মেয়াদ শেষ হওয়ার তারিখ
            $table->boolean('is_active')->default(true); // স্ট্যাটাস
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('coupons');
    }
};