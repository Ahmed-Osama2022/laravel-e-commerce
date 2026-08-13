<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendor>
 */
class VendorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $storeName = Str::substr(fake()->unique()->company(), 0, 65);

        return [
            'user_id' => User::factory(),
            'store_name' => $storeName,
            'store_slug' => Str::substr(Str::slug($storeName) . '-' . Str::lower(Str::random(6)), 0, 35),
            'phone' => fake()->unique()->phoneNumber(),
            'address' => fake()->address(),
            'status' => fake()->randomElement(['pending', 'active', 'suspended']),
        ];
    }

    /**
     * Indicate that the vendor is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }
}
