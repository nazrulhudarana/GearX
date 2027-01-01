<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Warm Storage Table for Lifetime Accounting
        Schema::create('financial_summaries', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->integer('month');
            $table->integer('total_orders')->default(0);
            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->decimal('total_product_cost', 15, 2)->default(0);
            $table->decimal('total_shipping_cost', 15, 2)->default(0);
            $table->decimal('net_profit', 15, 2)->default(0);
            $table->decimal('total_loss', 15, 2)->default(0); 
            $table->timestamps();
            
            $table->unique(['year', 'month']); // One record per month
        });

        // 2. Add Buying Price to Products Table
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'buying_price')) {
                $table->decimal('buying_price', 10, 2)->default(0)->after('sku');
            }
        });

        // 3. Add Buying Price to Order Items Table
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'buying_price')) {
                $table->decimal('buying_price', 10, 2)->default(0)->after('unit_price');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_summaries');
        
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'buying_price')) {
                $table->dropColumn('buying_price');
            }
        });
        
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'buying_price')) {
                $table->dropColumn('buying_price');
            }
        });
    }
};