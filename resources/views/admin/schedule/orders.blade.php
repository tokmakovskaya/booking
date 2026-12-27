@if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="box box-primary">
    <div class="box-body">
        <form class="form-inline" action="{{ route('admin.orders') }}">
            <select name="person" class="form-control">
                <option value="">Все специалисты</option>
                @foreach($people as $p)
                    <option value="{{ $p->id }}" @selected(request('person') == $p->id)>{{ $p->name }} · {{ $p->business->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control">
                <option value="">Все статусы</option>
                @foreach(\App\Models\Booking\Appointment::LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label>Дата UTC <input type="date" name="date" class="form-control" value="{{ request('date') }}"></label>
            <button class="btn btn-primary">Показать</button>
            <a class="btn btn-default" href="{{ route('admin.orders') }}">Сбросить</a>
        </form>
        <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>№</th><th>Клиент</th><th>Визит</th><th>Время предприятия</th><th>Статус</th><th>Обработка</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                @php($business = $item->service->business)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->name }}<br>{{ $item->phone }}<br>{{ $item->comment }}</td>
                    <td>{{ $business->name }} · {{ $item->specialist->name }}<br>{{ $item->service->name }} · {{ $item->price }} ₽</td>
                    <td>{{ $item->starts_at->setTimezone($business->timezone)->format('d.m.Y H:i') }} – {{ $item->ends_at->setTimezone($business->timezone)->format('H:i') }}</td>
                    <td>{{ $item::LABELS[$item->status] }}</td>
                    <td>
                        @if(in_array($item->status, ['pending','confirmed']))
                            <form method="post" action="{{ route('admin.orders.process',$item) }}" data-pjax="0">
                                @csrf @method('PATCH')
                                @if($item->status === 'pending')
                                    <button class="btn btn-primary btn-sm" name="status" value="confirmed">Подтвердить</button>
                                @elseif($item->ends_at->isPast())
                                    <button class="btn btn-success btn-sm" name="status" value="completed">Завершить</button>
                                @endif
                                <button class="btn btn-default btn-sm" name="status" value="cancelled" onclick="return confirm('Отменить запись?')">Отменить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Записей нет.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        {{ $items->links('pagination::bootstrap-4') }}
    </div>
</div>
