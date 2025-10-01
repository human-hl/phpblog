@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Создать категорию</h1>
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button class="btn btn-success">Сохранить</button>
    </form>
</div>
@endsection
