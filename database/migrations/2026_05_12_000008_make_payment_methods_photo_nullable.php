<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Correct any schema drift where `payment_methods.photo` is still NOT NULL.
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'photo')) {
                $table->string('photo')->nullable()->default(null)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'photo')) {
                // Revert to non-null (no default) to match the original schema intent.
                $table->string('photo')->nullable(false)->default(null)->change();
            }
        });
    }
};

