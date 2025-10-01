@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Админ-панель</h1>
    <p>Добро пожаловать, {{ auth()->user()->name }}!</p>

    <ul>
        <li><a href="{{ route('admin.posts.index') }}">Управление постами</a></li>
        <li><a href="{{ route('admin.categories.index') }}">Категории</a></li>
        <li><a href="{{ route('admin.tags.index') }}">Теги</a></li>
        <li><a href="{{ route('admin.users.index') }}">Пользователи</a></li>
    </ul>
</div>
@endsection
