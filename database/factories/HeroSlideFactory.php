<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'subtitle' => fake()->sentence(),
            'image_path' => null,
            'button_label' => 'Selengkapnya',
            'button_url' => fake()->url(),
            'is_active' => true,
            'position' => fake()->numberBetween(0, 20),
        ];
    }
}
