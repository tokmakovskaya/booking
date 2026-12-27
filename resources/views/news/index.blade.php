@extends('layouts.app')

@section('title', 'Новости')
@section('content')
<section class="feed">
    <h1>Новости<em>.</em></h1>
    <div class="row g-4">
        @forelse ($items as $item)
            <article class="col-md-6 col-lg-4">
                <a class="story" href="{{ route('news.show', $item->id) }}">
                    @include('news.art', ['variant' => $item->id % 3])
                    <time datetime="{{ $item->published_at->toAtomString() }}">{{ $item->published_at->locale('ru')->isoFormat('D MMMM YYYY') }}</time>
                    <h2>{{ $item->title }}</h2>
                    <p>{{ $item->preview }}</p>
                    <span class="read">Читать <span aria-hidden="true">→</span></span>
                </a>
            </article>
        @empty
            <p>Новостей пока нет.</p>
        @endforelse
    </div>
</section>
@endsection
