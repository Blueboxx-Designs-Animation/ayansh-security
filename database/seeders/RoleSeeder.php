<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate existing roles to ensure a clean slate with only official roles
        \App\Models\Role::truncate();

        $roles = [
            \App\Models\User::ROLE_SUPER_ADMIN,
            \App\Models\User::ROLE_ADMIN,
            \App\Models\User::ROLE_HR,
            \App\Models\User::ROLE_SUPERVISOR,
            \App\Models\User::ROLE_GUARD,
            \App\Models\User::ROLE_ACCOUNTS,
            \App\Models\User::ROLE_CLIENT,
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role]);
        }
    }
}
