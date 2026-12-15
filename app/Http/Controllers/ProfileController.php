<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $trips = $user->trips();

        return view('profile', [
            'user' => $user,
            'tripCount' => (clone $trips)->count(),
            'destinationCount' => (clone $trips)->distinct('destination')->count('destination'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);
        $this->recordAuditEvent($request, 'profile_updated', 'Updated profile information.');

        return redirect()->route('profile')->with('profile_status', 'Your profile has been updated.');
    }
}
