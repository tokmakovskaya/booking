@extends('layouts.app')
@section('title', $business->name)
@section('content')
<section class="feed">
    <a class="read mb-4" href="{{ route('businesses.index') }}">← Каталог</a>
    <h1>{{ $business->name }}</h1>
    <p class="lead">{{ $business->address }} · {{ $business->phone }}</p>
    @forelse ($services as $service)
        <div class="sheet service-line">
            <div>
                <h2>{{ $service->name }}</h2>
                <p>{{ $service->description }}</p>
                <b>{{ $service->duration_minutes }} мин · {{ $service->price }} ₽</b>
            </div>
            <a class="pill" href="{{ route('services.schedule', $service) }}">Выбрать время →</a>
        </div>
    @empty
        <p>Доступных услуг пока нет.</p>
    @endforelse
    @if ($items->isNotEmpty())
        <h2 class="mt-5 mb-4">Новости предприятия</h2>
        @include('news.cards')
    @endif
</section>
@endsection
