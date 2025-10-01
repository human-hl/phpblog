@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<h1>Мои посты</h1>

<a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Создать пост</a>

@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h3>{{ $post->title }}</h3>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Редактировать</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Удалить</button>
            </form>
        </div>
    </div>
@endforeach

{{ $posts->links() }}
@endsection
