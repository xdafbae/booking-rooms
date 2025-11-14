<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Room ' . $this->faker->unique()->numberBetween(101, 999),
            'type' => $this->faker->randomElement(['single', 'double', 'suite', 'deluxe']),
            'capacity' => $this->faker->numberBetween(1, 6),
            'status' => $this->faker->randomElement(['available', 'unavailable']),
            'price' => $this->faker->numberBetween(150000, 1000000),
            'photo_path' => null,
            'description' => $this->faker->sentence(10),
        ];
    }
}