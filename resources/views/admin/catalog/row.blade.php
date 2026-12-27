<form method="POST" action="{{ route($prefix.($archived ? '.restore' : '.destroy'), $id) }}"
      style="display:inline" onsubmit="return confirm('{{ $archived ? 'Восстановить запись?' : 'Переместить запись в архив?' }}')">
    @csrf
    @unless ($archived)
        @method('DELETE')
        <a class="btn btn-default btn-xs" href="{{ route($prefix.'.show', $id) }}">Просмотр</a>
        <a class="btn btn-primary btn-xs" href="{{ route($prefix.'.edit', $id) }}">Изменить</a>
    @endunless
    <button type="submit" class="btn btn-default btn-xs">{{ $archived ? 'Восстановить' : 'В архив' }}</button>
</form>
