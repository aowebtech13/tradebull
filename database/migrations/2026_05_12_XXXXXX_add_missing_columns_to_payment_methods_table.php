<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_methods', 'channel')) {
                $table->string('channel')->nullable()->index();
            }

            if (!Schema::hasColumn('payment_methods', 'type')) {
                $table->string('type')->nullable()->index();
            }

            if (!Schema::hasColumn('payment_methods', 'address')) {
                $table->string('address')->nullable();
            }

            if (!Schema::hasColumn('payment_methods', 'receiver')) {
                $table->string('receiver')->nullable();
            }

            // Existing schema uses *_recharge names; application code also references minimum/maximum.
            if (!Schema::hasColumn('payment_methods', 'minimum')) {
                $table->decimal('minimum', 18, 2)->default(0);
            }
            if (!Schema::hasColumn('payment_methods', 'maximum')) {
                $table->decimal('maximum', 18, 2)->default(0);
            }

            // Some admin forms store this as a string.
            if (!Schema::hasColumn('payment_methods', 'screenshot_required')) {
                $table->string('screenshot_required')->default('no');
            }

            // Existing schema (2023_03_27_103153_create_payment_methods_table) defines NOT NULL columns without defaults.
            // Current admin insert/update flow doesn't provide them all, which causes errors like:
            //   SQLSTATE[HY000]: Field 'name' doesn't have a default value
            // Make them nullable/default-safe.
            if (Schema::hasColumn('payment_methods', 'name')) {
                $table->string('name', 32)->nullable()->default(null)->change();
            }

            // Root cause of current failure: insert/update doesn't provide `number`.
            if (Schema::hasColumn('payment_methods', 'number')) {
                $table->string('number', 15)->nullable()->default(null)->change();
            }

            if (Schema::hasColumn('payment_methods', 'photo')) {
                $table->string('photo')->nullable()->default(null)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'channel')) {
                $table->dropColumn('channel');
            }
            if (Schema::hasColumn('payment_methods', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('payment_methods', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('payment_methods', 'receiver')) {
                $table->dropColumn('receiver');
            }
            if (Schema::hasColumn('payment_methods', 'minimum')) {
                $table->dropColumn('minimum');
            }
            if (Schema::hasColumn('payment_methods', 'maximum')) {
                $table->dropColumn('maximum');
            }
            if (Schema::hasColumn('payment_methods', 'screenshot_required')) {
                $table->dropColumn('screenshot_required');
            }
        });
    }
};



