@extends('layouts.app')

@section('title', 'Создать пост')

@section('content')
<h1>Создать пост</h1>

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="title" class="form-control mb-2" placeholder="Заголовок">
    <textarea name="content" class="form-control mb-2" rows="5" placeholder="Содержимое"></textarea>
    
    <select name="category_id" class="form-control mb-2">
        <option value="">-- Выберите категорию --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <label>Теги:</label>
    <div class="mb-2">
        @foreach($tags as $tag)
            <label class="me-2"><input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }}</label>
        @endforeach
    </div>

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-success">Сохранить</button>
</form>
@endsection
