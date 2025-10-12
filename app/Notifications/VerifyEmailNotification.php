<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends BaseVerifyEmail
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifica tu Email - Sakila Rentals')
            ->greeting("¡Hola {$notifiable->name}!")
            ->line('Gracias por registrarte en Sakila Rentals.')
            ->line('Por favor, haz clic en el botón de abajo para verificar tu email.')
            ->action('Verificar Email', $verificationUrl)
            ->line('Este enlace expira en 24 horas.')
            ->line('Si no creaste esta cuenta, puedes ignorar este correo.')
            ->salutation('Saludos, Equipo de Sakila Rentals');
    }
}