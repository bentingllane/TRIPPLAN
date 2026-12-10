<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class TripInvitationNotification extends Notification
{
    public function __construct(
        public string $tripName,
        public string $inviterName,
        public string $role,
        public int $invitationId,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, int|string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'trip_name' => $this->tripName,
            'inviter_name' => $this->inviterName,
            'role' => $this->role,
            'invitation_id' => $this->invitationId,
        ];
    }
}
