<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EnrollmentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Enrollment $enrollment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'enrollment_confirmed',
            'enrollment_id' => $this->enrollment->id,
            'class_section_id' => $this->enrollment->class_section_id,
            'message' => 'Your enrollment has been confirmed.',
        ];
    }
}
