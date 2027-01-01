<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('color_name')->nullable()->after('name'); // e.g. Black
            $table->string('color_code')->nullable()->after('color_name'); // e.g. #000000
            $table->string('size')->nullable()->after('color_code'); // e.g. 500g, XL
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['color_name', 'color_code', 'size']);
        });
    }
};