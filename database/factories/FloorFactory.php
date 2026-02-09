<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Floor>
 */
class FloorFactory extends Factory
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
        'num_room' => fake()->numberBetween(1, 5),
        'bathroom' => fake()->numberBetween(1, 3),
    ];
}
}
