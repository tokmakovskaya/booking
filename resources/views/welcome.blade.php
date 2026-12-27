@extends('layouts.app')

@section('content')
<section class="intro">
    <div>
        <p class="kicker">Онлайн-запись на услуги</p>
        <h1>У каждого<br>своё <em>время.</em></h1>
        <p class="lead">Выберите услугу, специалиста и удобное время. Управляйте записями в личном кабинете.</p>
        <a href="{{ route('businesses.index') }}" class="pill large">Выбрать услугу <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-art">@include('news.art', ['variant' => 2])</div>
</section>
<section id="latest" class="feed border-top">
    <div class="d-flex align-items-baseline justify-content-between flex-wrap gap-3 mb-4">
        <h2 class="display-6 fw-bold mb-0">Последние новости<em>.</em></h2>
        <a class="read" href="{{ route('news.index') }}">Все новости <span aria-hidden="true">→</span></a>
    </div>
    @include('news.cards')
</section>
@endsection
