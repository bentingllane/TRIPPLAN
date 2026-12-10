<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTripController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'visibility' => ['nullable', Rule::in(['all', 'public', 'private'])],
        ]);

        $searchTerm = trim($filters['q'] ?? '');
        $visibility = $filters['visibility'] ?? 'all';

        $trips = Trip::query()
            ->with(['user' => fn (BelongsTo $query) => $query->withTrashed()->select(['id', 'name', 'email', 'role'])])
            ->when($searchTerm !== '', function ($query) use ($searchTerm): void {
                $query->where(function ($searchQuery) use ($searchTerm): void {
                    $searchQuery
                        ->where('name', 'like', '%'.$searchTerm.'%')
                        ->orWhere('destination', 'like', '%'.$searchTerm.'%')
                        ->orWhereHas('user', function ($userQuery) use ($searchTerm): void {
                            $userQuery
                                ->where('name', 'like', '%'.$searchTerm.'%')
                                ->orWhere('email', 'like', '%'.$searchTerm.'%');
                        });
                });
            })
            ->when($visibility === 'public', fn ($query) => $query->where('is_public', true))
            ->when($visibility === 'private', fn ($query) => $query->where('is_public', false))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.itineraries', compact('trips', 'filters', 'visibility'));
    }

    public function show(Trip $trip): View
    {
        $trip->load([
            'user' => fn (BelongsTo $query) => $query->withTrashed()->select(['id', 'name', 'email', 'role']),
            'expenses' => fn ($query) => $query->latest('expense_date'),
            'invitations' => fn ($query) => $query->latest(),
        ]);

        return view('admin.itinerary-show', compact('trip'));
    }
}
