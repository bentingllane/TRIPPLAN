<?php

namespace App\Http\Controllers;

use App\Models\TouristDestination;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'itinerary_q' => ['nullable', 'string', 'max:120'],
        ]);
        $itinerarySearch = trim($validated['itinerary_q'] ?? '');
        $recommendedSlugs = [
            'el-nido-and-bacuit-bay',
            'boracay-white-beach',
            'chocolate-hills',
            'mount-pulag',
            'intramuros',
            'binondo-chinatown',
            'dakak-park-beach',
            'sugbo-mercado',
            'the-manila-hotel',
            'dahilayan-adventure-park',
            'butuan-national-museum',
            'samal-island',
            'mount-ulap',
            'magpupungko-rock-pools',
            'pinto-art-museum',
            'nurture-wellness-village',
            'fort-san-pedro',
        ];

        $recommendations = TouristDestination::query()
            ->where('is_published', true)
            ->whereIn('slug', $recommendedSlugs)
            ->get(['slug', 'name', 'category', 'summary', 'municipality_name', 'province_name', 'region_name', 'image_url'])
            ->sortBy(fn (TouristDestination $destination): int => array_search($destination->slug, $recommendedSlugs, true))
            ->values();

        if ($recommendations->count() < 12) {
            $recommendations = $recommendations->concat(TouristDestination::query()
                ->where('is_published', true)
                ->whereNotIn('slug', $recommendations->pluck('slug'))
                ->inRandomOrder()
                ->limit(12 - $recommendations->count())
                ->get(['slug', 'name', 'category', 'summary', 'municipality_name', 'province_name', 'region_name', 'image_url']))
                ->values();
        }

        $recommendations = $recommendations->map(function (TouristDestination $destination): TouristDestination {
            $searchableText = Str::lower(implode(' ', [
                $destination->name,
                $destination->category,
                $destination->summary,
            ]));
            $experienceTypes = [];

            if (Str::contains($searchableText, ['food', 'dining', 'culinary', 'market', 'chinatown'])) {
                $experienceTypes[] = 'food';
            }

            if (Str::contains($searchableText, ['hotel', 'resort', 'lodge', 'inn']) || $destination->slug === 'dakak-park-beach') {
                $experienceTypes[] = 'hotels';
            }

            if (Str::contains($searchableText, ['mountain', 'hiking', 'highland', 'peak'])) {
                $experienceTypes[] = 'mountain';
            }

            if (Str::contains($searchableText, ['beach', 'island', 'marine', 'reef', 'coastal', 'sea'])) {
                $experienceTypes[] = 'sea';
            }

            if (Str::contains($searchableText, ['adventure', 'cave', 'waterfall', 'hiking', 'surf', 'diving', 'snorkel', 'boat'])) {
                $experienceTypes[] = 'adventure';
            }

            if (Str::contains($searchableText, ['spa', 'wellness', 'massage', 'thermal'])) {
                $experienceTypes[] = 'spa';
            }

            if (Str::contains($searchableText, ['art', 'gallery', 'fine arts'])) {
                $experienceTypes[] = 'art';
            }

            if (Str::contains($searchableText, ['historical', 'heritage', 'history', 'fort', 'shrine', 'ruins', 'museum'])) {
                $experienceTypes[] = 'history';
            }

            $destination->setAttribute('experience_types', $experienceTypes);
            $destination->setAttribute('recommended_days', $destination->recommendedItinerary()['days']);
            $islandGroup = match ($destination->region_name) {
                'National Capital Region', 'Cordillera Administrative Region', 'Ilocos Region', 'Cagayan Valley', 'Central Luzon', 'CALABARZON', 'MIMAROPA', 'Bicol Region' => 'Luzon',
                'Western Visayas', 'Negros Island Region', 'Central Visayas', 'Eastern Visayas' => 'Visayas',
                'Zamboanga Peninsula', 'Northern Mindanao', 'Davao Region', 'SOCCSKSARGEN', 'Caraga', 'Bangsamoro Autonomous Region in Muslim Mindanao' => 'Mindanao',
                default => 'Luzon',
            };
            $destination->setAttribute('island_group', $islandGroup);

            return $destination;
        });

        $recommendations = $recommendations
            ->groupBy('island_group')
            ->sortBy(fn ($group, string $name): int => array_search($name, ['Luzon', 'Visayas', 'Mindanao'], true))
            ->all();

        $communityItineraries = Trip::query()
            ->where('is_public', true)
            ->with('user:id,name')
            ->when($itinerarySearch !== '', function ($query) use ($itinerarySearch): void {
                $query->where(function ($searchQuery) use ($itinerarySearch): void {
                    $searchQuery
                        ->where('name', 'like', '%'.$itinerarySearch.'%')
                        ->orWhere('destination', 'like', '%'.$itinerarySearch.'%');
                });
            })
            ->latest('updated_at')
            ->limit(6)
            ->get();

        return view('welcome', [
            'recommendations' => $recommendations,
            'communityItineraries' => $communityItineraries,
            'itinerarySearch' => $itinerarySearch,
        ]);
    }
}
