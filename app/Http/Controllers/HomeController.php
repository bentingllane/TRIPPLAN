<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($request->user()->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        $trips = $request->user()->trips()->latest('start_date')->limit(4)->get();
        $upcomingTrips = $request->user()->trips()
            ->whereDate('end_date', '>=', today())
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return view('user.dashboard', [
            'tripCount' => $request->user()->trips()->count(),
            'upcomingTripCount' => $request->user()->trips()->whereDate('end_date', '>=', today())->count(),
            'openSupportCount' => $request->user()->supportRequests()->where('status', 'open')->count(),
            'trips' => $trips,
            'upcomingTrips' => $upcomingTrips,
        ]);
    }
}
