<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Adding SoftDeletes for Archiving instead of permanent delete
            $table->softDeletes();

            // Adding Proper Indexes for Scalability (100,000+ orders)
            $table->index('status');
            $table->index('created_at');
            $table->index('customer_phone');
            $table->index('courier_name');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['customer_phone']);
            $table->dropIndex(['courier_name']);
            $table->dropIndex(['user_id']);
        });
    }
};