@extends('layouts.app')
@section('title', 'Подтверждение записи')
@section('content')
<section class="feed">
    <a href="{{ route('services.schedule', [$service, 'person'=>$person->id, 'day'=>$start->toDateString()]) }}" class="read mb-4">← Изменить время</a>
    <p class="kicker">Онлайн-запись · Шаг 3 из 3</p>
    <h1>Ваша запись<em>.</em></h1>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="sheet place">
                <h2>{{ $service->name }} · {{ $service->price }} ₽</h2>
                <p>{{ $service->business->name }} · {{ $person->name }}</p>
                <p>{{ $service->business->address }}</p>
                <b>{{ $start->format('d.m.Y · H:i') }} – {{ $start->addMinutes($service->duration_minutes)->format('H:i') }}</b>
                <p>{{ $service->business->timezone }}</p>
            </div>
        </div>
        <form class="col-md-6" method="post" action="{{ route('appointments.store') }}">
            @csrf
            @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="specialist_id" value="{{ $person->id }}">
            <input type="hidden" name="start" value="{{ $start->timestamp }}">
            <label class="d-block mb-3">Телефон для связи
                <input class="form-control mt-2" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="32" required>
            </label>
            <label class="d-block mb-3">Комментарий (необязательно)
                <textarea class="form-control mt-2" rows="3" name="comment" maxlength="1000">{{ old('comment') }}</textarea>
            </label>
            <button class="pill">Подтвердить запись</button>
        </form>
    </div>
</section>
@endsection
