<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // প্রোডাক্টস টেবিলে ইনডেক্স ও আনসাইনড কলাম যুক্ত করার জন্য
        Schema::table('products', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('is_featured');
            $table->index('stock');
        });

        // প্রোডাক্ট ভ্যারিয়েন্টস টেবিলে ইনডেক্স যুক্ত করার জন্য
        Schema::table('product_variants', function (Blueprint $table) {
            $table->index('sku');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['stock']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex(['sku']);
        });
    }
};