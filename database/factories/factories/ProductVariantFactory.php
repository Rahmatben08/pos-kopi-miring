<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        $weight = fake()->randomElement([100, 250, 500, 1000]);
        $hpp = $weight * fake()->numberBetween(200, 400);
        $sellingPrice = $hpp * fake()->randomFloat(2, 1.3, 2.0);

        return [
            'product_id' => Product::factory(),
            'weight_grams' => $weight,
            'hpp' => $hpp,
            'selling_price' => $sellingPrice,
            'stock_quantity' => fake()->numberBetween(50, 500),
        ];
    }
}
