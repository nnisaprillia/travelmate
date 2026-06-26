<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DestinationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'city' => 'Bandung',
            'category' => fake()->randomElement(['Indoor', 'Outdoor']),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(25000, 150000),
            'rating' => fake()->randomFloat(1, 4, 5),
            'latitude' => fake()->latitude(-6.95, -6.80),
            'longitude' => fake()->longitude(107.50, 107.70),
            'image' => null,
            'is_open' => true,
        ];
    }
}