<?php

namespace Database\Factories;

use App\Models\CareerOpening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CareerOpening>
 */
class CareerOpeningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->jobTitle(),
            'label' => 'Example role',
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
