@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Мои комментарии</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Пост</th>
                <th>Комментарий</th>
                <th>Создан</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr>
                    <td>{{ $comment->post->title ?? '-' }}</td>
                    <td>{{ Str::limit($comment->content, 50) }}</td>
                    <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('account.comments.edit', $comment) }}" class="btn btn-sm btn-warning">Редактировать</a>
                        <form action="{{ route('account.comments.destroy', $comment) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить комментарий?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">У вас пока нет комментариев</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $comments->links() }}
</div>
@endsection
