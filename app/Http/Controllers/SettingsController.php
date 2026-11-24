<?php

namespace App\Http\Controllers;

use App\Models\TouristDestination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $regions = TouristDestination::query()
            ->where('is_published', true)
            ->whereNotNull('region_name')
            ->distinct()
            ->orderBy('region_name')
            ->pluck('region_name');

        $preferences = array_merge([
            'default_region' => 'all',
            'default_experience' => 'all',
            'default_trip_length' => 5,
            'default_travelers' => 4,
            'default_travel_style' => 'adventure',
        ], $request->user()->preferences ?? []);

        return view('settings.index', compact('regions', 'preferences'));
    }

    public function update(Request $request): RedirectResponse
    {
        $regions = TouristDestination::query()
            ->where('is_published', true)
            ->whereNotNull('region_name')
            ->distinct()
            ->pluck('region_name')
            ->all();

        $validated = $request->validate([
            'default_region' => ['required', 'string', Rule::in(['all', ...$regions])],
            'default_experience' => ['required', 'string', Rule::in(['all', 'food', 'adventure', 'mountain', 'sea', 'hotels', 'spa', 'art', 'history'])],
            'default_trip_length' => ['required', 'integer', 'between:2,14'],
            'default_travelers' => ['required', 'integer', 'between:1,20'],
            'default_travel_style' => ['required', Rule::in(['relaxed', 'adventure', 'culture'])],
        ]);

        $request->user()->forceFill(['preferences' => $validated])->save();

        return redirect()->route('settings.index')->with('settings_status', 'Your trip planning preferences have been saved.');
    }
}
