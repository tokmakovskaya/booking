<?php

namespace App\Http\Controllers;

use App\Models\Booking\Business;
use App\Models\Booking\Service;
use App\Services\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class BookingController extends BaseController
{
    public function index(Request $request)
    {
        $search = trim($request->string('q')->limit(100, ''));
        $businesses = Business::where('is_active', true)
            ->when($search, fn ($q) => $q->where('name', 'like', "%$search%"))
            ->withCount(['services' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')->paginate(12)->withQueryString();

        return view('booking.index', compact('businesses', 'search'));
    }

    public function show(Business $business)
    {
        abort_unless($business->is_active, 404);
        $services = $business->services()->where('is_active', true)->orderBy('name')->get();

        $items = $business->news()->published()->get();

        return view('booking.show', compact('business', 'services', 'items'));
    }

    public function schedule(Request $request, Service $service, Schedule $schedule)
    {
        abort_unless($service->is_active && $service->business->is_active && ! $service->business->trashed(), 404);
        $people = $service->specialists()->where('business_id', $service->business_id)
            ->where('is_active', true)->orderBy('name')->get();
        $zone = $service->business->timezone;
        $day = CarbonImmutable::tomorrow($zone);
        if ($request->filled('day')) {
            abort_unless(validator($request->query(), ['day' => 'date_format:Y-m-d'])->passes(), 404);
            $day = CarbonImmutable::parse($request->day, $zone);
        }
        $person = $request->filled('person') ? $people->find($request->integer('person')) : $people->first();
        abort_if($request->filled('person') && ! $person, 404);
        $slots = $person ? $schedule->slots($service, $person, $day) : [];

        return view('booking.schedule', compact('service', 'people', 'person', 'day', 'slots', 'zone'));
    }

    public function confirm(Request $request, Schedule $schedule)
    {
        abort_unless(validator($request->query(), ['start' => 'required|integer|between:1,253402300799'])->passes(), 404);
        $service = Service::where('is_active', true)->findOrFail($request->integer('service_id'));
        $person = $service->specialists()->where('is_active', true)->where('business_id', $service->business_id)
            ->findOrFail($request->integer('specialist_id'));
        abort_unless($service->business->is_active && ! $service->business->trashed(), 404);
        $start = CarbonImmutable::createFromTimestampUTC($request->integer('start'))->setTimezone($service->business->timezone);
        if (! isset($schedule->slots($service, $person, $start)[$start->timestamp])) {
            return redirect()->route('services.schedule', [$service, 'person' => $person->id, 'day' => $start->toDateString()])
                ->withErrors(['start' => 'Это время уже занято. Выберите другое.']);
        }

        return view('booking.confirm', compact('service', 'person', 'start'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'service_id' => 'required|integer', 'specialist_id' => 'required|integer',
            'start' => 'required|integer|between:1,253402300799',
            'phone' => ['required', 'string', 'max:32', 'regex:/^\+?(?:[ ()-]*[0-9]){7,15}$/'],
            'comment' => 'nullable|string|max:1000',
        ]);
        $schedule->book($request->user(), $data);

        return redirect()->route('home')->with('status', 'Запись создана. Ожидайте подтверждения.');
    }

    public function cancel(Request $request, int $id, Schedule $schedule)
    {
        $schedule->changeStatus($request->user()->appointments()->findOrFail($id), 'cancelled', true);

        return back()->with('status', 'Запись отменена.');
    }
}
