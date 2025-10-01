@extends('layouts.admin')

@section('title', 'Посты')

@section('content')
<h1>Управление постами</h1>
<a href="{{ route('admin.posts.create') }}" class="btn btn-success mb-3">Создать пост</a>

@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h3>{{ $post->title }}</h3>
            <small>Автор: {{ $post->user->name }}</small><br>
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">Редактировать</a>
            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Удалить</button>
            </form>
        </div>
    </div>
@endforeach

{{ $posts->links() }}
@endsection
