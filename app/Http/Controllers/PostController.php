<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {$posts = Post::where('is_published', true)
    ->with('author') // подгружаем связь
    ->latest('published_at')
    ->paginate(10); Post::where('is_published', true)->latest('published_at')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->with(['comments.user', 'tags', 'author'])
            ->firstOrFail();

        return view('posts.show', compact('post'));
    }

    public function author($id)
    {
        $author = User::findOrFail($id);
        $posts = Post::where('user_id', $id)
            ->where('is_published', true)
            ->latest('published_at')
            ->paginate(10);

        return view('posts.author', compact('author', 'posts'));
    }
}
