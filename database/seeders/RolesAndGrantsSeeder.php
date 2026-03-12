<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesAndGrantsSeeder extends Seeder
{
    public function run()
    {
        // Roles
        $roles = [
            'SuperAdmin' => 'Super Administrator',
            'Admin' => 'Administrator',
            'Member' => 'Member',
        ];

        foreach ($roles as $name => $label) {
            DB::table('roles')->updateOrInsert(['name' => $name], ['label' => $label, 'created_at' => now(), 'updated_at' => now()]);
        }

        // Grants (permissions)
        $grants = [
            'view_member' => 'View Member',
            'manage_member' => 'Manage Member',
            'generate_url' => 'Generate URL',
            'view_url' => 'View URL',
            'invite_member' => 'Invite Member',
            'add_member' => 'Add Member',
            'invite_clients' => 'Invite Clients',
        ];

        foreach ($grants as $name => $label) {
            DB::table('grants')->updateOrInsert(['name' => $name], ['label' => $label, 'created_at' => now(), 'updated_at' => now()]);
        }

        // Map grants to roles
        $roleMap = [
            'SuperAdmin' => [
                'view_member', 'manage_member', 'view_url', 'invite_member', 'add_member', 'invite_clients'
            ],
            'Admin' => [
                'view_member', 'manage_member', 'view_url', 'generate_url', 'invite_member', 'add_member'
            ],
            'Member' => [
                'view_member', 'view_url', 'generate_url'
            ],
        ];

        foreach ($roleMap as $roleName => $grantNames) {
            $roleId = DB::table('roles')->where('name', $roleName)->value('id');
            foreach ($grantNames as $g) {
                $grantId = DB::table('grants')->where('name', $g)->value('id');
                if ($roleId && $grantId) {
                    DB::table('grant_roles')->updateOrInsert(
                        ['role_id' => $roleId, 'grant_id' => $grantId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }

        // Assign a random role name to existing users (updates users.role string)
        $roleNames = array_keys($roles);

        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $random = $roleNames[array_rand($roleNames)];
            $roleId = DB::table('roles')->where('name', $random)->value('id');
            if ($roleId) {
                DB::table('users')->where('id', $user->id)->update(['role_id' => $roleId, 'updated_at' => now()]);
            }
        }
    }
}

