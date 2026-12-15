<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use App\Models\TouristDestination;
use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffWorkspaceController extends Controller
{
    public function adminAccessDenied(): View
    {
        return view('staff.admin-access');
    }

    public function dashboard(): View
    {
        return view('staff.dashboard', [
            'destinationCount' => TouristDestination::query()->count(),
            'publishedDestinationCount' => TouristDestination::query()->where('is_published', true)->count(),
            'publicTripCount' => Trip::query()->where('is_public', true)->count(),
            'openSupportCount' => SupportRequest::query()->where('status', 'open')->count(),
        ]);
    }

    public function destinations(): View
    {
        return view('staff.destinations', ['destinations' => TouristDestination::query()->orderBy('name')->paginate(20)]);
    }

    public function storeDestination(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'region_name' => ['required', 'string', 'max:120'],
            'province_name' => ['nullable', 'string', 'max:120'], 'municipality_name' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'], 'summary' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string'], 'source_url' => ['required', 'url', 'max:2000'],
            'source_name' => ['required', 'string', 'max:255'], 'is_published' => ['nullable', 'boolean'],
        ]);
        $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(5));
        $validated['is_published'] = $request->boolean('is_published');
        $destination = TouristDestination::query()->create($validated);
        $this->recordAuditEvent($request, 'destination_added', 'Added destination "'.$destination->name.'" (ID '.$destination->id.').');

        return back()->with('status', 'Destination added.');
    }

    public function updateDestination(Request $request, TouristDestination $destination): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'region_name' => ['required', 'string', 'max:120'],
            'province_name' => ['nullable', 'string', 'max:120'], 'municipality_name' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'], 'summary' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string'], 'source_url' => ['required', 'url', 'max:2000'],
            'source_name' => ['required', 'string', 'max:255'], 'is_published' => ['required', Rule::in(['0', '1'])],
        ]);
        $destination->update($validated);
        $this->recordAuditEvent($request, 'destination_edited', 'Edited destination "'.$destination->name.'" (ID '.$destination->id.').');

        return back()->with('status', 'Destination updated.');
    }

    public function community(): View
    {
        return view('staff.community', ['trips' => Trip::query()->where('is_public', true)->with('user:id,name,email')->latest('updated_at')->paginate(25)]);
    }

    public function moderateTrip(Request $request, Trip $trip): RedirectResponse
    {
        $request->validate(['is_public' => ['required', Rule::in(['0'])]]);
        abort_unless($trip->is_public, 404);
        $trip->update(['is_public' => false]);
        $this->recordAuditEvent($request, 'itinerary_moderated', 'Removed trip "'.$trip->name.'" (ID '.$trip->id.') from the community.');

        return back()->with('status', 'Itinerary visibility updated.');
    }
}
