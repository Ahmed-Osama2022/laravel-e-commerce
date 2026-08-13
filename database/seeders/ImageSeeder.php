<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::query()->each(function (Product $product) {
            $product->images()->saveMany(
                Image::factory()->count(random_int(1, 3))->make()
            );
        });
    }
}
