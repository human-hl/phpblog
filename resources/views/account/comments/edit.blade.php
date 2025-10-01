@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать комментарий</h1>

    <form action="{{ route('account.comments.update', $comment) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="content" class="form-label">Комментарий</label>
            <textarea name="content" id="content" class="form-control" rows="4" required>{{ old('content', $comment->content) }}</textarea>
            @error('content')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="{{ route('account.comments.index') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection
