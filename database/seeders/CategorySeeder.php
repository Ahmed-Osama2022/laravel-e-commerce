<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vendor::query()->each(function (Vendor $vendor) {
            Category::factory()
                ->count(random_int(3, 5))
                ->create(['vendor_id' => $vendor->id]);
        });
    }
}
