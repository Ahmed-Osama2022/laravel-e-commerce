<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::query()->each(function (Category $category) {
            Product::factory()
                ->count(random_int(8, 12))
                ->create(['category_id' => $category->id]);
        });
    }
}
