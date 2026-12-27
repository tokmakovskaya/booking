<?php

namespace App\Models\Booking;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkInterval extends Model
{
    protected $fillable = [
        'specialist_id',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'immutable_datetime',
        'ends_at' => 'immutable_datetime',
    ];

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class)->withTrashed();
    }
}
