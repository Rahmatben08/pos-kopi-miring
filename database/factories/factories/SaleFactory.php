<?php

namespace Database\Factories;

use App\Models\Sale;
use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        $variant = ProductVariant::factory()->create();
        $quantity = fake()->numberBetween(1, 20);

        return [
            'seller_id' => User::factory()->seller(),
            'variant_id' => $variant->id,
            'quantity' => $quantity,
            'total_price' => $variant->selling_price * $quantity,
            'sale_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'notes' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['recorded', 'paid', 'cancelled']),
        ];
    }
}
