<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;

class PostFactory extends Factory
{
    public function definition()
    {
        $title = $this->faker->sentence;

        return [
            'author_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1,9999),
            'excerpt' => $this->faker->paragraph,
            'body' => $this->faker->paragraphs(5, true),
            'is_published' => $this->faker->boolean(70),
            'published_at' => now()->subDays(rand(0, 30)),
        ];
    }
}
