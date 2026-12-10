<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class AccountApprovalNotification extends Notification
{
    public function __construct(
        public string $event,
        public string $accountName,
        public string $accountEmail,
        public ?string $role = null,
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

    /** @return array<string, string|null> */
    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'account_name' => $this->accountName,
            'account_email' => $this->accountEmail,
            'role' => $this->role,
        ];
    }
}
