<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:3|max:255',
        ]);

        Category::create([
            'title' => $data['title'],
            'slug' => \Str::slug($data['title']),
        ]);

        return back()->with('success', 'Категория добавлена.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'title' => 'required|min:3|max:255',
        ]);

        $category->update([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
        ]);

        return back()->with('success', 'Категория обновлена.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Категория удалена.');
    }
}
