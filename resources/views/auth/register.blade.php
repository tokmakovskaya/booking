@extends('layouts.app')

@section('title', 'Регистрация')
@section('content')
<section class="auth">
    <h1>Регистрация<em>.</em></h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        @foreach (['name' => 'Имя', 'email' => 'Электронная почта'] as $field => $label)
            <div class="mb-3">
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $field }}"
                       type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field) }}"
                       class="form-control @error($field) is-invalid @enderror" maxlength="255" required>
                @error($field) <div class="invalid-feedback" role="alert">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror" aria-describedby="hint">
            <div class="form-text" id="hint">Не меньше 8 символов</div>
            @error('password') <div class="invalid-feedback" role="alert">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Повторите пароль</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                   class="form-control" required minlength="8" autocomplete="new-password">
        </div>
        <button class="pill w-100" type="submit">Создать аккаунт</button>
    </form>
    <p class="text-center mt-4">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
</section>
@endsection
