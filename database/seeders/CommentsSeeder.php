<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class CommentsSeeder extends Seeder {
    public function run(): void {
        $users = User::role('user')->get();
        $posts = Post::all();

        foreach ($posts as $post) {
            foreach ($users->random(min(3, $users->count())) as $user) {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'content' => "Comment from {$user->name} on post {$post->title}"
                ]);
            }
        }
    }
}
