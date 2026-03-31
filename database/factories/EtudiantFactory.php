<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "matricule"  => "ETU".Str::random(5),
            "prenom" => fake()->firstName(),
            "nom"  => fake()->lastName(),
            "date_naissance"  => fake()->date(),
            "filiere_id" => 1
        ];
    }
}
