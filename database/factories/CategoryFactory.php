<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::substr(fake()->unique()->words(2, true), 0, 65);

        return [
            'vendor_id' => Vendor::factory(),
            'name' => $name,
            'slug' => Str::substr(Str::slug($name) . '-' . Str::lower(Str::random(6)), 0, 45),
        ];
    }
}
