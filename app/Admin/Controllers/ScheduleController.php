<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Appointment;
use App\Models\Booking\Specialist;
use App\Models\Booking\WorkInterval;
use App\Services\Schedule;
use Encore\Admin\Layout\Content;
use Illuminate\Http\Request;

class ScheduleController
{
    public function index(Request $request, Content $content)
    {
        $people = Specialist::with('business')->orderBy('name')->get();
        $items = WorkInterval::with('specialist.business')
            ->when($request->integer('person'), fn ($q, $id) => $q->where('specialist_id', $id))
            ->orderByDesc('starts_at')->paginate(15)->withQueryString();

        return $content->title('Расписание')->body(view('admin.schedule.index', compact('people', 'items')));
    }

    public function store(Request $request, Schedule $schedule, ?int $id = null)
    {
        $data = $request->validate([
            'specialist_id' => 'required|integer', 'day' => 'required|date_format:Y-m-d',
            'start' => 'required|date_format:H:i', 'end' => 'required|date_format:H:i',
        ]);
        $schedule->shift($data['specialist_id'], $id, $data);
        admin_success('Смена сохранена');

        return back();
    }

    public function destroy(int $id, Schedule $schedule)
    {
        $schedule->shift(WorkInterval::findOrFail($id)->specialist_id, $id, null);
        admin_success('Смена удалена');

        return back();
    }

    public function orders(Request $request, Content $content)
    {
        $people = Specialist::withTrashed()->orderBy('name')->get();
        $items = Appointment::with(['user', 'service.business', 'specialist'])
            ->when($request->integer('person'), fn ($q, $id) => $q->where('specialist_id', $id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('starts_at', $request->date))
            ->orderByDesc('starts_at')->paginate(15)->withQueryString();

        return $content->title('Записи клиентов')->body(view('admin.schedule.orders', compact('items', 'people')));
    }

    public function process(int $id, Request $request, Schedule $schedule)
    {
        $schedule->changeStatus(Appointment::findOrFail($id), $request->string('status')->toString());
        admin_success('Статус изменён');

        return back();
    }
}
