<?php

namespace App\Notifications;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NouvelleCandidatureNotification extends Notification
{
    use Queueable;

    public function __construct(public Candidature $candidature) {}

    public function via($notifiable): array
    {
        // Toujours database + mail (pas de condition)
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $nom   = $this->candidature->candidat?->user?->name ?? 'Un candidat';
        $offre = $this->candidature->offre?->title ?? 'votre offre';

        return (new MailMessage)
            ->subject("Nouvelle candidature — {$offre}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("**{$nom}** vient de postuler à votre offre **« {$offre} »**.")
            ->line("Consultez son profil et son CV pour décider de la suite.")
            ->action('Voir la candidature', url('/entreprise/candidatures'))
            ->line("Bonne chance dans votre recrutement !")
            ->salutation("L'équipe KamerLink");
    }

    public function toDatabase($notifiable): array
    {
        $nom   = $this->candidature->candidat?->user?->name ?? 'Un candidat';
        $offre = $this->candidature->offre?->title ?? 'votre offre';

        return [
            'type'           => 'candidature',
            'message'        => "{$nom} a postulé à votre offre « {$offre} ».",
            'candidature_id' => $this->candidature->id,
            'candidat_nom'   => $nom,
            'offre_titre'    => $offre,
            'offre_id'       => $this->candidature->offre_id,
        ];
    }
}
