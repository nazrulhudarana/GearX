<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('promo_banner_active')->default(true);
            $table->string('promo_badge_text')->nullable();
            $table->string('promo_banner_title')->nullable();
            $table->text('promo_banner_subtitle')->nullable();
            $table->string('promo_code')->nullable();
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'promo_banner_active', 
                'promo_badge_text', 
                'promo_banner_title', 
                'promo_banner_subtitle', 
                'promo_code'
            ]);
        });
    }
};