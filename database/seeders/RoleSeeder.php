<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['role' => 'admin', 'description' => 'Administrator with full access'],
            ['role' => 'vendor', 'description' => 'Store owner'],
            ['role' => 'customer', 'description' => 'Regular customer'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['role' => $role['role']], $role);
        }
    }
}
