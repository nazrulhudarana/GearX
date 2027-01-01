<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'privacy_policy_en')) {
                $table->longText('privacy_policy_en')->nullable();
            }
            if (!Schema::hasColumn('settings', 'privacy_policy_bn')) {
                $table->longText('privacy_policy_bn')->nullable();
            }
            if (!Schema::hasColumn('settings', 'refund_policy_en')) {
                $table->longText('refund_policy_en')->nullable();
            }
            if (!Schema::hasColumn('settings', 'refund_policy_bn')) {
                $table->longText('refund_policy_bn')->nullable();
            }
            if (!Schema::hasColumn('settings', 'delivery_rules_en')) {
                $table->longText('delivery_rules_en')->nullable();
            }
            if (!Schema::hasColumn('settings', 'delivery_rules_bn')) {
                $table->longText('delivery_rules_bn')->nullable();
            }
            if (!Schema::hasColumn('settings', 'terms_conditions_en')) {
                $table->longText('terms_conditions_en')->nullable();
            }
            if (!Schema::hasColumn('settings', 'terms_conditions_bn')) {
                $table->longText('terms_conditions_bn')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'privacy_policy_en', 'privacy_policy_bn',
                'refund_policy_en', 'refund_policy_bn',
                'delivery_rules_en', 'delivery_rules_bn',
                'terms_conditions_en', 'terms_conditions_bn'
            ]);
        });
    }
};