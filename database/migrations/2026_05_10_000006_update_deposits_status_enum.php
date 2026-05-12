<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        // Extend deposits.status enum to match app logic
        // Current migration created: ['active','inactive']
        // App writes: pending / approved / rejected
        // We keep both sets.
        Schema::table('deposits', function (Blueprint $table) {
            // Avoid relying on column CHANGE with Doctrine DBAL.
            // We'll do: rename status -> status_old, add new enum status.
            $table->renameColumn('status', 'status_old');
            $table->enum('status', ['active', 'inactive', 'pending', 'approved', 'rejected'])
                ->default('inactive');
        });

        // Copy previous values into new status column.
        DB::statement('UPDATE deposits SET status = status_old');

        // Remove old column.
        Schema::table('deposits', function (Blueprint $table) {
            $table->dropColumn('status_old');
        });

    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])
                ->default('inactive')
                ->change();
        });
    }
};

