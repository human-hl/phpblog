@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
    <p class="text-gray-500 mb-4">
        Автор: {{ $post->author->name }} | Категория: {{ $post->category->name }}
    </p>
    <div class="prose">
        {!! $post->body !!}
    </div>
</article>
@endsection
