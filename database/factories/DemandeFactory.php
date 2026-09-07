<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'Demande Congé',
            'status' => 'En attente',
            'created_at' => now()->subDays(fake()->numberBetween(1, 14)),
        ];
    }
}
