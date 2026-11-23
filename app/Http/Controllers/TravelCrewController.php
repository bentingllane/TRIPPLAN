<?php

namespace App\Http\Controllers;

use App\Models\Trip;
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

    public function storeMessage(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $trip->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('trips.crew', $trip)->withFragment('crew-message-form');
    }
}
