<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Maintenance>
 */
class MaintenanceFactory extends Factory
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
        'picture' => 'maintenance_issue.png',
        'area_of_house' => fake()->randomElement(['Kitchen', 'Bathroom', 'Roof', 'Garden']),
        'description' => fake()->paragraph(),
        'refund_amount' => 0,
        'status' => 'pending',
    ];
}
}
