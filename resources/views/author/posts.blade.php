@extends('layouts.app')

@section('title', 'Посты автора ' . $author->name)

@section('content')
<h1>Посты автора {{ $author->name }}</h1>

@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
            <p>{{ Str::limit(strip_tags($post->content), 150) }}</p>
        </div>
    </div>
@endforeach

{{ $posts->links() }}
@endsection
