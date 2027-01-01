<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'is_free_delivery')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_free_delivery')->default(false)->after('is_new');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'is_free_delivery')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('is_free_delivery');
            });
        }
    }
};