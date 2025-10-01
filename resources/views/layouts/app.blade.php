<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Блог')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Мой Блог</a>
        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                @role('admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.posts.index') }}">Админка</a></li>
                @endrole
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-link nav-link">Выход</button>
                    </form>
                </li>
            @else
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
            @endauth
        </ul>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>
