<?php

namespace Database\Factories;

use App\Models\Regimen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Regimen>
 */
class RegimenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word().' '.fake()->word();

        return [
            'slug' => str($name)->slug()->toString(),
            'position' => fake()->numberBetween(1, 9),
            'brand_label' => 'QV DERMCARE',
            'name' => str($name)->upper()->toString(),
            'full_name' => 'QV '.str($name)->title()->toString(),
            'product_images' => ['images/museum-quest/product-dermcare-wash.webp'],
        ];
    }
}
