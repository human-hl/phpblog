@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать тег</h1>
    <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" value="{{ $tag->name }}" class="form-control" required>
        </div>
        <button class="btn btn-success">Обновить</button>
    </form>
</div>
@endsection
