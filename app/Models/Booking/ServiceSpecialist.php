<?php

namespace App\Models\Booking;

use DomainException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ServiceSpecialist extends Pivot
{
    public $incrementing = true;

    protected $table = 'service_specialist';

    protected $fillable = [
        'service_id',
        'specialist_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $link) {
            $service = Service::findOrFail($link->service_id);
            $specialist = Specialist::findOrFail($link->specialist_id);

            if ($service->business_id !== $specialist->business_id) {
                throw new DomainException('Услуга и специалист должны относиться к одному предприятию.');
            }
        });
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
