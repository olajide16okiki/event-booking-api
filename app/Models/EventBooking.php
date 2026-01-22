<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    protected $fillable = [
        'event_id',
        'guests_booked',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
