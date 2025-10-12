<?php

namespace App\Notifications;

use App\Mail\VerifyEmailMailable;
use Illuminate\Notifications\Notification;

class VerifyEmailNotification extends Notification
{
    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): VerifyEmailMailable
    {
        return new VerifyEmailMailable($notifiable);
    }
}