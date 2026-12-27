@extends('layouts.app')
@section('title', 'Выбор времени')
@section('content')
<section class="feed">
    <a class="read mb-4" href="{{ route('businesses.show', $service->business) }}">← {{ $service->business->name }}</a>
    <p class="kicker">Онлайн-запись · Шаг 2 из 3</p>
    <h1>{{ $service->name }}<em>.</em></h1>
    <p class="lead">{{ $service->duration_minutes }} мин · {{ $service->price }} ₽</p>
    @if ($errors->any()) <div class="alert alert-warning">{{ $errors->first() }}</div> @endif
    @if ($person)
        <form class="sheet row g-3 align-items-end mx-0 pt-2" method="get">
            <label class="col-md-5">Специалист
                <select class="form-select mt-2" name="person">
                    @foreach ($people as $p)
                        <option value="{{ $p->id }}" @selected($p->is($person))>{{ $p->name }} · {{ $p->position }}</option>
                    @endforeach
                </select>
            </label>
            <label class="col-md-4">Дата визита
                <input type="date" class="form-control mt-2" name="day" min="{{ today($zone)->toDateString() }}" value="{{ $day->toDateString() }}" required>
            </label>
            <div class="col-md-3"><button class="pill w-100">Показать</button></div>
        </form>
        <h2 class="mt-5">{{ $person->name }} · {{ $day->locale('ru')->isoFormat('D MMMM') }}</h2>
        <p>Местное время · {{ $zone }}</p>
        <div class="d-flex gap-2 flex-wrap">
            @forelse ($slots as $time)
                <a class="slot" href="{{ route('appointments.create', ['service_id'=>$service->id, 'specialist_id'=>$person->id, 'start'=>$time->timestamp]) }}">{{ $time->format('H:i') }}</a>
            @empty
                <p>На эту дату нет свободного времени. Выберите другой день или специалиста.</p>
            @endforelse
        </div>
        @guest <p class="mt-4">Чтобы подтвердить запись, понадобится войти или зарегистрироваться.</p> @endguest
    @else
        <p>Запись к специалистам по этой услуге пока закрыта.</p>
    @endif
</section>
@endsection
