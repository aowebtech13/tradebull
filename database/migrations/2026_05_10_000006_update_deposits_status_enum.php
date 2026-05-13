<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        // SQLite doesn't support renaming columns or modifying enums easily without Doctrine DBAL.
        // We will use raw SQL if possible, or just add the column if it's missing.
        
        if (config('database.default') === 'sqlite') {
            // SQLite approach: We can't easily rename or change. 
            // Since we want to add 'pending', 'approved', 'rejected' to the status.
            // In SQLite, enums are just strings. We can just leave it as it is if it's already a string,
            // or if it's an enum, we might need to recreate the table, but that's risky.
            // However, the original migration used $table->enum('status', ['active', 'inactive']).
            
            // Let's try to just use a string for now to avoid the Doctrine DBAL error.
            try {
                Schema::table('deposits', function (Blueprint $table) {
                    $table->string('status')->default('inactive')->change();
                });
            } catch (\Exception $e) {
                // If change() fails, we might have to do it via raw SQL or skip if it's already working.
                // For SQLite, if we just want to allow more values, we don't strictly need to 'change' the column 
                // unless we want to enforce constraints.
                \Log::info('Skipping status change in SQLite due to missing Doctrine DBAL');
            }
        } else {
            Schema::table('deposits', function (Blueprint $table) {
                $table->renameColumn('status', 'status_old');
                $table->enum('status', ['active', 'inactive', 'pending', 'approved', 'rejected'])
                    ->default('inactive');
            });
            DB::statement('UPDATE deposits SET status = status_old');
            Schema::table('deposits', function (Blueprint $table) {
                $table->dropColumn('status_old');
            });
        }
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

