<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventAvailablityController extends Controller
{
    public function check(Request $request, Event $event){

        //for total capacity of guests for an event
        $totalGuests = $event->guest_count;  
        
        //for number of guests already booked for an event
        $bookedGuests = $event->booking()->sum('guests_booked');

        //for remaining spaces for guests
        $availableGuests = $totalGuests - $bookedGuests;

        //gets the requested number of available spaces for guests from the query string. if not provided, it defaults to 1
        $requestedGuests = $request->query('guest', 1);

        //to decide if event is available for guest
        $isAvailable = $availableGuests >= $requestedGuests;

        return response()->json([
            'event_id' => $event->id,
            'available' => $isAvailable,
            'available_guests' => $availableGuests,
            'requested_guests' => $requestedGuests,
        ]);

    }
}
