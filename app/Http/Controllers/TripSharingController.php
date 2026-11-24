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
            'share_permission' => ['required', Rule::in(['view', 'edit'])],
        ]);

        $trip->update($validated);

        return redirect()->route('trips.share', $trip)->with('share_status', 'Sharing settings updated.');
    }

    public function updatePublication(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);
        $validated = $request->validate([
            'is_public' => ['required', 'boolean'],
        ]);

        $trip->update($validated);

        return redirect()->route('trips.index')->with(
            'trip_publication_status',
            $trip->is_public
                ? 'Your itinerary is now listed on the homepage for other users.'
                : 'Your itinerary has been removed from the homepage.',
        );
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

        return view('trips.shared', [
            'trip' => $trip,
            'messages' => $trip->messages()->with('user')->latest()->limit(30)->get()->reverse()->values(),
        ]);
    }

    public function storeSharedMessage(Request $request, string $token): RedirectResponse
    {
        $trip = $this->sharedTrip($token);
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $trip->messages()->create([
            'user_id' => $request->user()?->id,
            'author_name' => $validated['author_name'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('shared.show', $token)->withFragment('shared-messages');
    }

    public function updateSharedTrip(Request $request, string $token): RedirectResponse
    {
        $trip = $this->sharedTrip($token);
        abort_unless($trip->share_permission === 'edit', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:160'],
            'travel_style' => ['required', Rule::in(['relaxed', 'adventure', 'culture'])],
            'activities_text' => ['nullable', 'string', 'max:4000'],
        ]);

        $trip->update([
            'name' => $validated['name'],
            'destination' => $validated['destination'],
            'travel_style' => $validated['travel_style'],
            'activities' => collect(preg_split('/\r\n|\r|\n/', $validated['activities_text'] ?? ''))
                ->map(fn (string $activity): string => trim($activity))
                ->filter()
                ->take(50)
                ->values()
                ->all(),
        ]);

        return redirect()->route('shared.show', $token)->with('shared_status', 'Trip details updated.');
    }

    private function sharedTrip(string $token): Trip
    {
        return Trip::query()
            ->where('share_token', $token)
            ->where('share_enabled', true)
            ->firstOrFail();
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
