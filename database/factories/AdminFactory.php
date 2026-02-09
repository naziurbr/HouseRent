<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory

{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   

public function definition(): array
{
    return [
        'full_name' => fake()->name(),
        'user_name' => fake()->unique()->userName(),
        'phoneNumber' => fake()->phoneNumber(),
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password'), // This hashes it correctly!
        'picture' => 'admin.png',
    ];
}
}
