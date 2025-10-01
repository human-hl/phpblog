<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

class PublicController extends Controller {
    public function index(){
        $posts = Post::with('user','category','tags')->published()->latest()->paginate(10);
        $popularTags = Tag::withCount('posts')->orderBy('posts_count','desc')->take(20)->get();
        $categories = Category::withCount('posts')->get();
        return view('public.index', compact('posts','popularTags','categories'));
    }

    public function showPost($slug){
        $post = Post::with('user','category','tags','comments')->where('slug',$slug)->firstOrFail();
        if(!$post->is_published && auth()->id() !== $post->user_id && !auth()->user()?->hasRole('admin')){
            abort(403);
        }
        return view('public.show', compact('post'));
    }

    public function category($slug){
        $category = Category::where('slug',$slug)->firstOrFail();
        $posts = $category->posts()->published()->latest()->paginate(10);
        return view('public.index', compact('posts','category'));
    }

    public function author($id){
        $author = User::findOrFail($id);
        $posts = $author->posts()->published()->latest()->paginate(10);
        return view('public.index', compact('posts','author'));
    }

    public function tag($slug){
        $tag = \App\Models\Tag::where('slug',$slug)->firstOrFail();
        $posts = $tag->posts()->published()->latest()->paginate(10);
        return view('public.index', compact('posts','tag'));
    }
}


