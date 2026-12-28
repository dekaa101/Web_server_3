<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Мой сайт')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite('resources/js/app.js')
</head>
<body>
    <div id="article-notifications"></div>
    <header class="header">
        <div class="container header__inner">
            <a href="{{ route('home') }}" class="logo">Мой сайт</a>
            <nav class="nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
                <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">Новости</a>
                @can('create', App\Models\Article::class)
                    <a href="{{ route('articles.create') }}" class="{{ request()->routeIs('articles.create') ? 'active' : '' }}">Создать новость</a>
                @endcan
                @can('moderator')
                    <a href="{{ route('comments.moderation.index') }}" class="{{ request()->routeIs('comments.moderation.*') ? 'active' : '' }}">Модерация комментариев</a>
                @endcan
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О нас</a>
                <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                @guest
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Вход</a>
                    <a href="{{ route('signup') }}" class="{{ request()->routeIs('signup') ? 'active' : '' }}">Регистрация</a>
                @endguest
                @auth
                    @include('notifications.menu')
                    <span class="nav__user">{{ auth()->user()->name }} <small>({{ auth()->user()->role?->name ?? 'без роли' }})</small></span>
                    <form action="{{ route('logout') }}" method="POST" class="nav__logout">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            Назирбеков Исамагомед Хизриевич, группа 251-321
        </div>
    </footer>
</body>
</html>
