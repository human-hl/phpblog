@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Создать пользователя</h1>

<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label>Имя</label>
        <input type="text" name="name" class="border p-2 w-full" value="{{ old('name') }}">
    </div>
    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email" class="border p-2 w-full" value="{{ old('email') }}">
    </div>
    <div class="mb-4">
        <label>Пароль</label>
        <input type="password" name="password" class="border p-2 w-full">
    </div>
    <div class="mb-4">
        <label>Роль</label>
        <select name="role_id" class="border p-2 w-full">
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Сохранить</button>
</form>
@endsection
