@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Личный кабинет</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Ваш профиль</h5>
            <p><strong>Имя:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Роль:</strong> {{ $user->roles->pluck('name')->join(', ') }}</p>
            <p><strong>Временная зона:</strong> {{ $user->timezone ?? 'UTC' }}</p>
        </div>
    </div>

    <h5>Разделы</h5>
    <ul>
        <li><a href="{{ route('account.posts.index') }}">Мои посты</a></li>
        <li><a href="{{ route('account.comments.index') }}">Мои комментарии</a></li>
    </ul>
</div>
@endsection
