<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $roleId = DB::table('roles')->where('name', 'SuperAdmin')->value('id');
        if (! $roleId) {
            $this->command->info('SuperAdmin role not found; run RolesAndGrantsSeeder first.');
            return;
        }

        $email = 'superadmin@example.com';

        $exists = DB::table('users')->where('email', $email)->exists();

        $data = [
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make('password'),
            'role_id' => $roleId,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($exists) {
            DB::table('users')->where('email', $email)->update(['role_id' => $roleId, 'updated_at' => now()]);
            $this->command->info('SuperAdmin user updated.');
        } else {
            DB::table('users')->insert($data);
            $this->command->info('SuperAdmin user created: superadmin@example.com / password');
        }
    }
}
