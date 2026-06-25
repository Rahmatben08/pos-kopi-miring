<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'seller_id' => User::factory()->seller(),
            'amount' => fake()->randomFloat(2, 100000, 5000000),
            'due_date' => fake()->dateTimeBetween('+1 week', '+1 month'),
            'paid_at' => fake()->optional(0.5)->dateTimeBetween('-1 week', 'now'),
            'status' => fake()->randomElement(['unpaid', 'paid', 'overdue']),
        ];
    }
}
