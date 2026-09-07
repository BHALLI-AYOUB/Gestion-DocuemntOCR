<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShiftFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'Équipe '.fake()->unique()->numberBetween(100, 999), 'start_time' => '08:00:00', 'end_time' => '16:00:00'];
    }
}
