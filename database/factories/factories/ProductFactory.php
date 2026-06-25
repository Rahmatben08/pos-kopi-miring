<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'sku' => strtoupper(fake()->bothify('KOP-###')),
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['arabika', 'robusta', 'blend']),
            'origin' => fake()->city() . ', Indonesia',
            'description' => fake()->paragraph(),
            'roast_level' => fake()->randomElement(['light', 'medium', 'medium_dark', 'dark']),
            'is_active' => true,
        ];
    }
}
