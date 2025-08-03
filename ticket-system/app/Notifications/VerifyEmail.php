<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyEmail extends Notification
{
    use Queueable;


    #that define the channeel which email send on it like mail ,sms ,database
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
{
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $notifiable->getKey(), // Check if $notifiable is null
            'hash' => sha1($notifiable->getEmailForVerification())
        ]
    );

    return (new MailMessage)
        ->subject('Verify Your Email')
        ->line('Click the button to verify your email:')
        ->action('Verify Email', $verificationUrl);
}
}
