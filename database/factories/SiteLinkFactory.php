<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => fake()->words(3, true),
            'url' => fake()->url(),
            'group' => fake()->randomElement(['Sistem Informasi', 'Layanan']),
            'is_active' => true,
            'position' => fake()->numberBetween(0, 20),
        ];
    }
}
