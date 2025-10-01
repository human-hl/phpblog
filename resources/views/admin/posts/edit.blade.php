@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
<h1 class="text-2xl font-bold mb-4">Редактировать пост</h1>

<form action="{{ route('admin.posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block mb-1 font-medium">Название</label>
        <input type="text" name="title" class="w-full border px-3 py-2 rounded" value="{{ $post->title }}" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-medium">Содержание</label>
        <textarea name="content" class="w-full border px-3 py-2 rounded" rows="6" required>{{ $post->content }}</textarea>
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Сохранить</button>
</form>
@endsection
