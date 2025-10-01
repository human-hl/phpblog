@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать категорию</h1>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
        </div>
        <button class="btn btn-success">Обновить</button>
    </form>
</div>
@endsection
