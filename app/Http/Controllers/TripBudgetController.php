<?php

namespace App\Http\Controllers;

use App\Models\BudgetExpense;
use App\Models\TouristDestination;
use App\Models\Trip;
use App\Models\TripInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TripBudgetController extends Controller
{
    public function show(Request $request, Trip $trip): View
    {
        $tripInvitation = $this->invitationFor($request, $trip);
        $isOwner = $request->user()->trips()->whereKey($trip->id)->exists();
        abort_unless($isOwner || $tripInvitation, 404);
        $canEditBudget = $isOwner || $tripInvitation?->role === 'editor';
        $expenses = $trip->expenses()->with('user')->latest('expense_date')->get();
        $categories = [
            'stay' => 'Stay',
            'activities' => 'Activities',
            'food' => 'Food',
            'transport' => 'Transport',
            'other' => 'Other',
        ];
        $categoryTotals = collect($categories)->mapWithKeys(
            fn (string $label, string $category): array => [$category => $expenses->where('category', $category)->sum('amount')],
        );
        $totalSpent = $expenses->sum('amount');
        $budget = $trip->group_budget;
        $activitySchedule = $trip->activity_schedule ?? [];
        $placeActivitySchedule = $trip->place_activity_schedule ?? [];
        $scheduledPlaceSlugs = collect($activitySchedule)
            ->flatten()
            ->filter(fn (mixed $slug): bool => is_string($slug))
            ->unique();
        $scheduledPlaces = TouristDestination::query()
            ->whereIn('slug', $scheduledPlaceSlugs)
            ->get(['slug', 'name', 'category', 'activities'])
            ->keyBy('slug');
        $plannedActivities = collect($activitySchedule)
            ->flatMap(function (array $placeSlugs, string $date) use ($placeActivitySchedule, $scheduledPlaces): array {
                return collect($placeSlugs)
                    ->flatMap(function (string $slug) use ($placeActivitySchedule, $scheduledPlaces, $date): array {
                        $place = $scheduledPlaces->get($slug);

                        if (! $place instanceof TouristDestination) {
                            return [];
                        }

                        $suggestions = collect($place->suggestedActivities())->keyBy('key');
                        $selectedActivityKeys = $placeActivitySchedule[$date][$slug] ?? [];

                        if ($selectedActivityKeys === []) {
                            $visitEstimate = $place->estimatedVisitExpense();

                            return [[
                                'place' => $place->name,
                                'activity' => 'Visit '.$place->name,
                                'type' => 'Place visit',
                                'date' => $date,
                                'estimate_min' => $visitEstimate['min'],
                                'estimate_max' => $visitEstimate['max'],
                            ]];
                        }

                        return collect($selectedActivityKeys)
                            ->map(function (string $activityKey) use ($suggestions, $place, $date): ?array {
                                $suggestion = $suggestions->get($activityKey);

                                if (! is_array($suggestion)) {
                                    return null;
                                }

                                return [
                                    'place' => $place->name,
                                    'activity' => $suggestion['name'],
                                    'type' => $suggestion['type'],
                                    'date' => $date,
                                    'estimate_min' => $suggestion['estimate_min'],
                                    'estimate_max' => $suggestion['estimate_max'],
                                ];
                            })
                            ->filter()
                            ->values()
                            ->all();
                    })
                    ->all();
            })
            ->values();
        $estimatedPerPersonMin = $plannedActivities->sum('estimate_min');
        $estimatedPerPersonMax = $plannedActivities->sum('estimate_max');
        $estimatedGroupMin = $estimatedPerPersonMin * $trip->travelers;
        $estimatedGroupMax = $estimatedPerPersonMax * $trip->travelers;

        return view('trips.budget', [
            'trip' => $trip,
            'canEditBudget' => $canEditBudget,
            'budgetBackUrl' => $isOwner
                ? route('trips.show', $trip)
                : route('trip-invitations.account', $tripInvitation),
            'expenses' => $expenses,
            'categories' => $categories,
            'categoryTotals' => $categoryTotals,
            'totalSpent' => $totalSpent,
            'amountLeft' => max(0, $budget - $totalSpent),
            'percentUsed' => $budget > 0 ? min(100, (int) round($totalSpent / $budget * 100)) : 0,
            'perTraveler' => $trip->travelers > 0 ? (int) round($totalSpent / $trip->travelers) : 0,
            'plannedActivities' => $plannedActivities,
            'estimatedPerPersonMin' => $estimatedPerPersonMin,
            'estimatedPerPersonMax' => $estimatedPerPersonMax,
            'estimatedGroupMin' => $estimatedGroupMin,
            'estimatedGroupMax' => $estimatedGroupMax,
            'forecastTotalMin' => $totalSpent + $estimatedGroupMin,
            'forecastTotalMax' => $totalSpent + $estimatedGroupMax,
            'forecastBudgetLeft' => max(0, $budget - ($totalSpent + $estimatedGroupMax)),
        ]);
    }

    public function store(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->editableTrip($request, $trip);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['stay', 'activities', 'food', 'transport', 'other'])],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense = $trip->expenses()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);
        $this->recordAuditEvent($request, 'expense_added', 'Added expense "'.$expense->name.'" (ID '.$expense->id.') to trip "'.$trip->name.'" (ID '.$trip->id.').');

        return redirect()->route('trips.budget', $trip)->with('expense_status', 'Expense added to this trip.');
    }

    public function update(Request $request, Trip $trip, BudgetExpense $expense): RedirectResponse
    {
        $trip = $this->editableTrip($request, $trip);
        $expense = $trip->expenses()->findOrFail($expense->id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['stay', 'activities', 'food', 'transport', 'other'])],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense->update($validated);
        $this->recordAuditEvent($request, 'expense_edited', 'Edited expense "'.$expense->name.'" (ID '.$expense->id.') on trip "'.$trip->name.'" (ID '.$trip->id.').');

        return redirect()->route('trips.budget', $trip)->with('expense_status', 'Expense updated.');
    }

    public function destroy(Request $request, Trip $trip, BudgetExpense $expense): RedirectResponse
    {
        $trip = $this->editableTrip($request, $trip);
        $expense = $trip->expenses()->findOrFail($expense->id);
        $this->recordAuditEvent($request, 'expense_deleted', 'Deleted expense "'.$expense->name.'" (ID '.$expense->id.') from trip "'.$trip->name.'" (ID '.$trip->id.').');
        $expense->delete();

        return redirect()->route('trips.budget', $trip)->with('expense_status', 'Expense deleted.');
    }

    public function updateBudget(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->editableTrip($request, $trip);
        $validated = $request->validate([
            'group_budget' => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);

        $trip->update($validated);
        $this->recordAuditEvent($request, 'trip_budget_edited', 'Edited the budget for trip "'.$trip->name.'" (ID '.$trip->id.').');

        return redirect()->route('trips.budget', $trip)->with('expense_status', 'Trip budget updated.');
    }

    private function editableTrip(Request $request, Trip $trip): Trip
    {
        $isOwner = $request->user()->trips()->whereKey($trip->id)->exists();
        $invitation = $this->invitationFor($request, $trip);

        abort_unless($isOwner || $invitation?->role === 'editor', 404);

        return $trip;
    }

    private function invitationFor(Request $request, Trip $trip): ?TripInvitation
    {
        return TripInvitation::query()
            ->where('trip_id', $trip->id)
            ->whereRaw('LOWER(email) = ?', [mb_strtolower($request->user()->email)])
            ->where('status', 'pending')
            ->first();
    }
}
