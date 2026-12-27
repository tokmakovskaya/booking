@extends('layouts.app')

@section('title', $item->title)
@section('content')
<article class="detail">
    <a class="read" href="{{ route('news.index') }}">← Все новости</a>
    <div class="row align-items-center g-5">
        <div class="col-lg-7">
            <time datetime="{{ $item->published_at->toAtomString() }}">{{ $item->published_at->locale('ru')->isoFormat('D MMMM YYYY') }}</time>
            @include('news.source')
            <h1>{{ $item->title }}</h1>
            <p class="lead">{{ $item->preview }}</p>
            <div class="copy">{{ $item->content }}</div>
        </div>
        <div class="col-lg-5">@include('news.art', ['variant' => $item->id % 3])</div>
    </div>
</article>
@endsection
