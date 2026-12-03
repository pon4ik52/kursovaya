<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель') — Стая</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=admin-20261202">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=20261203-pagination-row">
</head>
<body class="admin-page">
    <header class="admin-header">
        <a class="admin-brand" href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="Стая"></a>
        <nav class="admin-nav" aria-label="Разделы панели">
            <a href="{{ route('admin.index') }}">Обзор</a>
            <a href="{{ route('admin.breeds.index') }}">Породы</a>
            <a href="{{ route('admin.prices.index') }}">Прайс</a>
            <a href="{{ route('admin.specialists.index') }}">Специалисты</a>
            <a href="{{ route('admin.bookings.index') }}">Заявки</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-link-button" type="submit">Выйти</button></form>
    </header>
    <main class="admin-main">
        <div class="admin-page-heading">
            <div><p class="admin-kicker">Груминг-центр «Стая»</p><h1>@yield('heading', 'Админ-панель')</h1></div>
            <span class="admin-user">{{ auth()->user()->name }}</span>
        </div>
        @if (session('success'))<div class="admin-alert success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="admin-alert error">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="admin-alert error">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
    <footer class="admin-footer"><span>Администрирование сайта</span><a href="{{ route('home') }}">Вернуться на сайт</a></footer>
</body>
</html>
