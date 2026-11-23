<?php

namespace Database\Factories;

use App\Models\TouristDestination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TouristDestination>
 */
class TouristDestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'name' => fake()->words(3, true),
            'region_name' => 'Central Visayas',
            'province_name' => 'Bohol',
            'municipality_name' => fake()->city(),
            'category' => 'Nature & Parks',
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'activities' => ['Sightseeing'],
            'best_time' => null,
            'entrance_fee' => null,
            'operating_hours' => null,
            'travel_tips' => null,
            'nearby_attractions' => null,
            'image_url' => null,
            'image_credit' => null,
            'image_source_url' => null,
            'source_url' => 'https://www.tourism.gov.ph/',
            'source_name' => 'Department of Tourism - Philippines',
            'is_published' => true,
        ];
    }
}
