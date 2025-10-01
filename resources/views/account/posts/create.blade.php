@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Создать пост</h1>
    <form method="POST" action="{{ route('account.posts.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Заголовок</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Категория</label>
            <select name="category_id" class="form-control">
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Теги</label>
            <select name="tags[]" class="form-control" multiple>
                @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Изображение</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Содержимое</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>
        <button class="btn btn-success">Сохранить</button>
    </form>
</div>
@endsection
