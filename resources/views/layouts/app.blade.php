<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Онлайн-запись') · Booking</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<header class="mast">
    <nav class="frame d-flex align-items-center" aria-label="Основная навигация">
        <a class="brand" href="{{ url('/') }}">
            <svg width="34" height="34" viewBox="0 0 36 36" aria-hidden="true">
                <rect width="36" height="36" rx="12" fill="#ff714e"/>
                <path d="M9 18l6 6 12-13" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>Booking
        </a>
        <a class="navitem" href="{{ route('businesses.index') }}" @if(request()->routeIs('businesses.*','services.*')) aria-current="page" @endif>Каталог</a>
        <a class="navitem" href="{{ route('news.index') }}" @if(request()->routeIs('news.*')) aria-current="page" @endif>Новости</a>
        @guest
            <a class="pill ms-auto" href="{{ route('login') }}">Войти</a>
        @else
            <a class="navitem ms-auto account" href="{{ route('home') }}">Кабинет</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="pill">Выйти</button>
            </form>
        @endguest
    </nav>
</header>
<main class="frame">@yield('content')</main>
<footer class="frame d-flex justify-content-between"><span>© {{ date('Y') }} Booking</span><span>Онлайн-запись на услуги</span></footer>
</body>
</html>
