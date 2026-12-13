<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement([Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT]),
            'category' => fake()->randomElement(['Institusi', 'Akademik', 'Riset', 'Kemahasiswaan']),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 999999),
            'summary' => fake()->sentence(),
            'content' => fake()->paragraphs(3, true),
            'image_path' => null,
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function announcement(): static
    {
        return $this->state(fn (): array => [
            'type' => Post::TYPE_ANNOUNCEMENT,
        ]);
    }
}
