<?php

namespace App\Http\Controllers;

use App\Notifications\AccountApprovalNotification;
use App\Notifications\IntrusionAlertNotification;
use App\Notifications\TripInvitationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function open(Request $request, string $notification): RedirectResponse
    {
        $notificationRecord = $request->user()->notifications()->findOrFail($notification);

        $notificationRecord->markAsRead();

        if ($notificationRecord->type === AccountApprovalNotification::class) {
            if (($notificationRecord->data['event'] ?? null) === 'account_registration_pending') {
                abort_unless($request->user()->isAdmin(), 404);

                return redirect()->route('admin.users.index');
            }

            return redirect()->route('home');
        }

        if ($notificationRecord->type === IntrusionAlertNotification::class) {
            abort_unless($request->user()->isAdmin(), 404);

            return redirect()->route('admin.security.intrusion-alerts.index', ['notification' => $notificationRecord->id]);
        }

        abort_unless($notificationRecord->type === TripInvitationNotification::class, 404);

        $invitationId = $notificationRecord->data['invitation_id'] ?? null;

        abort_unless(is_int($invitationId) || ctype_digit((string) $invitationId), 404);

        return redirect()->route('trip-invitations.account', $invitationId);
    }
}
