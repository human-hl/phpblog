<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use Illuminate\Support\Str;

class AdminTagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:2|max:100',
        ]);

        Tag::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
        ]);

        return back()->with('success', 'Тег добавлен.');
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'title' => 'required|min:2|max:100',
        ]);

        $tag->update([
            'title' => $data['title'],
            'slug' => \Str::slug($data['title']),
        ]);

        return back()->with('success', 'Тег обновлён.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', 'Тег удалён.');
    }
}

