<?php

namespace App\Http\Controllers;

use App\Models\TouristDestination;
use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommunityItineraryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
        ]);
        $searchTerm = trim($filters['q'] ?? '');

        $itineraries = Trip::query()
            ->where('is_public', true)
            ->with('user:id,name')
            ->when($searchTerm !== '', function ($query) use ($searchTerm): void {
                $query->where(function ($searchQuery) use ($searchTerm): void {
                    $searchQuery
                        ->where('name', 'like', '%'.$searchTerm.'%')
                        ->orWhere('destination', 'like', '%'.$searchTerm.'%');
                });
            })
            ->latest('updated_at')
            ->paginate(18)
            ->withQueryString();

        return view('community-itineraries.index', [
            'itineraries' => $itineraries,
            'searchTerm' => $searchTerm,
        ]);
    }

    public function show(Trip $trip): View
    {
        $trip = Trip::query()
            ->where('is_public', true)
            ->with('user:id,name')
            ->findOrFail($trip->id);
        $startDate = $trip->start_date->copy()->startOfDay();
        $dayCount = max(1, (int) $startDate->diffInDays($trip->end_date) + 1);
        $activitySchedule = $trip->activity_schedule ?? [];
        $placeActivitySchedule = $trip->place_activity_schedule ?? [];
        $placeSlugs = collect($activitySchedule)->flatten()->filter(fn (mixed $slug): bool => is_string($slug))->unique();
        $places = TouristDestination::query()
            ->whereIn('slug', $placeSlugs)
            ->get(['slug', 'name', 'category', 'activities'])
            ->keyBy('slug');
        $schedule = [];

        for ($offset = 0; $offset < $dayCount; $offset++) {
            $date = $startDate->copy()->addDays($offset)->toDateString();
            $activities = collect($activitySchedule[$date] ?? [])
                ->map(function (string $slug) use ($places, $placeActivitySchedule, $date): array {
                    $place = $places->get($slug);

                    if (! $place instanceof TouristDestination) {
                        return [];
                    }

                    $suggestions = collect($place->suggestedActivities())->keyBy('key');
                    $keys = $placeActivitySchedule[$date][$slug] ?? [];
                    $selectedActivities = collect($keys)
                        ->map(fn (string $key): ?array => $suggestions->get($key))
                        ->filter()
                        ->map(fn (array $activity): array => [
                            'place' => $place->name,
                            'name' => $activity['name'],
                            'type' => $activity['type'],
                            'estimate' => $activity['estimate'],
                        ])
                        ->values()
                        ->all();

                    if ($selectedActivities === []) {
                        $estimate = $place->estimatedVisitExpense();
                        $selectedActivities[] = [
                            'place' => $place->name,
                            'name' => 'Visit '.$place->name,
                            'type' => $place->category,
                            'estimate' => 'PHP '.number_format($estimate['min']).'–'.number_format($estimate['max']).' per person',
                        ];
                    }

                    return $selectedActivities;
                })
                ->flatten(1)
                ->values()
                ->all();

            if ($offset === 0 && $activities === [] && is_array($trip->activities)) {
                $activities = collect($trip->activities)
                    ->filter(fn (mixed $activity): bool => is_string($activity))
                    ->map(fn (string $activity): array => [
                        'place' => $trip->destination,
                        'name' => $activity,
                        'type' => 'Activity',
                        'estimate' => 'Estimate not available',
                    ])
                    ->values()
                    ->all();
            }

            $schedule[] = ['day' => $offset + 1, 'activities' => $activities];
        }

        return view('community-itineraries.show', [
            'trip' => $trip,
            'schedule' => $schedule,
            'dayCount' => $dayCount,
        ]);
    }

    public function copy(Request $request, Trip $trip): RedirectResponse
    {
        $sourceTrip = Trip::query()
            ->where('is_public', true)
            ->findOrFail($trip->id);
        $sourceStartDate = $sourceTrip->start_date->copy()->startOfDay();
        $dayCount = max(1, (int) $sourceStartDate->diffInDays($sourceTrip->end_date) + 1);
        $startDate = now()->addDays(30)->startOfDay();
        $endDate = $startDate->copy()->addDays($dayCount - 1);
        $sourceActivitySchedule = $sourceTrip->activity_schedule ?? [];
        $sourcePlaceSchedule = $sourceTrip->place_activity_schedule ?? [];
        $activitySchedule = [];
        $placeActivitySchedule = [];

        if (collect($sourceActivitySchedule)->flatten()->isNotEmpty()) {
            for ($offset = 0; $offset < $dayCount; $offset++) {
                $sourceDate = $sourceStartDate->copy()->addDays($offset)->toDateString();
                $targetDate = $startDate->copy()->addDays($offset)->toDateString();
                $activitySchedule[$targetDate] = $sourceActivitySchedule[$sourceDate] ?? [];

                if (isset($sourcePlaceSchedule[$sourceDate])) {
                    $placeActivitySchedule[$targetDate] = $sourcePlaceSchedule[$sourceDate];
                }
            }
        }

        $copy = $request->user()->trips()->create([
            'name' => Str::limit('Copy of '.$sourceTrip->name, 120, ''),
            'destination' => $sourceTrip->destination,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'travelers' => 4,
            'group_budget' => 48000,
            'travel_style' => $sourceTrip->travel_style,
            'activities' => $sourceTrip->activities ?? [],
            'activity_schedule' => $activitySchedule,
            'place_activity_schedule' => $placeActivitySchedule,
            'activity_date' => $startDate->toDateString(),
        ]);
        $this->recordAuditEvent($request, 'trip_copied', 'Copied a public itinerary to trip ID '.$copy->id.'.');

        return redirect()->route('trips.index')->with('trip_saved', 'A copy of '.$sourceTrip->name.' was saved to My Trips.');
    }
}
