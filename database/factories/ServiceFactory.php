<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return ['nomService' => 'Service_'.fake()->unique()->numberBetween(100, 9999)];
    }
}
