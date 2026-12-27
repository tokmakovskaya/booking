<?php

namespace App\Models\Booking;

use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const LABELS = [
        'pending' => 'На рассмотрении',
        'confirmed' => 'Подтверждена',
        'cancelled' => 'Отменена',
        'completed' => 'Завершена',
    ];

    protected $fillable = [
        'user_id',
        'service_id',
        'specialist_id',
        'starts_at',
        'ends_at',
        'price',
        'phone',
        'comment',
        'status',
        'cancelled_at',
    ];

    protected $casts = [
        'starts_at' => 'immutable_datetime',
        'ends_at' => 'immutable_datetime',
        'price' => 'decimal:2',
        'cancelled_at' => 'immutable_datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $appointment) {
            if (!$appointment->isDirty(['service_id', 'specialist_id'])) {
                return;
            }

            $service = Service::findOrFail($appointment->service_id);
            $assigned = $service->specialists()
                ->where('specialists.business_id', $service->business_id)
                ->whereKey($appointment->specialist_id)
                ->exists();

            if (!$assigned) {
                throw new DomainException('Специалист не оказывает выбранную услугу.');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class)->withTrashed();
    }
}
