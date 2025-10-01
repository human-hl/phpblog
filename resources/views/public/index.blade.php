@extends('layouts.app')

@section('title', 'Все посты')

@section('content')
<h1 class="text-2xl font-bold mb-4">Все посты</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($posts as $post)
        <div class="p-4 bg-white shadow rounded">
            <h2 class="text-xl font-semibold mb-2">
                <a href="{{ route('post.show.id', $post->id) }}">
                    {{ $post->title }}
                </a>
            </h2>
            <p class="text-gray-600">{{ $post->excerpt }}</p>
        </div>
    @endforeach
</div>

<div class="mt-4">
   $posts = Post::where('is_published', 1)
             ->orderBy('created_at', 'desc')
             ->paginate(10); // 10 постов на страницу

</div>
@endsection
