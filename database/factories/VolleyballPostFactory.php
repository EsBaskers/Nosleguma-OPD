<?php

namespace Database\Factories;

use App\Models\VolleyballPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolleyballPost>
 */
class VolleyballPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'category' => fake()->randomElement(VolleyballPost::CATEGORIES),
            'content' => fake()->paragraph(),
            'media_url' => null,
            'media_type' => null,
            'is_published' => true,
        ];
    }
}
