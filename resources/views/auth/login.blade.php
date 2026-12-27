@extends('layouts.app')

@section('title', 'Вход')
@section('content')
<section class="auth">
    <h1>Вход в кабинет<em>.</em></h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Электронная почта</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email"
                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email') <div class="invalid-feedback" role="alert">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password"
                   name="password" required autocomplete="current-password">
            @error('password') <div class="invalid-feedback" role="alert">{{ $message }}</div> @enderror
        </div>
        <div class="options mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                <label class="form-check-label" for="remember">Запомнить меня</label>
            </div>
            <a href="{{ route('password.request') }}">Забыли пароль?</a>
        </div>
        <button class="pill w-100" type="submit">Войти</button>
    </form>
    <p class="text-center mt-4">Нет аккаунта? <a href="{{ route('register') }}">Регистрация</a></p>
</section>
@endsection
