@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Посты автора: {{ $author->name }}</h1>
    @foreach($author->posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h2><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <p>{{ Str::limit($post->content, 150) }}</p>
            </div>
        </div>
    @endforeach
</div>
@endsection
