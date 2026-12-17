<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginOtpNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $code) {}

    public function via(object $notifiable): array
    {
        return ! empty($notifiable->email) ? ['mail', 'database'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Login Verification Code')
            ->line("Your 6-digit verification code is: {$this->code}")
            ->line('This code expires in 10 minutes. If you did not attempt to log in, please contact administration.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'login_otp',
            'message' => 'A login verification code was issued for your account.',
        ];
    }
}
