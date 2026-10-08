<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
            'name' => fake()->randomElement([
                'Galon Isi Ulang 19L',
                'Galon Isi Ulang 12L',
                'Galon Baru 19L (Galon + Air)',
                'Air Mineral Galon 19L Premium',
            ]),
            'description' => fake()->sentence(8),
            'price' => fake()->randomElement([6000, 8000, 20000, 25000]),
            'stock' => fake()->numberBetween(20, 100),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
