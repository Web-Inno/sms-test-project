<?php

namespace App\Notifications;

use App\Models\ClassSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SessionRescheduledNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly ClassSession $session) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'session_updated',
            'class_session_id' => $this->session->id,
            'status' => $this->session->status?->value,
            'message' => 'A scheduled class session has been updated.',
        ];
    }
}
