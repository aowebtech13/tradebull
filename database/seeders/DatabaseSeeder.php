<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Seed initial Admin
        DB::table('admins')->updateOrInsert(
            ['email' => 'Admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('9Xr@Vault!Tiger#204'),
                'type' => 'admin',
                'email_verified_at' => DB::raw('CURRENT_TIMESTAMP'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}

