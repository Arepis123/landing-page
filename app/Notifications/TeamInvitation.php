<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamInvitation extends Notification
{
    public function __construct(public string $token, public string $invitedBy) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $site = config('site.name');
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->email, 'invite' => 1]);

        return (new MailMessage)
            ->subject("You're invited to the {$site} admin")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$this->invitedBy} has invited you to help manage the {$site} website.")
            ->action('Set your password', $url)
            ->line('This link works for 7 days. If you were not expecting this invitation, you can ignore this e-mail.');
    }
}
