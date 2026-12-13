<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Program Studi '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 999999),
            'degree' => fake()->randomElement(['D3', 'S1', 'S2', 'S3']),
            'accreditation' => fake()->randomElement(['A', 'Unggul', 'Baik Sekali']),
            'icon' => null,
            'description' => fake()->sentence(),
            'is_active' => true,
            'position' => fake()->numberBetween(0, 20),
        ];
    }
}
