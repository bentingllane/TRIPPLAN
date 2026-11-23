<?php

namespace App\Http\Controllers;

use App\Models\TouristDestination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'municipality' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
        ]);

        $query = TouristDestination::query()->where('is_published', true);
        $searchTerm = trim($filters['q'] ?? '');

        if ($searchTerm !== '') {
            $query->where(function ($searchQuery) use ($searchTerm): void {
                $searchQuery
                    ->where('name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('summary', 'like', '%'.$searchTerm.'%')
                    ->orWhere('municipality_name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('province_name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('region_name', 'like', '%'.$searchTerm.'%');
            });
        }

        $query
            ->when($filters['region'] ?? null, fn ($destinationQuery, string $region) => $destinationQuery->where('region_name', $region))
            ->when($filters['province'] ?? null, fn ($destinationQuery, string $province) => $destinationQuery->where('province_name', $province))
            ->when($filters['municipality'] ?? null, fn ($destinationQuery, string $municipality) => $destinationQuery->where('municipality_name', $municipality))
            ->when($filters['category'] ?? null, fn ($destinationQuery, string $category) => $destinationQuery->where('category', $category));

        $region = $filters['region'] ?? null;
        $province = $filters['province'] ?? null;
        $locationQuery = TouristDestination::query()->where('is_published', true);
        $provinceQuery = (clone $locationQuery)->when($region, fn ($builder) => $builder->where('region_name', $region));
        $municipalityQuery = (clone $provinceQuery)->when($province, fn ($builder) => $builder->where('province_name', $province));

        return view('explore', [
            'destinations' => $query->orderBy('region_name')->orderBy('province_name')->orderBy('name')->paginate(24)->withQueryString(),
            'regions' => (clone $locationQuery)->select('region_name')->distinct()->orderBy('region_name')->pluck('region_name'),
            'provinces' => $provinceQuery->whereNotNull('province_name')->select('province_name')->distinct()->orderBy('province_name')->pluck('province_name'),
            'municipalities' => $municipalityQuery->whereNotNull('municipality_name')->select('municipality_name')->distinct()->orderBy('municipality_name')->pluck('municipality_name'),
            'categories' => (clone $locationQuery)->select('category')->distinct()->orderBy('category')->pluck('category'),
            'filters' => $filters,
            'directoryCount' => (clone $locationQuery)->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $destination = TouristDestination::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('destinations.show', ['destination' => $destination]);
    }
}
