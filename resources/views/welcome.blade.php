@extends('layouts.app')

@section('content')
<section class="intro">
    <div>
        <p class="kicker">Онлайн-запись на услуги</p>
        <h1>У каждого<br>своё <em>время.</em></h1>
        <p class="lead">Следите за расписанием специалистов, новыми услугами и изменениями в графике работы.</p>
        <a href="{{ route('news.index') }}" class="pill large">Смотреть новости <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-art">@include('news.art', ['variant' => 2])</div>
</section>
@endsection
