<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Event;
use App\Http\Resources\EventResource;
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

        return (new EventResource($event))
            ->reponse()
            ->setStatusCode(201);
    }

    public function index()
    {
        $today = Carbon::today();

        $events = Cache::remember('events_from_today', 60,                       
        function () use ($today) {
            return Event::whereDate('event_date', '>=', $today)
                ->paginate(10);
        }
    );

        return EventResource::collection($events);
    }

    public function show(Event $event)
    {
        return new EventResource($event);
    }
}
