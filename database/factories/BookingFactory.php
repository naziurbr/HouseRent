<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'house_id' => \App\Models\House::factory(),
        'tenant_id' => \App\Models\User::factory()->create(['role' => 'tenant']),
        'status' => fake()->randomElement(['pending', 'completed', 'cancelled']),
        'message' => fake()->sentence(),
        'month_duration' => fake()->numberBetween(1, 12),
    ];
}
}
