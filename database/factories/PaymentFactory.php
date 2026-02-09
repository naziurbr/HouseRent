<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'agreement_id' => \App\Models\Agreement::factory(),
        'amount' => fake()->randomFloat(2, 500, 2000),
        'payment_method' => fake()->randomElement(['stripe', 'cash', 'bank_transfer']),
        'payment_deadline' => now()->addDays(5),
        'status' => 'paid',
        'paid_at' => now(),
    ];
}
}
