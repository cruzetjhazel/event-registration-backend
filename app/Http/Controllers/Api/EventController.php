<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\EventResource;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        if($events->count() > 0)
        {
            return EventResource::collection($events);
        }
        else
        {
            return response()->json(['message' => 'No record available'], 200);
        }

    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
                            'title' => 'required|string|max:255',
                            'description' => 'required|string',
                            'event_date' => 'required|date',
                            'time' => 'required|string|max:255',
                            'location' => 'required|string|max:255',
                            'capacity' => 'required|integer',
                            'status' => 'required|string|max:255',
                        ]);
        if($validator->fails())
        {
            return response()->json([
                'message' => 'All fields are mandatory',
                'error' => $validator->messages(),
            ], 422);
        }
        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'time' => $request->time,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Event Created Successfully',
            'data' => new EventResource($event)
        ],200);
    }

    public function show(Event $event)
    {
        return new EventResource($event);
    }

    public function update(Request $request, Event $event)
    {
        $validator = Validator::make($request->all(),[
                            'title' => 'required|string|max:255',
                            'description' => 'required|string',
                            'event_date' => 'required|date',
                            'time' => 'required|string|max:255',
                            'location' => 'required|string|max:255',
                            'capacity' => 'required|integer',
                            'status' => 'required|string|max:255',
                        ]);
        if($validator->fails())
        {
            return response()->json([
                'message' => 'All fields are mandatory',
                'error' => $validator->messages(),
            ], 422);
        }
        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'time' => $request->time,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Event Updated Successfully',
            'data' => new EventResource($event)
        ],200);
    }
    public function destroy(Event $event)
    {
        $event->delete();
        return response()->json([
            'message' => 'Event Deleted Successfully',
        ]);
    }
}
