@extends('layouts.app')

@section('title', 'Новости')
@section('content')
<section class="feed">
    <h1>Новости<em>.</em></h1>
    @include('news.cards')
</section>
@endsection
