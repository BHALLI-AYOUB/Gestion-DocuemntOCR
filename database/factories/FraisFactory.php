<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FraisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'Date' => now()->subDays(fake()->numberBetween(0, 30))->toDateString(),
            'Trajet' => fake()->randomElement(['Casablanca — Rabat', 'Casablanca — El Jadida', 'Rabat — Kénitra']),
            'Motif' => fake()->randomElement(['Visite fournisseur', 'Réunion de coordination', 'Formation professionnelle']),
            'Hebergement' => (string) fake()->randomElement([0, 350, 450, 600]),
            'repas' => (string) fake()->randomElement([75, 100, 120, 150]),
            'Justificatif' => 'Mission de démonstration',
            'status' => fake()->randomElement(['pending', 'validated', 'approved']),
        ];
    }
}
