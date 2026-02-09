<?php

namespace Database\Factories;

use App\Models\House;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HouseFactory extends Factory
{
    protected $model = House::class;

    public function definition(): array
    {
        return [
            // This logic finds a landlord or creates one if none exist
            'landlord_id' => User::where('role', 'landlord')->inRandomOrder()->first()?->id ?? User::factory()->create(['role' => 'landlord'])->id,
            
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(3, true),
            'neighborhood' => fake()->streetName(),
            'second_address' => fake()->secondaryAddress(),
            'city' => fake()->city(),
            'location_url' => fake()->url(),
            'property_type' => fake()->randomElement(['Apartment', 'Villa', 'Studio', 'Penthouse']),
            'square_footage' => fake()->numberBetween(50, 500),
            'rent_amount' => fake()->randomFloat(2, 500, 5000),
            'status' => fake()->randomElement(['agree', 'disagree']), // Matches your model default
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
        ];
    }
}