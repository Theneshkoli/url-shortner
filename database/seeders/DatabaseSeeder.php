<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure roles and grants exist first
        $this->call(\Database\Seeders\RolesAndGrantsSeeder::class);

        // Create or update SuperAdmin user (inline to avoid instantiation issues)
        $roleId = DB::table('roles')->where('name', 'SuperAdmin')->value('id');
        if ($roleId) {
            DB::table('users')->updateOrInsert(
                ['email' => 'superadmin@example.com'],
                [
                    'name' => 'Super Admin',
                    'password' => Hash::make('password'),
                    'role_id' => $roleId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Default test user (create or update)
        DB::table('users')->updateOrInsert(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
