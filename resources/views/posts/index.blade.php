@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Последние посты</h1>

        @if ($posts->count())
            <div class="list-group">
                @foreach ($posts as $post)
                    <div class="list-group-item mb-3">
                        <h3>
                            <a href="{{ route('posts.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p class="text-muted">
                            Автор: 
                           @if($post->author)
    <a href="{{ route('author.show', $post->author->id) }}">
        {{ $post->author->name }}
    </a>
@else
    <span class="text-muted">Неизвестный автор</span>
@endif

                            | Опубликовано: {{ $post->published_at->format('d.m.Y H:i') }}
                        </p>

                        <p>{{ Str::limit($post->body ?? $post->content, 200) }}</p>

                        <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm">
                            Читать далее
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @else
            <p>Постов пока нет.</p>
        @endif
    </div>
@endsection
