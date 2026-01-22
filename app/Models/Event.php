<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'location',
        'description',
        'price',
        'guest_count',
        'event_date',
    ];

    public function booking()
    {
        return $this->hasMany(EventBooking::class);
    }
}
