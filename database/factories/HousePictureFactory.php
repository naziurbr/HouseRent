<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HousePicture>
 */
class HousePictureFactory extends Factory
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
        'image_url' => 'house_placeholder.jpg',
        'caption' => fake()->sentence(),
    ];
}
}
