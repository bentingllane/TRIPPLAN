<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TripBudgetController extends Controller
{
    public function show(Request $request, Trip $trip): View
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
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

        return view('trips.budget', [
            'trip' => $trip,
            'expenses' => $expenses,
            'categories' => $categories,
            'categoryTotals' => $categoryTotals,
            'totalSpent' => $totalSpent,
            'amountLeft' => max(0, $budget - $totalSpent),
            'percentUsed' => $budget > 0 ? min(100, (int) round($totalSpent / $budget * 100)) : 0,
            'perTraveler' => $trip->travelers > 0 ? (int) round($totalSpent / $trip->travelers) : 0,
        ]);
    }

    public function store(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $request->user()->trips()->findOrFail($trip->id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['stay', 'activities', 'food', 'transport', 'other'])],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $trip->expenses()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('trips.budget', $trip)->with('expense_status', 'Expense added to this trip.');
    }
}
