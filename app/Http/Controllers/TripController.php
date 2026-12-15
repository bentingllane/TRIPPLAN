<?php

namespace App\Http\Controllers;

use App\Models\TouristDestination;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TripController extends Controller
{
    public function create(Request $request): View
    {
        $tripOptions = $request->validate([
            'days' => ['nullable', 'integer', 'between:2,14'],
            'destination' => ['nullable', 'string', 'max:255'],
        ]);
        $tripDuration = $tripOptions['days'] ?? ($request->user()->preferences['default_trip_length'] ?? 5);
        $preferences = $request->user()->preferences ?? [];

        $destinations = TouristDestination::query()
            ->where('is_published', true)
            ->orderBy('name')
            ->get(['slug', 'name', 'municipality_name', 'province_name', 'region_name']);

        $destinationOptions = $destinations->map(function (TouristDestination $place): array {
            $location = collect([$place->municipality_name, $place->province_name, $place->region_name])
                ->filter(fn (?string $part): bool => $part !== null && $part !== $place->name)
                ->unique()
                ->implode(', ');

            return [
                'slug' => $place->slug,
                'label' => $place->name.($location !== '' ? ' — '.$location : ''),
                'name' => $place->name,
            ];
        });

        $requestedDestination = trim($tripOptions['destination'] ?? '');
        $requestedName = Str::before($requestedDestination, ',');
        $selectedDestination = $requestedDestination !== ''
            ? $destinations->first(fn (TouristDestination $place): bool => $place->slug === $requestedDestination
                || $place->name === $requestedDestination
                || $place->name === $requestedName
                || Str::startsWith($place->name, $requestedName))
            : null;
        $selectedDestination ??= $destinations->firstWhere('slug', 'el-nido-and-bacuit-bay') ?? $destinations->first();

        return view('trips.create', [
            'destination' => $selectedDestination?->slug ?? '',
            'destinationName' => $selectedDestination?->name ?? '',
            'startDate' => now()->addDays(24)->toDateString(),
            'endDate' => now()->addDays(23 + $tripDuration)->toDateString(),
            'destinations' => $destinationOptions,
            'defaultTravelers' => $preferences['default_travelers'] ?? 4,
            'defaultTravelStyle' => $preferences['default_travel_style'] ?? 'adventure',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'destination' => [
                'required',
                'string',
                Rule::exists('tourist_destinations', 'slug')->where('is_published', true),
            ],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'travelers' => ['required', 'integer', 'min:1', 'max:20'],
            'group_budget' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'travel_style' => ['required', Rule::in(['relaxed', 'adventure', 'culture'])],
        ]);

        $selectedDestination = TouristDestination::query()
            ->where('slug', $validated['destination'])
            ->where('is_published', true)
            ->firstOrFail();
        $locationParts = collect([$selectedDestination->municipality_name, $selectedDestination->province_name])
            ->filter(fn (?string $part): bool => $part !== null && $part !== $selectedDestination->name)
            ->unique()
            ->all();
        $validated['destination'] = $selectedDestination->name.($locationParts !== [] ? ', '.implode(', ', $locationParts) : '');

        $request->session()->put('trip_draft', $validated);
        $request->session()->forget('trip_record_id');

        return redirect()->route('trips.activities');
    }

    public function storeRecommended(Request $request, string $slug): RedirectResponse
    {
        $validated = $request->validate([
            'days' => ['required', 'integer', 'between:1,7'],
        ]);
        $destination = TouristDestination::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();
        $days = (int) $validated['days'];
        $recommendedItinerary = $destination->recommendedItinerary($days);
        $startDate = now()->addDays(30)->startOfDay();
        $endDate = $startDate->copy()->addDays($days - 1);
        $activitySchedule = [];
        $placeActivitySchedule = [];

        foreach ($recommendedItinerary['schedule'] as $dayPlan) {
            $date = $startDate->copy()->addDays($dayPlan['day'] - 1)->toDateString();
            $activitySchedule[$date] = [$destination->slug];
            $placeActivitySchedule[$date][$destination->slug] = array_column($dayPlan['activities'], 'key');
        }

        $location = collect([$destination->municipality_name, $destination->province_name, $destination->region_name])
            ->filter(fn (?string $part): bool => $part !== null && $part !== $destination->name)
            ->unique()
            ->implode(', ');
        $category = strtolower($destination->category);
        $travelStyle = str_contains($category, 'adventure')
            || str_contains($category, 'mountain')
            || str_contains($category, 'beach')
            || str_contains($category, 'waterfall')
                ? 'adventure'
                : (str_contains($category, 'culture') || str_contains($category, 'heritage') || str_contains($category, 'food')
                    ? 'culture'
                    : 'relaxed');

        $trip = $request->user()->trips()->create([
            'name' => $destination->name.' trip',
            'destination' => $destination->name.($location !== '' ? ', '.$location : ''),
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'travelers' => 4,
            'group_budget' => 48000,
            'travel_style' => $travelStyle,
            'activities' => [$destination->name],
            'activity_schedule' => $activitySchedule,
            'place_activity_schedule' => $placeActivitySchedule,
            'activity_date' => $startDate->toDateString(),
        ]);
        $this->recordAuditEvent($request, 'trip_added', 'Added trip "'.$trip->name.'" (ID '.$trip->id.').');

        return redirect()->route('trips.index')->with('trip_saved', $trip->name.' saved to My Trips. Open its itinerary whenever you want to edit the activities.');
    }

    public function activities(Request $request): View|RedirectResponse
    {
        $tripDraft = $request->session()->get('trip_draft');

        if (! is_array($tripDraft)) {
            return redirect()->route('trips.create');
        }

        $days = [];
        $date = Carbon::parse($tripDraft['start_date']);
        $lastDate = Carbon::parse($tripDraft['end_date']);

        while ($date->lte($lastDate)) {
            $days[] = [
                'weekday' => $date->format('D'),
                'day' => $date->format('j'),
                'date' => $date->toDateString(),
                'month' => $date->format('F'),
            ];

            $date->addDay();
        }

        $destinationName = Str::before($tripDraft['destination'], ',');
        $destinationPlace = TouristDestination::query()
            ->where('is_published', true)
            ->where('name', $destinationName)
            ->first();

        if (! $destinationPlace instanceof TouristDestination) {
            $destinationPlace = TouristDestination::query()
                ->where('is_published', true)
                ->where('name', 'like', $destinationName.'%')
                ->first();
        }

        $places = collect();

        if ($destinationPlace instanceof TouristDestination) {
            $places->push($destinationPlace);

            if ($destinationPlace->province_name !== null) {
                $places = $places->merge(TouristDestination::query()
                    ->where('is_published', true)
                    ->where('province_name', $destinationPlace->province_name)
                    ->where('slug', '!=', $destinationPlace->slug)
                    ->orderBy('name')
                    ->get(['slug', 'name', 'region_name', 'province_name', 'municipality_name', 'category', 'summary', 'image_url', 'activities']));
            }

            if ($places->count() < 8) {
                $places = $places->merge(TouristDestination::query()
                    ->where('is_published', true)
                    ->where('region_name', $destinationPlace->region_name)
                    ->whereNotIn('slug', $places->pluck('slug'))
                    ->orderBy('province_name')
                    ->orderBy('name')
                    ->get(['slug', 'name', 'region_name', 'province_name', 'municipality_name', 'category', 'summary', 'image_url', 'activities']));
            }
        } else {
            $places = TouristDestination::query()
                ->where('is_published', true)
                ->orderBy('name')
                ->get(['slug', 'name', 'region_name', 'province_name', 'municipality_name', 'category', 'summary', 'image_url', 'activities']);
        }

        $places = $places->unique('slug')->take(30)->values();
        $defaultDate = $days[min(1, count($days) - 1)]['date'];
        $activitySchedule = $tripDraft['activity_schedule'] ?? [];
        $placeActivitySchedule = $tripDraft['place_activity_schedule'] ?? [];
        $postedSchedule = $request->old('activity_schedule');

        if (is_string($postedSchedule)) {
            $decodedSchedule = json_decode($postedSchedule, true);

            if (is_array($decodedSchedule)) {
                $activitySchedule = $decodedSchedule;
            }
        } elseif (is_array($postedSchedule)) {
            $activitySchedule = $postedSchedule;
        }

        $postedPlaceActivitySchedule = $request->old('place_activity_schedule');

        if (is_string($postedPlaceActivitySchedule)) {
            $decodedPlaceActivitySchedule = json_decode($postedPlaceActivitySchedule, true);

            if (is_array($decodedPlaceActivitySchedule)) {
                $placeActivitySchedule = $decodedPlaceActivitySchedule;
            }
        } elseif (is_array($postedPlaceActivitySchedule)) {
            $placeActivitySchedule = $postedPlaceActivitySchedule;
        }

        $activeDate = (string) $request->old('activity_date', $tripDraft['activity_date'] ?? $defaultDate);
        $validDates = collect($days)->pluck('date')->all();

        if (! in_array($activeDate, $validDates, true)) {
            $activeDate = $defaultDate;
        }

        if ($activitySchedule === [] && ! empty($tripDraft['activities'])) {
            $legacyActivityNames = $tripDraft['activities'];
            $activitySchedule[$activeDate] = $places
                ->whereIn('name', $legacyActivityNames)
                ->pluck('slug')
                ->values()
                ->all();
        }

        $oldSelectedActivities = $request->old('activities');

        if (is_array($oldSelectedActivities)) {
            $activitySchedule[$activeDate] = $oldSelectedActivities;
        }

        $activitySchedule = collect($activitySchedule)
            ->filter(fn ($slugs, $dateKey): bool => in_array((string) $dateKey, $validDates, true) && is_array($slugs))
            ->map(fn (array $slugs): array => array_values(array_unique(array_filter($slugs, 'is_string'))))
            ->all();

        $placeActivitySchedule = collect($placeActivitySchedule)
            ->filter(fn ($placesForDate, $dateKey): bool => in_array((string) $dateKey, $validDates, true) && is_array($placesForDate))
            ->map(fn (array $placesForDate): array => collect($placesForDate)
                ->filter(fn ($activityKeys, $slug): bool => is_string($slug) && is_array($activityKeys))
                ->map(fn (array $activityKeys): array => array_values(array_unique(array_filter($activityKeys, 'is_string'))))
                ->all())
            ->all();

        return view('trips.activities', [
            'trip' => $tripDraft,
            'days' => $days,
            'places' => $places,
            'categories' => $places->pluck('category')->unique()->values(),
            'selectedDate' => $activeDate,
            'activitySchedule' => $activitySchedule,
            'placeActivitySchedule' => $placeActivitySchedule,
            'selectedActivitySlugs' => $activitySchedule[$activeDate] ?? [],
            'selectedPlaceActivitySchedule' => $placeActivitySchedule[$activeDate] ?? [],
        ]);
    }

    public function storeActivities(Request $request): RedirectResponse
    {
        $validActivitySlugs = TouristDestination::query()
            ->where('is_published', true)
            ->pluck('slug')
            ->all();

        $validated = $request->validate([
            'activities' => ['nullable', 'array'],
            'activities.*' => [Rule::in($validActivitySlugs)],
            'activity_schedule' => ['required', 'json', 'max:25000'],
            'place_activity_schedule' => ['nullable', 'json', 'max:50000'],
            'activity_date' => ['required', 'date', 'after_or_equal:'.$request->session()->get('trip_draft.start_date'), 'before_or_equal:'.$request->session()->get('trip_draft.end_date')],
            'next' => ['nullable', Rule::in(['review', 'budget'])],
        ]);

        $tripDraft = $request->session()->get('trip_draft', []);
        $activitySchedule = json_decode($validated['activity_schedule'], true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($activitySchedule)) {
            throw ValidationException::withMessages(['activity_schedule' => 'Your activity selections could not be read. Please choose them again.']);
        }

        $startDate = Carbon::parse($tripDraft['start_date']);
        $endDate = Carbon::parse($tripDraft['end_date']);
        $validDates = [];

        while ($startDate->lte($endDate)) {
            $validDates[] = $startDate->toDateString();
            $startDate->addDay();
        }

        foreach ($activitySchedule as $dateKey => $slugs) {
            if (! is_string($dateKey) || ! in_array($dateKey, $validDates, true) || ! is_array($slugs)) {
                throw ValidationException::withMessages(['activity_schedule' => 'Choose activities for the dates in your trip.']);
            }

            foreach ($slugs as $slug) {
                if (! is_string($slug) || ! in_array($slug, $validActivitySlugs, true)) {
                    throw ValidationException::withMessages(['activity_schedule' => 'One or more selected places are no longer available.']);
                }
            }

            $activitySchedule[$dateKey] = array_values(array_unique($slugs));
        }

        $activeDate = $validated['activity_date'];
        $activitySchedule[$activeDate] = array_values(array_unique($validated['activities'] ?? []));

        $placeActivitySchedule = json_decode($validated['place_activity_schedule'] ?? '{}', true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($placeActivitySchedule)) {
            throw ValidationException::withMessages(['place_activity_schedule' => 'Your activity choices could not be read. Please choose them again.']);
        }

        $selectedPlaceSlugs = collect($activitySchedule)->flatten()->unique()->values();
        $selectedPlaces = TouristDestination::query()
            ->where('is_published', true)
            ->whereIn('slug', $selectedPlaceSlugs)
            ->get(['slug', 'category', 'activities'])
            ->keyBy('slug');

        foreach ($placeActivitySchedule as $dateKey => $placesForDate) {
            if (! is_string($dateKey) || ! in_array($dateKey, $validDates, true) || ! is_array($placesForDate)) {
                throw ValidationException::withMessages(['place_activity_schedule' => 'Choose activities for the dates in your trip.']);
            }

            foreach ($placesForDate as $slug => $selectedActivityKeys) {
                if (! is_string($slug) || ! is_array($selectedActivityKeys)) {
                    throw ValidationException::withMessages(['place_activity_schedule' => 'Choose activities only for selected places.']);
                }

                $place = $selectedPlaces->get($slug);

                if (! in_array($slug, $activitySchedule[$dateKey] ?? [], true) || ! $place instanceof TouristDestination) {
                    throw ValidationException::withMessages(['place_activity_schedule' => 'Choose activities only for places selected on that day.']);
                }

                $availableActivityKeys = collect($place->suggestedActivities())->pluck('key')->all();

                foreach ($selectedActivityKeys as $activityKey) {
                    if (! is_string($activityKey) || ! in_array($activityKey, $availableActivityKeys, true)) {
                        throw ValidationException::withMessages(['place_activity_schedule' => 'One or more selected activities are no longer available.']);
                    }
                }

                $placesForDate[$slug] = array_values(array_unique($selectedActivityKeys));
            }

            $placeActivitySchedule[$dateKey] = $placesForDate;
        }

        $destinationNames = TouristDestination::query()
            ->whereIn('slug', collect($activitySchedule)->flatten()->unique())
            ->pluck('name', 'slug');

        $tripDraft['activity_schedule'] = $activitySchedule;
        $tripDraft['place_activity_schedule'] = $placeActivitySchedule;
        $tripDraft['activities'] = collect($activitySchedule)
            ->flatten()
            ->unique()
            ->map(fn (string $slug): ?string => $destinationNames->get($slug))
            ->filter()
            ->values()
            ->all();
        $tripDraft['activity_date'] = $validated['activity_date'];
        $request->session()->put('trip_draft', $tripDraft);

        $trip = $request->user()->trips()->find($request->session()->get('trip_record_id'));

        if ($trip instanceof Trip) {
            $trip->update($tripDraft);
            $event = 'trip_edited';
            $action = 'Edited';
        } else {
            $trip = $request->user()->trips()->create($tripDraft);
            $event = 'trip_added';
            $action = 'Added';
        }

        $this->recordAuditEvent($request, $event, $action.' trip "'.$trip->name.'" (ID '.$trip->id.').');

        $request->session()->put('trip_record_id', $trip->id);

        if (($validated['next'] ?? 'review') === 'budget') {
            return redirect()->route('trips.budget', $trip);
        }

        return redirect()->route('trips.review');
    }

    public function review(Request $request): View|RedirectResponse
    {
        $tripDraft = $request->session()->get('trip_draft');

        if (! is_array($tripDraft)) {
            return redirect()->route('trips.create');
        }

        $itineraryTemplates = [
            [
                ['time' => '09:00', 'name' => 'Arrive and check in', 'details' => '1 hour · Settle into your stay', 'image' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&auto=format&fit=crop'],
                ['time' => '15:00', 'name' => 'Town and beach walk', 'details' => '2 hours · Get to know the neighborhood', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=500&auto=format&fit=crop'],
                ['time' => '19:00', 'name' => 'Dinner by the shore', 'details' => '1.5 hours · Local seafood', 'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=500&auto=format&fit=crop'],
            ],
            [
                ['key' => 'Island hopping - Tour A', 'time' => '08:00', 'name' => 'Island hopping · Tour A', 'details' => '6 hours · Big Lagoon + 3 stops', 'image' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&auto=format&fit=crop'],
                ['key' => 'Nacpan Beach', 'time' => '15:00', 'name' => 'Nacpan Beach', 'details' => '3 hours · Swim, unwind & explore', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=500&auto=format&fit=crop'],
                ['key' => 'Sunset seafood dinner', 'time' => '19:00', 'name' => 'Sunset seafood dinner', 'details' => '1.5 hours · El Nido town', 'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=500&auto=format&fit=crop'],
            ],
            [
                ['time' => '09:00', 'name' => 'Nacpan Beach morning', 'details' => '3 hours · Golden sand and clear water', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=500&auto=format&fit=crop'],
                ['time' => '14:00', 'name' => 'Town and market walk', 'details' => '2 hours · Browse local shops', 'image' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&auto=format&fit=crop'],
            ],
            [
                ['time' => '10:00', 'name' => 'Island viewpoint', 'details' => '2 hours · Easy scenic walk', 'image' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=500&auto=format&fit=crop'],
                ['time' => '17:00', 'name' => 'Farewell sunset', 'details' => '1 hour · A last look at the coast', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=500&auto=format&fit=crop'],
            ],
            [
                ['time' => '08:00', 'name' => 'Breakfast in town', 'details' => '1 hour · Local coffee and breakfast', 'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=500&auto=format&fit=crop'],
                ['time' => '11:00', 'name' => 'Check out and depart', 'details' => 'Allow time for your transfer', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=500&auto=format&fit=crop'],
            ],
        ];

        $days = [];
        $date = Carbon::parse($tripDraft['start_date']);
        $lastDate = Carbon::parse($tripDraft['end_date']);
        $dayIndex = 0;
        $selectedActivities = $tripDraft['activities'] ?? [];
        $activityDate = $tripDraft['activity_date'] ?? $date->copy()->addDay()->toDateString();
        $activitySchedule = $tripDraft['activity_schedule'] ?? null;
        $placeActivitySchedule = $tripDraft['place_activity_schedule'] ?? [];
        $scheduledSlugs = collect(is_array($activitySchedule) ? $activitySchedule : [])->flatten()->unique();
        $scheduledPlaces = TouristDestination::query()
            ->where('is_published', true)
            ->whereIn('slug', $scheduledSlugs)
            ->get(['slug', 'name', 'municipality_name', 'province_name', 'category', 'image_url', 'entrance_fee', 'activities'])
            ->keyBy('slug');

        while ($date->lte($lastDate)) {
            $dayActivities = $itineraryTemplates[$dayIndex] ?? [];

            if (is_array($activitySchedule)) {
                $dayActivities = collect($activitySchedule[$date->toDateString()] ?? [])
                    ->flatMap(function (string $slug, int $index) use ($scheduledPlaces, $placeActivitySchedule, $date): array {
                        $place = $scheduledPlaces->get($slug);

                        if (! $place instanceof TouristDestination) {
                            return [];
                        }

                        $location = collect([$place->municipality_name, $place->province_name])
                            ->filter(fn (?string $part): bool => $part !== null && $part !== $place->name)
                            ->unique()
                            ->implode(', ');

                        $suggestedActivities = collect($place->suggestedActivities())->keyBy('key');
                        $selectedKeys = $placeActivitySchedule[$date->toDateString()][$slug] ?? [];

                        if ($selectedKeys === []) {
                            return [[
                                'time' => 'Stop '.($index + 1),
                                'name' => $place->name,
                                'details' => $place->category.($location !== '' ? ' / '.$location : '').' · Estimated admission: '.($place->entrance_fee ?: 'check locally'),
                                'image' => $place->image_url ?? 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=500&auto=format&fit=crop',
                            ]];
                        }

                        return collect($selectedKeys)
                            ->map(function (string $activityKey) use ($suggestedActivities, $place, $location, $index): ?array {
                                $activity = $suggestedActivities->get($activityKey);

                                if (! is_array($activity)) {
                                    return null;
                                }

                                return [
                                    'time' => 'Stop '.($index + 1),
                                    'name' => $activity['name'],
                                    'details' => $place->name.($location !== '' ? ' / '.$location : '').' · Estimate: '.$activity['estimate'],
                                    'image' => $place->image_url ?? 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=500&auto=format&fit=crop',
                                ];
                            })
                            ->filter()
                            ->values()
                            ->all();
                    })
                    ->values()
                    ->all();
            } elseif ($date->toDateString() === $activityDate && array_key_exists('activities', $tripDraft)) {
                $dayActivities = $itineraryTemplates[1] ?? [];
                $dayActivities = array_values(array_filter(
                    $dayActivities,
                    fn (array $activity): bool => in_array($activity['key'], $selectedActivities, true),
                ));
            } elseif ($dayIndex === 1 && array_key_exists('activities', $tripDraft)) {
                $dayActivities = [];
            }

            $days[] = [
                'short' => $date->format('D'),
                'number' => $date->format('j'),
                'date' => $date->toDateString(),
                'label' => $date->format('l, d F'),
                'weather' => $dayIndex === 1 ? '28°C · Mostly sunny · A good day to be outside' : '27°C · Partly sunny · Great for exploring',
                'activities' => $dayActivities,
            ];

            $date->addDay();
            $dayIndex++;
        }

        $tripRecord = $request->user()->trips()->find($request->session()->get('trip_record_id'));

        if (! $tripRecord) {
            $tripRecord = $request->user()->trips()->create($tripDraft);
            $request->session()->put('trip_record_id', $tripRecord->id);
            $this->recordAuditEvent($request, 'trip_added', 'Added trip "'.$tripRecord->name.'" (ID '.$tripRecord->id.').');
        }

        $defaultActiveDate = $days[min(1, count($days) - 1)]['date'];
        $activeDayIndex = collect($days)->search(
            fn (array $day): bool => $day['date'] === ($tripDraft['activity_date'] ?? $defaultActiveDate),
        );

        $selectedPlaceActivities = collect(is_array($activitySchedule) ? $activitySchedule : [])
            ->flatMap(function (array $slugs, string $scheduledDate) use ($scheduledPlaces, $placeActivitySchedule): array {
                return collect($slugs)
                    ->flatMap(function (string $slug) use ($scheduledPlaces, $placeActivitySchedule, $scheduledDate): array {
                        $place = $scheduledPlaces->get($slug);

                        if (! $place instanceof TouristDestination) {
                            return [];
                        }

                        $suggestions = collect($place->suggestedActivities())->keyBy('key');

                        return collect($placeActivitySchedule[$scheduledDate][$slug] ?? [])
                            ->map(function (string $activityKey) use ($suggestions, $place, $scheduledDate): ?array {
                                $suggestion = $suggestions->get($activityKey);

                                if (! is_array($suggestion)) {
                                    return null;
                                }

                                return [
                                    'place' => $place->name,
                                    'activity' => $suggestion['name'],
                                    'estimate' => $suggestion['estimate'],
                                    'date' => Carbon::parse($scheduledDate)->format('D, d M'),
                                ];
                            })
                            ->filter()
                            ->values()
                            ->all();
                    })
                    ->all();
            })
            ->values()
            ->all();

        return view('trips.itinerary', [
            'trip' => $tripDraft,
            'tripRecord' => $tripRecord,
            'days' => $days,
            'activityCount' => collect($days)->sum(fn (array $day): int => count($day['activities'])),
            'selectedPlaceActivities' => $selectedPlaceActivities,
            'activeDayIndex' => is_int($activeDayIndex) ? $activeDayIndex : min(1, count($days) - 1),
        ]);
    }

    public function index(Request $request): View
    {
        return view('trips.index', [
            'trips' => $request->user()->trips()->latest()->get(),
        ]);
    }

    public function show(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $request->session()->put('trip_draft', $trip->toArray());
        $request->session()->put('trip_record_id', $trip->id);

        return redirect()->route('trips.review');
    }

    public function destroy(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $this->recordAuditEvent($request, 'trip_deleted', 'Deleted trip "'.$trip->name.'" (ID '.$trip->id.').');
        $trip->delete();

        return redirect()->route('trips.index')->with('trip_saved', 'Trip deleted.');
    }

    public function routeMap(Request $request, Trip $trip): View
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $selectedActivities = $trip->activities ?? ['Island hopping - Tour A', 'Nacpan Beach', 'Sunset seafood dinner'];
        $activityDetails = [
            'Island hopping - Tour A' => [
                'name' => 'Big Lagoon',
                'description' => 'Island hopping · Tour A',
                'meta' => 'Boat tour · ★ 4.9 · 6 hours',
                'time' => '08:00',
                'image' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&auto=format&fit=crop',
                'x' => 27,
                'y' => 67,
            ],
            'Nacpan Beach' => [
                'name' => 'Nacpan Beach',
                'description' => 'Swim, unwind & explore',
                'meta' => 'Beach · ★ 4.8 · 3 hours',
                'time' => '15:00',
                'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=500&auto=format&fit=crop',
                'x' => 70,
                'y' => 17,
            ],
            'Sunset seafood dinner' => [
                'name' => 'El Nido town',
                'description' => 'Sunset seafood dinner',
                'meta' => 'Food & drink · ★ 4.7 · 1.5 hours',
                'time' => '19:00',
                'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=500&auto=format&fit=crop',
                'x' => 73,
                'y' => 82,
            ],
        ];
        $stops = collect($selectedActivities)
            ->filter(fn (string $activity): bool => isset($activityDetails[$activity]))
            ->map(fn (string $activity): array => $activityDetails[$activity])
            ->values();
        $tripStartDate = Carbon::parse($trip->start_date);
        $tripEndDate = Carbon::parse($trip->end_date);
        $days = [];
        $date = $tripStartDate->copy();
        $activityDate = Carbon::parse($trip->activity_date ?? $tripStartDate->copy()->addDay());

        while ($date->lte($tripEndDate)) {
            $days[] = [
                'short' => $date->format('D'),
                'number' => $date->format('j'),
                'date' => $date->toDateString(),
                'label' => $date->format('d M'),
            ];

            $date->addDay();
        }

        $activityDayIndex = collect($days)->search(fn (array $day): bool => $day['date'] === $activityDate->toDateString());

        return view('trips.route', [
            'trip' => $trip,
            'days' => $days,
            'activityDate' => $activityDate->toDateString(),
            'activityDayNumber' => is_int($activityDayIndex) ? $activityDayIndex + 1 : 1,
            'activityDayLabel' => $activityDate->format('d M'),
            'stops' => $stops,
        ]);
    }

    public function print(Request $request, Trip $trip): View
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);

        return view('trips.print', ['trip' => $trip]);
    }

    public function complete(Request $request): RedirectResponse
    {
        $tripDraft = $request->session()->get('trip_draft');

        if (! is_array($tripDraft)) {
            return redirect()->route('trips.create');
        }

        $request->session()->forget('trip_record_id');
        $request->session()->forget('trip_draft');

        return redirect()->route('trips.index')->with('trip_saved', 'Your trip is saved in My Trips.');
    }
}
