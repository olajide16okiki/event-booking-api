<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'guest_count' => 'required|integer|min:1',
            'event_date' => 'required|date',
        ]);

        $event = Event::create($validated);

        return response()->json($event, 201);
    }

    public function index()
    {
        $today = Carbon::today();

        $events = Event::whereDate('event_date', '>=', $today)->get();

        return response()->json($events);
    }

    public function show(Event $event)
    {
        return response()->json([
            'id' => $event->id,
            'name' => $event->name,
            'location' => $event->location,
            'description' => $event->description,
            'price' => $event->price == 0 ? 'free' : $event->price,
            'guest_count' => $event->guest_count,
            'event_date' => $event->event_date,
        ]);
    }
}
