@extends('layouts.app')

@section('title', 'Создать пост')

@section('content')
<h1 class="text-2xl font-bold mb-4">Создать новый пост</h1>

<form action="{{ route('admin.posts.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label class="block mb-1 font-medium">Название</label>
        <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-medium">Содержание</label>
        <textarea name="content" class="w-full border px-3 py-2 rounded" rows="6" required></textarea>
    </div>
    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Создать</button>
</form>
@endsection
