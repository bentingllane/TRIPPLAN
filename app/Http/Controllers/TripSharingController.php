<?php

namespace App\Http\Controllers;

use App\Mail\TripInvitationMail;
use App\Models\Trip;
use App\Models\TripInvitation;
use App\Models\TripMessage;
use App\Models\User;
use App\Notifications\TripInvitationNotification;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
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
        $this->recordAuditEvent($request, 'trip_sharing_updated', 'Updated sharing settings for trip ID '.$trip->id.'.');

        return redirect()->route('trips.share', $trip)->with('share_status', 'Sharing settings updated.');
    }

    public function updatePublication(Request $request, Trip $trip): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);
        $validated = $request->validate([
            'is_public' => ['required', 'boolean'],
        ]);

        $trip->update($validated);
        $this->recordAuditEvent($request, 'trip_publication_updated', 'Changed community visibility for trip ID '.$trip->id.'.');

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
                Rule::notIn([Str::lower((string) $request->user()->email)]),
                Rule::unique('trip_invitations', 'email')->where(fn (Builder $query): Builder => $query->where('trip_id', $trip->id)),
            ],
            'role' => ['required', Rule::in(['viewer', 'editor'])],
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
            $this->notifyInvitedAccount($invitation, $request->user());
            $this->recordAuditEvent($request, 'trip_invitation_sent', 'Invited a crew member to trip ID '.$trip->id.'.');

            return redirect()->route('trips.share', $trip)
                ->with('share_status', $this->invitationStatus($invitation).' Copy the link below and send it to '.$invitation->email.'.')
                ->with('invite_url', $inviteUrl);
        }

        try {
            Mail::to($invitation->email)->send(new TripInvitationMail(
                tripName: $trip->name,
                destination: $trip->destination,
                inviterName: $request->user()->name,
                role: $invitation->role,
                inviteUrl: $inviteUrl,
            ));
        } catch (Throwable $exception) {
            report($exception);
            $invitation->delete();

            return redirect()->route('trips.share', $trip)->withErrors([
                'email' => 'The invitation could not be delivered. Check your SMTP settings and try again.',
            ]);
        }

        $this->notifyInvitedAccount($invitation, $request->user());
        $this->recordAuditEvent($request, 'trip_invitation_sent', 'Invited a crew member to trip ID '.$trip->id.'.');

        return redirect()->route('trips.share', $trip)
            ->with('share_status', $this->invitationStatus($invitation).' Invitation email sent to '.$invitation->email.'.')
            ->with('invite_url', $inviteUrl);
    }

    public function updateInvitation(Request $request, Trip $trip, TripInvitation $invitation): RedirectResponse
    {
        $trip = $this->ownedTrip($request, $trip);
        $invitation = $trip->invitations()->findOrFail($invitation->id);
        $validated = $request->validate([
            'role' => ['required', Rule::in(['viewer', 'editor'])],
        ]);

        $roleChanged = $invitation->role !== $validated['role'];
        $invitation->update($validated);

        if ($roleChanged) {
            $invitation->load('trip');
            $this->notifyInvitedAccount($invitation, $request->user());
            $this->recordAuditEvent($request, 'trip_invitation_role_updated', 'Changed crew access for invitation ID '.$invitation->id.'.');
        }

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

    public function sharedMessages(string $token): JsonResponse
    {
        return $this->messageFeed($this->sharedTrip($token));
    }

    public function storeSharedMessage(Request $request, string $token): RedirectResponse|JsonResponse
    {
        $trip = $this->sharedTrip($token);
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $message = $trip->messages()->create([
            'user_id' => $request->user()?->id,
            'author_name' => $validated['author_name'],
            'body' => $validated['body'],
        ]);
        $this->recordAuditEvent($request, 'trip_message_sent', 'Sent a message to shared trip ID '.$trip->id.'.');

        return $this->messageResponse($request, $message, route('shared.show', $token));
    }

    public function invitationMessages(string $token): JsonResponse
    {
        $invitation = $this->pendingInvitation($token);

        return $this->messageFeed($invitation->trip);
    }

    public function storeInvitationMessage(Request $request, string $token): RedirectResponse|JsonResponse
    {
        $invitation = $this->pendingInvitation($token);
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $isInvitee = $user && Str::lower($user->email) === $invitation->email;
        $message = $invitation->trip->messages()->create([
            'user_id' => $isInvitee ? $user->id : null,
            'author_name' => $isInvitee ? $user->name : $validated['author_name'],
            'body' => $validated['body'],
        ]);
        $this->recordAuditEvent($request, 'trip_message_sent', 'Sent a message to invited trip ID '.$invitation->trip_id.'.');

        return $this->messageResponse($request, $message, route('trip-invitations.show', $token));
    }

    public function accountInvitationMessages(Request $request, TripInvitation $invitation): JsonResponse
    {
        abort_unless($this->canAccessInvitation($request, $invitation), 404);
        abort_unless($invitation->status === 'pending', 404);

        return $this->messageFeed($invitation->trip);
    }

    public function storeAccountInvitationMessage(Request $request, TripInvitation $invitation): RedirectResponse|JsonResponse
    {
        abort_unless($this->canAccessInvitation($request, $invitation), 404);
        abort_unless($invitation->status === 'pending', 404);
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $message = $invitation->trip->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);
        $this->recordAuditEvent($request, 'trip_message_sent', 'Sent a message to invited trip ID '.$invitation->trip_id.'.');

        return $this->messageResponse($request, $message, route('trip-invitations.account', $invitation));
    }

    private function canAccessInvitation(Request $request, TripInvitation $invitation): bool
    {
        return Str::lower($request->user()->email) === $invitation->email
            || $invitation->trip()->where('user_id', $request->user()->id)->exists();
    }

    private function pendingInvitation(string $token): TripInvitation
    {
        return TripInvitation::query()
            ->where('token', hash('sha256', $token))
            ->where('status', 'pending')
            ->with('trip')
            ->firstOrFail();
    }

    private function messageFeed(Trip $trip): JsonResponse
    {
        $messages = $trip->messages()
            ->with('user')
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (TripMessage $message): array => $this->messageData($message));

        return response()->json(['messages' => $messages])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    private function messageResponse(Request $request, TripMessage $message, string $redirectUrl): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $this->messageData($message->load('user'))], 201)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        return redirect()->to($redirectUrl.'#shared-messages');
    }

    /**
     * @return array{id: int, author: string, body: string, created_at: string}
     */
    private function messageData(TripMessage $message): array
    {
        return [
            'id' => $message->id,
            'author' => $message->display_name,
            'body' => $message->body,
            'created_at' => $message->created_at->toIso8601String(),
        ];
    }

    public function updateSharedTrip(Request $request, string $token): RedirectResponse
    {
        $trip = Trip::query()
            ->where('share_token', $token)
            ->where('share_enabled', true)
            ->first();

        if ($trip) {
            abort_unless($trip->share_permission === 'edit', 403);
        } else {
            $invitation = TripInvitation::query()
                ->where('token', hash('sha256', $token))
                ->where('status', 'pending')
                ->where('role', 'editor')
                ->with('trip')
                ->firstOrFail();

            abort_unless(
                $request->user() && Str::lower($request->user()->email) === $invitation->email,
                403,
            );

            $trip = $invitation->trip;
        }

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
        $this->recordAuditEvent($request, 'shared_trip_updated', 'Updated shared trip ID '.$trip->id.'.');

        return redirect()
            ->route(isset($invitation) ? 'trip-invitations.show' : 'shared.show', $token)
            ->with('shared_status', 'Trip details updated.');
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
            'messages' => $invitation->trip->messages()->with('user')->latest()->limit(30)->get()->reverse()->values(),
        ]);
    }

    public function accountInvitation(Request $request, TripInvitation $invitation): View
    {
        $isTripOwner = $invitation->trip->user_id === $request->user()->id;
        abort_unless($isTripOwner || Str::lower($request->user()->email) === $invitation->email, 403);

        return view('trips.shared', [
            'trip' => $invitation->trip,
            'invitation' => $invitation,
            'accountInvitation' => true,
            'isTripOwner' => $isTripOwner,
            'messages' => $invitation->trip->messages()->with('user')->latest()->limit(30)->get()->reverse()->values(),
        ]);
    }

    public function updateAccountInvitation(Request $request, TripInvitation $invitation): RedirectResponse
    {
        abort_unless(Str::lower($request->user()->email) === $invitation->email, 403);
        abort_unless($invitation->role === 'editor' && $invitation->status === 'pending', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:160'],
            'travel_style' => ['required', Rule::in(['relaxed', 'adventure', 'culture'])],
            'activities_text' => ['nullable', 'string', 'max:4000'],
        ]);

        $invitation->trip->update([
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
        $this->recordAuditEvent($request, 'shared_trip_updated', 'Updated trip ID '.$invitation->trip_id.' through a crew invitation.');

        return redirect()
            ->route('trip-invitations.account', $invitation)
            ->with('shared_status', 'Trip details updated.');
    }

    private function ownedTrip(Request $request, Trip $trip): Trip
    {
        return $request->user()->trips()->findOrFail($trip->id);
    }

    private function notifyInvitedAccount(TripInvitation $invitation, User $inviter): void
    {
        $invitee = User::query()
            ->whereRaw('LOWER(email) = ?', [$invitation->email])
            ->where('id', '!=', $inviter->id)
            ->first();

        if ($invitee) {
            $invitee->notify(new TripInvitationNotification(
                tripName: $invitation->trip->name,
                inviterName: $inviter->name,
                role: $invitation->role,
                invitationId: $invitation->id,
            ));
        }
    }

    private function invitationStatus(TripInvitation $invitation): string
    {
        $inviteeExists = User::query()
            ->whereRaw('LOWER(email) = ?', [$invitation->email])
            ->exists();

        return $inviteeExists
            ? 'In-app notification sent to '.$invitation->email.'.'
            : 'Invitation created for '.$invitation->email.'.';
    }
}
