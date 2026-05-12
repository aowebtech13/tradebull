<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Columns used by the app but missing from the original users migration
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'phone_code')) {
                $table->string('phone_code')->nullable()->after('username');
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('phone_code');
            }

            if (!Schema::hasColumn('users', 'code')) {
                $table->string('code')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('users', 'ip')) {
                $table->string('ip', 45)->nullable()->after('code');
            }

            if (!Schema::hasColumn('users', 'balance')) {
                $table->decimal('balance', 18, 2)->default(0)->after('ip');
            }

            if (!Schema::hasColumn('users', 'register_bonus')) {
                $table->decimal('register_bonus', 18, 2)->default(0)->after('balance');
            }

            if (!Schema::hasColumn('users', 'withdraw_password')) {
                $table->string('withdraw_password')->nullable()->after('register_bonus');
            }

            if (!Schema::hasColumn('users', 'rebate_balance')) {
                $table->decimal('rebate_balance', 18, 2)->default(0)->after('register_bonus');
            }

            // Some parts of the code appear to use these fields on users table.
            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable()->after('withdraw_password');
            }

            if (!Schema::hasColumn('users', 'investor')) {
                $table->boolean('investor')->default(false)->after('photo');
            }

            if (!Schema::hasColumn('users', 'checkin')) {
                $table->integer('checkin')->default(0)->after('investor');
            }

            if (!Schema::hasColumn('users', 'gateway_method')) {
                $table->string('gateway_method')->nullable()->after('checkin');
            }

            if (!Schema::hasColumn('users', 'gateway_number')) {
                $table->string('gateway_number')->nullable()->after('gateway_method');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Keep this safe-ish: only drop if the column exists
            foreach (
                ['username','phone_code','phone','code','ip','balance','register_bonus','withdraw_password','rebate_balance','photo','investor','checkin','gateway_method','gateway_number']
                as $col
            ) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};


