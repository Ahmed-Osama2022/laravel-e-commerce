<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendorRole = Role::where('role', 'vendor')->first();

        Vendor::factory()
            ->count(10)
            ->active()
            ->create()
            ->each(function (Vendor $vendor) use ($vendorRole) {
                if ($vendorRole) {
                    $vendor->user->roles()->attach($vendorRole);
                }
            });
    }
}
