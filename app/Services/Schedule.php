<?php

namespace App\Services;

use App\Models\Booking\Appointment;
use App\Models\Booking\Business;
use App\Models\Booking\Service;
use App\Models\Booking\Specialist;
use App\Models\Booking\WorkInterval;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Schedule
{
    private const BUSY = ['pending', 'confirmed'];

    public function slots(Service $service, Specialist $person, CarbonImmutable $day): array
    {
        $from = $day->startOfDay()->utc();
        $to = $day->startOfDay()->addDay()->utc();
        $shifts = $person->workIntervals()->where('starts_at', '<', $to)
            ->where('ends_at', '>', $from)->orderBy('starts_at')->get();
        $busy = $person->appointments()->whereIn('status', self::BUSY)
            ->where('starts_at', '<', $to->addMinutes($service->duration_minutes))
            ->where('ends_at', '>', $from)->get();
        $times = [];
        foreach ($shifts as $shift) {
            for ($start = $shift->starts_at; $start < $to; $start = $start->addMinutes(15)) {
                $end = $start->addMinutes($service->duration_minutes);
                if ($end > $shift->ends_at) {
                    break;
                }
                if ($start < $from || ! $start->isFuture()) {
                    continue;
                }
                if (! $busy->contains(fn ($a) => $a->starts_at < $end && $a->ends_at > $start)) {
                    $times[$start->timestamp] = $start->setTimezone($day->timezone);
                }
            }
        }

        return $times;
    }

    public function book(User $user, array $data): Appointment
    {
        return DB::transaction(function () use ($user, $data) {
            // All writers for a specialist acquire this lock before checking availability.
            $person = Specialist::lockForUpdate()->findOrFail($data['specialist_id']);
            $service = Service::lockForUpdate()->findOrFail($data['service_id']);
            $business = Business::lockForUpdate()->findOrFail($service->business_id);
            $start = CarbonImmutable::createFromTimestampUTC($data['start'])->setTimezone($business->timezone);
            if (! $person->is_active || ! $service->is_active || ! $business->is_active
                || $person->business_id !== $business->id
                || ! $service->specialists()->whereKey($person->id)->exists()
                || ! isset($this->slots($service, $person, $start)[$start->timestamp])) {
                throw ValidationException::withMessages(['start' => 'Это время уже недоступно. Выберите другое.']);
            }

            return $user->appointments()->create([
                'service_id' => $service->id, 'specialist_id' => $person->id,
                'starts_at' => $start->utc(), 'ends_at' => $start->utc()->addMinutes($service->duration_minutes),
                'price' => $service->price, 'phone' => $data['phone'], 'comment' => $data['comment'] ?? null,
            ]);
        }, 3);
    }

    public function shift(int $personId, ?int $id, ?array $data): void
    {
        DB::transaction(function () use ($personId, $id, $data) {
            $person = Specialist::withTrashed()->lockForUpdate()->findOrFail($personId);
            $shift = $id ? $person->workIntervals()->findOrFail($id) : new WorkInterval;
            if ($id && $person->appointments()->whereIn('status', self::BUSY)
                ->where('starts_at', '<', $shift->ends_at)->where('ends_at', '>', $shift->starts_at)->exists()) {
                throw ValidationException::withMessages(['shift' => 'В смене есть записи. Сначала обработайте их.']);
            }
            if (! $data) {
                $shift->delete();

                return;
            }
            $zone = $person->business->timezone;
            $start = CarbonImmutable::parse($data['day'].' '.$data['start'], $zone)->utc();
            $end = CarbonImmutable::parse($data['day'].' '.$data['end'], $zone)->utc();
            $overlap = $person->workIntervals()->when($id, fn ($q) => $q->whereKeyNot($id))
                ->where('starts_at', '<', $end)->where('ends_at', '>', $start)->exists();
            if ($end <= $start || $overlap) {
                throw ValidationException::withMessages(['shift' => 'Проверьте границы смены и пересечения с расписанием.']);
            }
            $shift->fill(['starts_at' => $start, 'ends_at' => $end]);
            $person->workIntervals()->save($shift);
        });
    }

    public function changeStatus(Appointment $appointment, string $next, bool $client = false): void
    {
        DB::transaction(function () use ($appointment, $next, $client) {
            Specialist::withTrashed()->lockForUpdate()->findOrFail($appointment->specialist_id);
            $item = Appointment::lockForUpdate()->findOrFail($appointment->id);
            $allowed = match ($next) {
                'cancelled' => in_array($item->status, self::BUSY, true) && (! $client || $item->starts_at->isFuture()),
                'confirmed' => ! $client && $item->status === 'pending',
                'completed' => ! $client && $item->status === 'confirmed' && $item->ends_at->isPast(),
                default => false,
            };
            if (! $allowed) {
                throw ValidationException::withMessages(['status' => 'Для этой записи действие недоступно.']);
            }
            $item->update(['status' => $next, 'cancelled_at' => $next === 'cancelled' ? now() : null]);
        });
    }
}
