@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<h1>Последние посты</h1>
@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
            <p>{{ Str::limit($post->content, 200) }}</p>
            <small>Автор: {{ $post->user->name ?? 'Гость' }} | {{ $post->published_at?->format('d.m.Y') }}</small>
        </div>
    </div>
@endforeach
{{ $posts->links() }}
@endsection
