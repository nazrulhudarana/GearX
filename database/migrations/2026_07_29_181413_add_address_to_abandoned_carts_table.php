<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('abandoned_carts', function (Blueprint $table) {
            // Column aage theke na thakle tobei add korbe
            if (!Schema::hasColumn('abandoned_carts', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
        });
    }

    public function down()
    {
        Schema::table('abandoned_carts', function (Blueprint $table) {
            if (Schema::hasColumn('abandoned_carts', 'address')) {
                $table->dropColumn('address');
            }
        });
    }
};