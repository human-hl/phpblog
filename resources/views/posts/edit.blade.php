@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
<h1>Редактировать пост</h1>

<form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <input type="text" name="title" class="form-control mb-2" value="{{ $post->title }}">
    <textarea name="content" class="form-control mb-2" rows="5">{{ $post->content }}</textarea>

    <select name="category_id" class="form-control mb-2">
        <option value="">-- Выберите категорию --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @if($post->category_id == $category->id) selected @endif>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <label>Теги:</label>
    <div class="mb-2">
        @foreach($tags as $tag)
            <label class="me-2">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                    @if($post->tags->contains($tag->id)) checked @endif>
                {{ $tag->name }}
            </label>
        @endforeach
    </div>

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-primary">Обновить</button>
</form>
@endsection
