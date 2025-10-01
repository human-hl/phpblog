<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class PostsSeeder extends Seeder {
    public function run(): void {
        $author = User::whereHas('roles', fn($q) => $q->where('name', 'author'))->first();

        if (!$author) {
            $author = User::factory()->create([
                'name' => 'Author Default',
                'email' => 'author@default.com',
                'password' => bcrypt('password')
            ]);
            $author->assignRole('author');
        }

        $categories = Category::all();
        $tags = Tag::all();

        for ($i = 1; $i <= 20; $i++) {
            $post = Post::create([
                'user_id' => $author->id,
                'category_id' => $categories->random()->id,
                'title' => "Post {$i} - " . Str::random(8),
                'content' => "This is a sample content for post {$i}.",
                'is_published' => rand(0, 1),
                'published_at' => now()->subDays(rand(0, 30))
            ]);

            $post->tags()->attach($tags->random(rand(1, 3))->pluck('id'));
        }
    }
}
