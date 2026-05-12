<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            // Ensure optional fields exist for OxPay bookkeeping.
            if (!Schema::hasColumn('deposits', 'provider_payload')) {
                $table->json('provider_payload')->nullable()->after('feedback');
            }
            if (!Schema::hasColumn('deposits', 'provider_status')) {
                $table->string('provider_status')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            if (Schema::hasColumn('deposits', 'provider_payload')) {
                $table->dropColumn('provider_payload');
            }
            if (Schema::hasColumn('deposits', 'provider_status')) {
                $table->dropColumn('provider_status');
            }
        });
    }
};

