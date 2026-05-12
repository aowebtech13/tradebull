<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            // Allow older/partial inserts that only provide min/max (and not *_recharge / *_withdraw columns)
            // by making these columns default-safe.
            if (Schema::hasColumn('payment_methods', 'minimum_recharge')) {
                $table->double('minimum_recharge', 2, 18)->nullable()->default(0)->change();
            }
            if (Schema::hasColumn('payment_methods', 'maximum_recharge')) {
                $table->double('maximum_recharge', 2, 18)->nullable()->default(0)->change();
            }
            if (Schema::hasColumn('payment_methods', 'recharge_charge')) {
                $table->double('recharge_charge', 2, 18)->nullable()->default(0)->change();
            }

            if (Schema::hasColumn('payment_methods', 'minimum_withdraw')) {
                $table->double('minimum_withdraw', 2, 18)->nullable()->default(0)->change();
            }
            if (Schema::hasColumn('payment_methods', 'maximum_withdraw')) {
                $table->double('maximum_withdraw', 2, 18)->nullable()->default(0)->change();
            }
            if (Schema::hasColumn('payment_methods', 'withdraw_charge')) {
                $table->double('withdraw_charge', 2, 18)->nullable()->default(0)->change();
            }
        });
    }

    public function down(): void
    {
        // Revert to NOT NULL without defaults (matching original migration intent).
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'minimum_recharge')) {
                $table->double('minimum_recharge', 2, 18)->nullable(false)->default(null)->change();
            }
            if (Schema::hasColumn('payment_methods', 'maximum_recharge')) {
                $table->double('maximum_recharge', 2, 18)->nullable(false)->default(null)->change();
            }
            if (Schema::hasColumn('payment_methods', 'recharge_charge')) {
                $table->double('recharge_charge', 2, 18)->nullable(false)->default(null)->change();
            }

            if (Schema::hasColumn('payment_methods', 'minimum_withdraw')) {
                $table->double('minimum_withdraw', 2, 18)->nullable(false)->default(null)->change();
            }
            if (Schema::hasColumn('payment_methods', 'maximum_withdraw')) {
                $table->double('maximum_withdraw', 2, 18)->nullable(false)->default(null)->change();
            }
            if (Schema::hasColumn('payment_methods', 'withdraw_charge')) {
                $table->double('withdraw_charge', 2, 18)->nullable(false)->default(null)->change();
            }
        });
    }
};

