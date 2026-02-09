<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agreement>
 */
class AgreementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'booking_id' => \App\Models\Booking::factory(),
        'signed_at' => now(),
        'expires_at' => now()->addYear(),
        'rent_amount' => fake()->randomFloat(2, 500, 2000),
        'rent_frequency' => 'monthly',
        'status' => 'active',
        'landlord_keys_delivered' => true,
        'key_delivery_deadline' => now()->addDays(7),
    ];
}
}
