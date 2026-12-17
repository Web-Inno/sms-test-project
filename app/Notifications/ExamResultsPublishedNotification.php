<?php

namespace App\Notifications;

use App\Models\Examination;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ExamResultsPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Examination $examination) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'exam_results_published',
            'examination_id' => $this->examination->id,
            'title' => $this->examination->title,
            'message' => "Results for {$this->examination->title} have been published.",
        ];
    }
}
