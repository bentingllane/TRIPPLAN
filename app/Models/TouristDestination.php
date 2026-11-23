<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
