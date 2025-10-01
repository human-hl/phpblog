@extends('layouts.admin')

@section('title', 'Категории')

@section('content')
<h1>Категории</h1>

<form action="{{ route('admin.categories.store') }}" method="POST" class="mb-3">
    @csrf
    <input type="text" name="name" class="form-control mb-2" placeholder="Название категории">
    <button class="btn btn-success">Добавить</button>
</form>

@foreach($categories as $category)
    <div class="d-flex justify-content-between align-items-center border p-2 mb-2">
        <span>{{ $category->name }}</span>
        <div>
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="d-inline">
                @csrf @method('PUT')
                <input type="text" name="name" value="{{ $category->name }}" class="form-control d-inline w-auto">
                <button class="btn btn-sm btn-warning">Обновить</button>
            </form>
            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Удалить</button>
            </form>
        </div>
    </div>
@endforeach
@endsection
