<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringRequest extends Model
{
    protected $fillable = [
        'customer', 'phone', 'email', 'event_type', 'event_date', 'event_time',
        'venue', 'pax', 'dishes', 'notes', 'service', 'total', 'status',
    ];

    protected $casts = [
        'dishes' => 'array',
        'event_date' => 'date',
    ];

    public const STATUSES = ['Pending quote', 'Confirmed', 'Completed'];

    public function getReferenceAttribute(): string
    {
        return '#CAT-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }
}
