<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('flash_card_active')->default(false);
            $table->string('flash_card_desktop_image')->nullable();
            $table->string('flash_card_mobile_image')->nullable();
            $table->string('flash_card_link_type', 20)->default('none'); // none|product|category|custom
            $table->unsignedBigInteger('flash_card_product_id')->nullable();
            $table->unsignedBigInteger('flash_card_category_id')->nullable();
            $table->string('flash_card_custom_url', 500)->nullable();
            $table->dateTime('flash_card_expires_at')->nullable();
            $table->unsignedSmallInteger('flash_card_repeat_hours')->default(24);
            $table->unsignedBigInteger('flash_card_version')->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'flash_card_active', 'flash_card_desktop_image', 'flash_card_mobile_image',
                'flash_card_link_type', 'flash_card_product_id', 'flash_card_category_id',
                'flash_card_custom_url', 'flash_card_expires_at', 'flash_card_repeat_hours', 'flash_card_version',
            ]);
        });
    }
};