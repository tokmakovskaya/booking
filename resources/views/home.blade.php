@extends('layouts.app')
@section('title', 'Мои записи')
@section('content')
<section class="feed">
    <p class="kicker">Личный кабинет · {{ auth()->user()->name }}</p>
    <h1>Мои записи<em>.</em></h1>
    @if (session('status')) <p class="alert alert-success">{{ session('status') }}</p> @endif
    @if ($errors->any()) <p class="alert alert-danger">{{ $errors->first() }}</p> @endif
    <a class="read mb-4" href="{{ route('businesses.index') }}">Новая запись →</a>
    @forelse ($items as $item)
        @php($business = $item->service->business)
        <article class="sheet service-line">
            <div>
                <p class="kicker">{{ $item::LABELS[$item->status] }} · № {{ $item->id }}</p>
                <h2>{{ $item->service->name }} · {{ $item->price }} ₽</h2>
                <p>{{ $business->name }} · {{ $item->specialist->name }}</p>
                <b>{{ $item->starts_at->setTimezone($business->timezone)->format('d.m.Y · H:i') }} – {{ $item->ends_at->setTimezone($business->timezone)->format('H:i') }} ({{ $business->timezone }})</b>
                <p class="mt-2 mb-0">{{ $business->address }} · {{ $business->phone }}</p>
            </div>
            @if ($item->starts_at->isFuture() && in_array($item->status, ['pending','confirmed']))
                <form method="post" action="{{ route('appointments.cancel', $item) }}" onsubmit="return confirm('Отменить запись?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-danger">Отменить запись</button>
                </form>
            @endif
        </article>
    @empty
        <p>У вас пока нет записей. Выберите услугу в каталоге.</p>
    @endforelse
    {{ $items->links() }}
</section>
@endsection
