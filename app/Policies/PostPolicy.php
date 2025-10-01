<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Post;

class PostPolicy {
    public function update(User $user, Post $post){
        return $user->hasRole('admin') || $user->id === $post->user_id;
    }
    public function delete(User $user, Post $post){
        return $user->hasRole('admin') || $user->id === $post->user_id;
    }
    public function restore(User $user, Post $post){
        return $user->hasRole('admin') || $user->id === $post->user_id;
    }
}
