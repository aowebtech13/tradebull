<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use raw SQL to bypass Schema builder / Doctrine DBAL issues
        try {
            DB::statement("ALTER TABLE deposits ADD COLUMN final_amount DECIMAL(18, 2) DEFAULT NULL");
        } catch (\Exception $e) {
            // Column might already exist
        }

        try {
            DB::statement("ALTER TABLE deposits ADD COLUMN screenshot VARCHAR(255) DEFAULT NULL");
        } catch (\Exception $e) {
            // Column might already exist
        }

        try {
            DB::statement("ALTER TABLE deposits ADD COLUMN channel VARCHAR(255) DEFAULT NULL");
        } catch (\Exception $e) {
            // Column might already exist
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // SQLite doesn't support DROP COLUMN in older versions, 
        // and Laravel's Schema builder requires Doctrine DBAL to do it anyway.
    }
};
