@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Мои посты</h1>
    <a href="{{ route('account.posts.create') }}" class="btn btn-primary mb-3">Создать пост</a>

    <table class="table">
        <thead>
            <tr>
                <th>Заголовок</th>
                <th>Категория</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->category->name ?? '-' }}</td>
                <td>{{ $post->is_published ? 'Опубликован' : 'Черновик' }}</td>
                <td>
                    <a href="{{ route('account.posts.edit', $post) }}" class="btn btn-sm btn-warning">Редактировать</a>
                    <form action="{{ route('account.posts.destroy', $post) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $posts->links() }}
</div>
@endsection
