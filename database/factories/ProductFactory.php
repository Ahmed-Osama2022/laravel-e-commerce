<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::substr(fake()->unique()->words(3, true), 0, 65);

        return [
            'category_id' => Category::factory(),
            'vendor_id' => Vendor::factory(),
            'name' => $name,
            'slug' => Str::substr(Str::slug($name) . '-' . Str::lower(Str::random(6)), 0, 45),
            'price' => fake()->randomFloat(2, 1, 1000),
            'description' => Str::substr(fake()->paragraph(), 0, 255),
        ];
    }

    /**
     * Keep the product's vendor in sync with its category's vendor.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Product $product) {
            $product->forceFill([
                'vendor_id' => $product->category->vendor_id,
            ])->save();
        });
    }
}
