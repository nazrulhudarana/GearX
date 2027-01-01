<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('inside_dhaka_charge')->default(100)->after('address');
            $table->integer('outside_dhaka_charge')->default(140)->after('inside_dhaka_charge');
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['inside_dhaka_charge', 'outside_dhaka_charge']);
        });
    }
};