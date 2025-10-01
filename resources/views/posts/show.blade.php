@extends('layouts.app')

@section('title', $post->title)

@section('content')
<h1>{{ $post->title }}</h1>
<p>{!! nl2br(e($post->content)) !!}</p>

<p><strong>Категория:</strong> 
    <a href="{{ route('categories.show', $post->category->slug) }}">
        {{ $post->category->name ?? 'Без категории' }}
    </a>
</p>

<p><strong>Теги:</strong>
    @foreach($post->tags as $tag)
        <a href="{{ route('tags.show', $tag->slug) }}" class="badge bg-secondary">{{ $tag->name }}</a>
    @endforeach
</p>

<hr>
<h3>Комментарии:</h3>
<ul>
    @foreach($post->comments as $comment)
        <li>
            <strong>{{ $comment->user->name }}</strong>: {{ $comment->content }}
            @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->hasRole('admin')))
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            @endif
        </li>
    @endforeach
</ul>

@if(auth()->check())
    <form action="{{ route('comments.store', $post) }}" method="POST">
        @csrf
        <textarea name="content" rows="3" required></textarea>
        <button type="submit">Отправить</button>
    </form>
@endif


@foreach($post->comments as $comment)
    <div class="border p-2 my-2">
        <strong>{{ $comment->user->name ?? 'Гость' }}</strong> 
        <small class="text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
        <p>{{ $comment->content }}</p>
    </div>
@endforeach
@endsection
