<?php

namespace Database\Factories;

use App\Models\Chamber;
use App\Models\Regimen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chamber>
 */
class ChamberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $patientName = fake()->unique()->firstName();

        return [
            'slug' => str($patientName)->slug()->toString(),
            'position' => fake()->numberBetween(1, 9),
            'patient_name' => $patientName,
            'condition_label' => 'MILD TO MODERATE',
            'condition_title' => 'MILD TO MODERATE ECZEMA',
            'symptoms' => [fake()->sentence(), fake()->sentence()],
            'character_image' => 'images/museum-quest/character-sarah.webp',
            'skin_detail_image' => null,
            'ceramides_ratio' => 3,
            'cholesterol_ratio' => 1,
            'free_fatty_acid_ratio' => 1,
            'correct_regimen_id' => Regimen::factory(),
            'explanation' => fake()->paragraph(),
            'key_learning' => fake()->sentence(),
        ];
    }
}
