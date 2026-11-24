<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TouristDestination extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'region_name',
        'province_name',
        'municipality_name',
        'category',
        'summary',
        'description',
        'activities',
        'best_time',
        'entrance_fee',
        'operating_hours',
        'travel_tips',
        'nearby_attractions',
        'image_url',
        'image_credit',
        'image_source_url',
        'source_url',
        'source_name',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activities' => 'array',
            'nearby_attractions' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function getEntranceFeeAttribute(?string $value): ?string
    {
        if (($this->attributes['slug'] ?? null) === 'butuan-national-museum') {
            return 'Free admission';
        }

        return $value;
    }

    /**
     * @return array<int, array{label: string, amount: string, optional: bool}>
     */
    public function possibleExpenses(): array
    {
        if ($this->slug === 'butuan-national-museum') {
            return [
                ['label' => 'Museum admission', 'amount' => 'Free', 'optional' => false],
                ['label' => 'Local transport around Butuan', 'amount' => '₱50–₱200', 'optional' => false],
                ['label' => 'Meal', 'amount' => '₱150–₱350', 'optional' => false],
                ['label' => 'Water or snacks', 'amount' => '₱30–₱100', 'optional' => true],
                ['label' => 'Souvenir', 'amount' => '₱0–₱300', 'optional' => true],
            ];
        }

        if (str_contains(strtolower($this->category), 'spa')) {
            return [
                ['label' => 'Spa package or treatment', 'amount' => $this->entrance_fee ?: 'Check current venue rates', 'optional' => false],
                ['label' => 'Local transport', 'amount' => 'PHP 100-PHP 500', 'optional' => false],
                ['label' => 'Meal or refreshments', 'amount' => 'PHP 150-PHP 600', 'optional' => true],
                ['label' => 'Extra treatment or wellness activity', 'amount' => 'PHP 500-PHP 3,000+', 'optional' => true],
            ];
        }

        if (str_contains(strtolower($this->category), 'art')) {
            return [
                ['label' => 'Museum or gallery admission', 'amount' => $this->entrance_fee ?: 'Check current venue rates', 'optional' => false],
                ['label' => 'Local transport', 'amount' => 'PHP 50-PHP 300', 'optional' => false],
                ['label' => 'Meal or refreshments', 'amount' => 'PHP 150-PHP 500', 'optional' => true],
                ['label' => 'Art workshop or souvenir', 'amount' => 'PHP 0-PHP 1,500', 'optional' => true],
            ];
        }

        $isMuseumOrHeritageVisit = str_contains(strtolower($this->category), 'museum')
            || str_contains(strtolower($this->category), 'heritage')
            || str_contains(strtolower($this->category), 'historical');

        return [
            ['label' => 'Entrance or local fees', 'amount' => $this->entrance_fee ?: 'Check locally', 'optional' => false],
            ['label' => 'Local transport', 'amount' => $isMuseumOrHeritageVisit ? '₱50–₱250' : '₱100–₱500', 'optional' => false],
            ['label' => 'Meal', 'amount' => '₱150–₱350', 'optional' => false],
            ['label' => 'Water or snacks', 'amount' => '₱30–₱150', 'optional' => true],
            ['label' => $isMuseumOrHeritageVisit ? 'Souvenir or donation' : 'Guide or activity', 'amount' => $isMuseumOrHeritageVisit ? '₱0–₱300' : '₱100–₱1,500+', 'optional' => true],
        ];
    }

    /**
     * @return array{min: int, max: int}
     */
    public function estimatedVisitExpense(): array
    {
        if ($this->slug === 'butuan-national-museum') {
            return ['min' => 200, 'max' => 650];
        }

        $category = strtolower($this->category);

        if (str_contains($category, 'spa')) {
            return ['min' => 800, 'max' => 6000];
        }

        if (str_contains($category, 'art')) {
            return ['min' => 150, 'max' => 1500];
        }

        if (str_contains($category, 'museum') || str_contains($category, 'historical') || str_contains($category, 'heritage') || str_contains($category, 'church') || str_contains($category, 'culture')) {
            return ['min' => 150, 'max' => 900];
        }

        if (str_contains($category, 'beach') || str_contains($category, 'island') || str_contains($category, 'marine')) {
            return ['min' => 300, 'max' => 2500];
        }

        if (str_contains($category, 'adventure') || str_contains($category, 'mountain') || str_contains($category, 'hiking') || str_contains($category, 'waterfall') || str_contains($category, 'cave')) {
            return ['min' => 300, 'max' => 2000];
        }

        return ['min' => 200, 'max' => 1200];
    }

    /**
     * @return array<int, array{key: string, name: string, type: string, estimate: string, estimate_min: int, estimate_max: int}>
     */
    public function suggestedActivities(): array
    {
        $category = strtolower($this->category);

        if (str_contains($category, 'food') || str_contains($category, 'dining')) {
            $activityNames = ['Sample local food specialties', 'Explore nearby food stalls', 'Try a local dessert or snack'];
        } elseif (str_contains($category, 'hotel') || str_contains($category, 'resort')) {
            $activityNames = ['Check in and explore the hotel', 'Visit nearby landmarks', 'Enjoy a meal at the hotel'];
        } elseif ($this->slug === 'butuan-national-museum') {
            $activityNames = ['Explore archaeology exhibits', 'Learn about Butuan history', 'Join a museum walkthrough'];
        } elseif (str_contains($category, 'spa')) {
            $activityNames = ['Book a spa or massage treatment', 'Relax in the wellness facilities', 'Join a guided nature or meditation session'];
        } elseif (str_contains($category, 'art')) {
            $activityNames = ['Explore the art galleries', 'View Filipino paintings and sculptures', 'Join an art walkthrough or workshop'];
        } elseif (is_array($this->activities) && $this->activities !== []) {
            $activityNames = $this->activities;
        } elseif (str_contains($category, 'museum')) {
            $activityNames = ['Explore the museum exhibits', 'Join a guided museum tour', 'Browse the gift shop'];
        } elseif (str_contains($category, 'beach') || str_contains($category, 'island')) {
            $activityNames = ['Swim and relax by the beach', 'Go snorkeling', 'Join a boat or island-hopping tour'];
        } elseif (str_contains($category, 'mountain') || str_contains($category, 'hiking')) {
            $activityNames = ['Hike a scenic trail', 'Visit a viewpoint', 'Hire a local hiking guide'];
        } elseif (str_contains($category, 'waterfall')) {
            $activityNames = ['Visit the falls and take photos', 'Swim in the swimming area', 'Hire a local guide'];
        } elseif (str_contains($category, 'cave')) {
            $activityNames = ['Join a guided cave tour', 'Explore the cave formations', 'Take a nature walk nearby'];
        } elseif (str_contains($category, 'marine') || str_contains($category, 'diving')) {
            $activityNames = ['Go snorkeling', 'Join a boat tour', 'Try a guided dive'];
        } elseif (str_contains($category, 'river') || str_contains($category, 'lake')) {
            $activityNames = ['Take a boat ride', 'Enjoy the lakeside or riverside', 'Try a local outdoor activity'];
        } elseif (str_contains($category, 'historical') || str_contains($category, 'heritage') || str_contains($category, 'church')) {
            $activityNames = ['Explore the heritage site', 'Take a self-guided photo walk', 'Join a local guided tour'];
        } else {
            $activityNames = ['Explore the destination', 'Take a scenic photo walk', 'Try a local activity'];
        }

        $activityNames[] = 'Relax and enjoy the scenery';
        $activityNames[] = 'Try local food nearby';
        $activityNames[] = 'Take a scenic photo walk';
        $activityNames[] = 'Browse local shops';

        return collect($activityNames)
            ->filter(fn (mixed $activityName): bool => is_string($activityName) && trim($activityName) !== '')
            ->map(function (string $activityName): array {
                $expenseEstimate = $this->estimateActivityExpense($activityName);

                return [
                    'key' => Str::slug($activityName),
                    'name' => $activityName,
                    'type' => $this->activityType($activityName),
                    'estimate' => 'PHP '.number_format($expenseEstimate['min']).'–'.number_format($expenseEstimate['max']).' per person',
                    'estimate_min' => $expenseEstimate['min'],
                    'estimate_max' => $expenseEstimate['max'],
                ];
            })
            ->unique('key')
            ->values()
            ->all();
    }

    /**
     * @return array{days: int, activity_count: int, estimate_min: int, estimate_max: int, schedule: array<int, array{day: int, activities: array<int, array{key: string, name: string, type: string, estimate: string, estimate_min: int, estimate_max: int}>}>}
     */
    public function recommendedItinerary(?int $days = null): array
    {
        $category = strtolower($this->category);
        $recommendedDays = str_contains($category, 'museum')
            || str_contains($category, 'heritage')
            || str_contains($category, 'historical')
            || str_contains($category, 'culture')
            || str_contains($category, 'food')
            || str_contains($category, 'hotel')
            || str_contains($category, 'urban')
                ? 2
                : 3;
        $days = max(1, min(7, $days ?? $recommendedDays));
        $activities = $this->suggestedActivities();

        if ($days === 1) {
            $activities = array_slice($activities, 0, 3);
        } elseif ($days === 2) {
            $activities = array_slice($activities, 0, 5);
        }

        $schedule = [];

        for ($day = 1; $day <= $days; $day++) {
            $schedule[] = ['day' => $day, 'activities' => []];
        }

        foreach ($activities as $index => $activity) {
            $schedule[$index % $days]['activities'][] = $activity;
        }

        return [
            'days' => $days,
            'activity_count' => count($activities),
            'estimate_min' => array_sum(array_column($activities, 'estimate_min')),
            'estimate_max' => array_sum(array_column($activities, 'estimate_max')),
            'schedule' => $schedule,
        ];
    }

    /**
     * @return array{min: int, max: int}
     */
    private function estimateActivityExpense(string $activityName): array
    {
        $activity = strtolower($activityName);
        $category = strtolower($this->category);

        if (str_contains($activity, 'food') || str_contains($activity, 'eat') || str_contains($activity, 'meal') || str_contains($activity, 'market')) {
            return ['min' => 100, 'max' => 500];
        }

        if (str_contains($activity, 'spa') || str_contains($activity, 'massage') || str_contains($activity, 'treatment') || str_contains($activity, 'hydrotherapy')) {
            return ['min' => 580, 'max' => 6000];
        }

        if (str_contains($activity, 'workshop')) {
            return ['min' => 300, 'max' => 2000];
        }

        if (str_contains($activity, '4x4')) {
            return ['min' => 1500, 'max' => 5000];
        }

        if (str_contains($activity, 'art')) {
            return ['min' => 0, 'max' => 1000];
        }

        if (str_contains($category, 'art')) {
            return ['min' => 0, 'max' => 1200];
        }

        if ($this->slug === 'butuan-national-museum') {
            return ['min' => 0, 'max' => 0];
        }

        if (str_contains($activity, 'island-hopping') || str_contains($activity, 'island hopping') || str_contains($activity, 'boat') || str_contains($activity, 'tour a')) {
            return ['min' => 500, 'max' => 2500];
        }

        if (str_contains($activity, 'snorkel')) {
            return ['min' => 300, 'max' => 800];
        }

        if (str_contains($activity, 'guide') || str_contains($activity, 'guided') || str_contains($activity, 'hike') || str_contains($activity, 'trek')) {
            return ['min' => 200, 'max' => 1000];
        }

        if (str_contains($activity, 'kayak') || str_contains($activity, 'surf') || str_contains($activity, 'zipline') || str_contains($activity, 'dive')) {
            return ['min' => 300, 'max' => 1500];
        }

        if (str_contains($activity, 'relax')) {
            return ['min' => 0, 'max' => 300];
        }

        if (str_contains($category, 'museum') || str_contains($category, 'historical') || str_contains($category, 'heritage')) {
            return ['min' => 0, 'max' => 300];
        }

        if (str_contains($activity, 'swim') || str_contains($activity, 'walk') || str_contains($activity, 'viewpoint') || str_contains($activity, 'photo') || str_contains($activity, 'visit')) {
            return ['min' => 0, 'max' => 300];
        }

        if (str_contains($category, 'beach') || str_contains($category, 'island') || str_contains($category, 'marine')) {
            return ['min' => 100, 'max' => 1500];
        }

        if (str_contains($category, 'mountain') || str_contains($category, 'cave') || str_contains($category, 'waterfall')) {
            return ['min' => 100, 'max' => 1000];
        }

        return ['min' => 0, 'max' => 500];
    }

    private function activityType(string $activityName): string
    {
        $activity = strtolower($activityName);
        $category = strtolower($this->category);

        if (str_contains($activity, 'food') || str_contains($activity, 'eat') || str_contains($activity, 'meal') || str_contains($activity, 'market')) {
            return 'Food trip';
        }

        if (str_contains($category, 'spa') || str_contains($activity, 'spa') || str_contains($activity, 'massage') || str_contains($activity, 'wellness') || str_contains($activity, 'meditation')) {
            return 'Spa & wellness';
        }

        if (str_contains($category, 'art') || str_contains($activity, 'art') || str_contains($activity, 'gallery') || str_contains($activity, 'painting') || str_contains($activity, 'sculpture')) {
            return 'Art';
        }

        if (str_contains($category, 'museum') || str_contains($category, 'historical') || str_contains($category, 'heritage') || str_contains($category, 'history') || str_contains($category, 'church') || str_contains($category, 'culture')) {
            return 'History & culture';
        }

        if (str_contains($category, 'mountain') || str_contains($category, 'hiking') || str_contains($activity, 'hike') || str_contains($activity, 'trek') || str_contains($activity, 'viewpoint')) {
            return 'Mountain';
        }

        if (str_contains($category, 'beach') || str_contains($category, 'island') || str_contains($category, 'marine') || str_contains($activity, 'snorkel') || str_contains($activity, 'swim') || str_contains($activity, 'boat') || str_contains($activity, 'surf')) {
            return 'Sea';
        }

        if (str_contains($activity, 'island-hopping') || str_contains($activity, 'island hopping') || str_contains($activity, 'boat') || str_contains($activity, 'snorkel') || str_contains($activity, 'hike') || str_contains($activity, 'trek') || str_contains($activity, 'dive') || str_contains($activity, 'guide') || str_contains($activity, 'guided') || str_contains($activity, 'kayak') || str_contains($activity, 'surf') || str_contains($activity, 'zipline') || str_contains($activity, 'adventure')) {
            return 'Adventure';
        }

        if (str_contains($activity, 'relax') || str_contains($activity, 'sunset') || str_contains($activity, 'scenery') || str_contains($activity, 'photo walk')) {
            return 'Relaxing';
        }

        if (str_contains($category, 'nature') || str_contains($category, 'river') || str_contains($category, 'lake') || str_contains($category, 'waterfall')) {
            return 'Nature';
        }

        return 'Relaxing';
    }
}
