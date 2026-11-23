<?php

namespace App\Http\Controllers;

use App\Mail\TripInvitationMail;
use App\Models\Trip;
use App\Models\TripInvitation;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TripSharingController extends Controller
{
    public function show(Request $request, Trip $trip): View
    {
        $trip = $this->ownedTrip($request, $trip);

        if (! $trip->share_token) {
            $trip->update(['share_token' => Str::random(48)]);
        }

        return view('trips.share', [
            'trip' => $trip,
            'invitations' => $trip->invitations()->latest()->get(),
            'shareUrl' => $request->getSchemeAndHttpHost().route('shared.show', $trip->share_token, false),
        ]);
    }

    public function updateAccess(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);
        $validated = $request->validate([
            'share_enabled' => ['required', 'boolean'],
            'share_permission' => ['required', Rule::in(['view'])],
        ]);

        $trip->update($validated);

        return redirect()->route('trips.share', $trip)->with('share_status', 'Sharing settings updated.');
    }

    public function invite(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('trip_invitations', 'email')->where(fn (Builder $query): Builder => $query->where('trip_id', $trip->id)),
            ],
            'role' => ['required', Rule::in(['viewer'])],
        ]);

        $rawToken = Str::random(64);
        $invitation = $trip->invitations()->create([
            'invited_by' => $request->user()->id,
            'email' => Str::lower($validated['email']),
            'role' => $validated['role'],
            'status' => 'pending',
            'token' => hash('sha256', $rawToken),
        ]);
        $inviteUrl = route('trip-invitations.show', $rawToken);

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return redirect()->route('trips.share', $trip)
                ->with('share_status', 'Invitation link created. Copy the link below and send it to '.$invitation->email.'.')
                ->with('invite_url', $inviteUrl);
        }

        try {
            Mail::to($invitation->email)->send(new TripInvitationMail(
                tripName: $trip->name,
                destination: $trip->destination,
                inviterName: $request->user()->name,
                inviteUrl: $inviteUrl,
            ));
        } catch (Throwable $exception) {
            report($exception);
            $invitation->delete();

            return redirect()->route('trips.share', $trip)->withErrors([
                'email' => 'The invitation could not be delivered. Check your SMTP settings and try again.',
            ]);
        }

        return redirect()->route('trips.share', $trip)
            ->with('share_status', 'Invitation email sent to '.$invitation->email.'.')
            ->with('invite_url', $inviteUrl);
    }

    public function updateInvitation(Request $request, Trip $trip, TripInvitation $invitation): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);
        $invitation = $trip->invitations()->findOrFail($invitation->id);
        $validated = $request->validate([
            'role' => ['required', Rule::in(['viewer'])],
        ]);

        $invitation->update($validated);

        return redirect()->route('trips.share', $trip)->with('share_status', 'Crew access updated.');
    }

    public function publicShow(string $token): View
    {
        $trip = Trip::query()
            ->where('share_token', $token)
            ->where('share_enabled', true)
            ->firstOrFail();

        return view('trips.shared', ['trip' => $trip]);
    }

    public function invitationShow(string $token): View
    {
        $invitation = TripInvitation::query()
            ->where('token', hash('sha256', $token))
            ->where('status', 'pending')
            ->with('trip')
            ->firstOrFail();

        return view('trips.shared', [
            'trip' => $invitation->trip,
            'invitation' => $invitation,
        ]);
    }

    private function ownedTrip(Request $request, Trip $trip): Trip
    {
        return $request->user()->trips()->findOrFail($trip->id);
    }
}
