<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\TripMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelCrewController extends Controller
{
    public function show(Request $request, Trip $trip): View
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);

        return view('trips.crew', [
            'trip' => $trip,
            'invitations' => $trip->invitations()->latest()->get(),
            'expenses' => $trip->expenses()->with('user')->latest('expense_date')->limit(8)->get(),
            'activities' => is_array($trip->activities) ? $trip->activities : [],
            'messages' => $trip->messages()->with('user')->latest()->limit(30)->get()->reverse()->values(),
        ]);
    }

    public function storeMessage(Request $request, Trip $trip): RedirectResponse|JsonResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $message = $trip->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);
        $this->recordAuditEvent($request, 'trip_message_sent', 'Sent a crew message to trip ID '.$trip->id.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $this->messageData($message->load('user'))], 201)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        return redirect()->route('trips.crew', $trip)->withFragment('crew-message-form');
    }

    public function messages(Request $request, Trip $trip): JsonResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $messages = $trip->messages()
            ->with('user')
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (TripMessage $message): array => $this->messageData($message));

        return response()->json(['messages' => $messages])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * @return array{id: int, author: string, body: string, created_at: string}
     */
    private function messageData(TripMessage $message): array
    {
        return [
            'id' => $message->id,
            'author' => $message->display_name,
            'body' => $message->body,
            'created_at' => $message->created_at->toIso8601String(),
        ];
    }
}
