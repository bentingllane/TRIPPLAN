<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class IntrusionAlertNotification extends Notification
{
    public function __construct(
        public string $email,
        public string $ipAddress,
        public int $attempts,
        public string $lastAttemptAt,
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

    /** @return array<string, string|int> */
    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => 'intrusion_alert',
            'email' => $this->email,
            'ip_address' => $this->ipAddress,
            'attempts' => $this->attempts,
            'last_attempt_at' => $this->lastAttemptAt,
        ];
    }
}
