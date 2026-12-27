@extends('layouts.app')
@section('title', 'Каталог')
@section('content')
<section class="feed">
    <p class="kicker">Онлайн-запись · Шаг 1 из 3</p>
    <h1>Куда записаться<em>?</em></h1>
    <form class="d-flex gap-2 mb-4" method="get">
        <input class="form-control" name="q" aria-label="Название предприятия" placeholder="Название предприятия" value="{{ $search }}">
        <button class="pill">Найти</button>
    </form>
    <div class="row g-4">
        @forelse($businesses as $business)
            <div class="col-md-6">
                <a class="sheet place" href="{{ route('businesses.show', $business) }}">
                    <span class="kicker">Услуг: {{ $business->services_count }}</span>
                    <h2>{{ $business->name }}</h2>
                    <p>{{ $business->description }}</p>
                    <p>{{ $business->address }}</p>
                    <span class="read">Выбрать услугу <span>→</span></span>
                </a>
            </div>
        @empty
            <p>Ничего не найдено. <a class="read" href="{{ route('businesses.index') }}">Весь каталог</a></p>
        @endforelse
    </div>
    {{ $businesses->links() }}
</section>
@endsection
