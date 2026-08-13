<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $this->call([
      RoleSeeder::class,
      VendorSeeder::class,
      CategorySeeder::class,
      ProductSeeder::class,
      ImageSeeder::class,
    ]);

    $adminRole = Role::where('role', 'admin')->first();

    User::factory()->create([
      'name' => 'Admin User',
      'email' => 'admin@example.com',
    ])->roles()->attach($adminRole);

    User::factory()->create([
      'name' => 'Test User',
      'email' => 'test@example.com',
    ]);
  }
}
