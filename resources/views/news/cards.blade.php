<div class="row g-4">
    @forelse ($items as $item)
        <article class="col-md-6 col-lg-4">
            <div class="story align-items-start">
                @include('news.art', ['variant' => $item->id % 3])
                <time datetime="{{ $item->published_at->toAtomString() }}">{{ $item->published_at->locale('ru')->isoFormat('D MMMM YYYY') }}</time>
                @include('news.source')
                <h2><a href="{{ route('news.show', $item) }}">{{ $item->title }}</a></h2>
                <p>{{ $item->preview }}</p>
                <a class="read" href="{{ route('news.show', $item) }}">Читать <span aria-hidden="true">→</span></a>
            </div>
        </article>
    @empty
        <p>Новостей пока нет.</p>
    @endforelse
</div>
