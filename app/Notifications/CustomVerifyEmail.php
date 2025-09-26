<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends BaseVerifyEmail
{
    /**
     * Construire l'email de vérification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Confirmez votre adresse email 🚀')
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line('Merci de vous être inscrit sur notre plateforme.')
            ->action('Valider mon email', $this->verificationUrl($notifiable))
            ->line('⚠️ Ce lien expirera dans 60 minutes.')
            ->line('Si vous n’êtes pas à l’origine de cette inscription, ignorez simplement ce message.');
    }
}
