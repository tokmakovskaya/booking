@if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="box box-primary">
    <div class="box-header"><h3 class="box-title">Добавить смену</h3></div>
    <div class="box-body">
        <p>Время местное для каждого предприятия. Для перерыва создайте два отдельных интервала.</p>
        <form class="form-inline" method="post" action="{{ route('admin.shifts.store') }}" data-pjax="0">
            @csrf
            <select class="form-control" name="specialist_id" required aria-label="Специалист">
                @foreach($people as $p)
                    <option value="{{ $p->id }}" @selected(old('specialist_id', request('person')) == $p->id)>{{ $p->name }} · {{ $p->business->name }} ({{ $p->business->timezone }})</option>
                @endforeach
            </select>
            <input type="date" class="form-control" name="day" required value="{{ old('day', now()->addDay()->toDateString()) }}">
            <input type="time" class="form-control" name="start" required value="{{ old('start','10:00') }}"> —
            <input type="time" class="form-control" name="end" required value="{{ old('end','18:00') }}">
            <button class="btn btn-primary">Добавить</button>
        </form>
    </div>
</div>
<div class="box">
    <div class="box-body">
        <form class="form-inline" action="{{ route('admin.shifts') }}">
            <select class="form-control" name="person">
                <option value="">Все специалисты</option>
                @foreach($people as $p)
                    <option value="{{ $p->id }}" @selected(request('person') == $p->id)>{{ $p->name }} · {{ $p->business->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-default">Показать</button>
        </form>
        <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Специалист</th><th>Дата и время смены</th><th>Действие</th></tr></thead>
            <tbody>
            @foreach($items as $item)
                @php($zone = $item->specialist->business->timezone)
                <tr>
                    <td>{{ $item->specialist->name }} · {{ $item->specialist->business->name }}</td>
                    <td>
                        <form class="form-inline" method="post" action="{{ route('admin.shifts.update',$item) }}" data-pjax="0">
                            @csrf @method('PUT')
                            <input type="hidden" name="specialist_id" value="{{ $item->specialist_id }}">
                            <input type="date" class="form-control" name="day" required value="{{ $item->starts_at->setTimezone($zone)->toDateString() }}">
                            <input type="time" class="form-control" name="start" required value="{{ $item->starts_at->setTimezone($zone)->format('H:i') }}"> —
                            <input type="time" class="form-control" name="end" required value="{{ $item->ends_at->setTimezone($zone)->format('H:i') }}">
                            <button class="btn btn-primary">Сохранить</button>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="{{ route('admin.shifts.destroy',$item) }}" data-pjax="0" onsubmit="return confirm('Удалить смену?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-default">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        {{ $items->links('pagination::bootstrap-4') }}
    </div>
</div>
