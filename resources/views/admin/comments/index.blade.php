@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Комментарии</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Автор</th>
                <th>Пост</th>
                <th>Комментарий</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comments as $comment)
            <tr>
                <td>{{ $comment->id }}</td>
                <td>{{ $comment->user->name }}</td>
                <td>{{ $comment->post->title }}</td>
                <td>{{ $comment->content }}</td>
                <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить комментарий?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
