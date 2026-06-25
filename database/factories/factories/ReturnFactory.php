<?php

namespace Database\Factories;

use App\Models\Return as ReturnModel;
use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReturnFactory extends Factory
{
    protected $model = ReturnModel::class;

    public function definition(): array
    {
        $variant = ProductVariant::factory()->create();

        return [
            'seller_id' => User::factory()->seller(),
            'variant_id' => $variant->id,
            'quantity' => fake()->numberBetween(1, 10),
            'reason' => fake()->sentence(),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'shipped']),
        ];
    }
}
