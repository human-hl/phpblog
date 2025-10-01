<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|min:3|max:1000',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Комментарий добавлен!');
    }

    public function destroy(Comment $comment)
    {
        if (auth()->id() === $comment->user_id || auth()->user()->hasRole('admin')) {
            $comment->delete();
            return back()->with('success', 'Комментарий удалён!');
        }
        return back()->with('error', 'Нет доступа.');
    }
}
