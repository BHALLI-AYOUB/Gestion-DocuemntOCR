<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadedFileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'original_name' => fake()->slug(3).'.pdf',
            'path' => 'demo/'.fake()->uuid().'.pdf',
            'type' => fake()->randomElement(['Facture', 'Bon de commande', 'Rapport']),
            'description' => fake()->sentence(),
            'department' => 'administration_RH',
            'user_id' => User::factory(),
            'created_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }

    public function processed(): static
    {
        return $this->state(fn () => [
            'ocr_text' => 'ALF SAHEL MANAGEMENT — Document de démonstration.',
            'ocr_processed_at' => now(),
        ]);
    }
}
