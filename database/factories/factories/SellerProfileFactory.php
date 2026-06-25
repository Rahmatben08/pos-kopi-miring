<?php

namespace Database\Factories;

use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SellerProfileFactory extends Factory
{
    protected $model = SellerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'store_name' => fake()->company(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'whatsapp' => fake()->phoneNumber(),
            'photo_path' => null,
            'verified_at' => now(),
        ];
    }
}
