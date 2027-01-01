<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('settings', function (Blueprint $table) {
        $table->boolean('bkash_active')->default(false);
        $table->string('bkash_mode')->default('sandbox'); // sandbox or live
        $table->string('bkash_merchant_number')->nullable();
        $table->string('bkash_app_key')->nullable();
        $table->text('bkash_app_secret')->nullable();
        $table->string('bkash_username')->nullable();
        $table->string('bkash_password')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            //
        });
    }
};
