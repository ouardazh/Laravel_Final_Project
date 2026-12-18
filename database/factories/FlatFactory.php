<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Flat>
 */
class FlatFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'is_approved' => true,
            ]),

            'neighborhood_id' => Neighborhood::inRandomOrder()->value('id'),

            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),

            'rooms' => fake()->numberBetween(1, 4),
            'beds' => fake()->numberBetween(1, 6),
            'bathrooms' => fake()->numberBetween(1, 3),
            'max_guests' => fake()->numberBetween(2, 8),

            'price_per_night' => fake()->numberBetween(200, 1500),
            'cleaning_fee' => fake()->numberBetween(50, 200),

            'min_nights' => 2,
            'is_published' => false,
        ];
    }
}