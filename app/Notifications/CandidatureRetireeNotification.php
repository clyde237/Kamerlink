<?php

namespace App\Notifications;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CandidatureRetireeNotification extends Notification
{
    use Queueable;

    public function __construct(public Candidature $candidature) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $nom   = $this->candidature->candidat?->user?->name ?? 'Un candidat';
        $offre = $this->candidature->offre?->title ?? 'votre offre';

        return (new MailMessage)
            ->subject("Candidature retirée — {$offre}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("**{$nom}** a retiré sa candidature pour votre offre **« {$offre} »**.")
            ->line("Vous pouvez consulter les autres candidatures restantes.")
            ->action('Voir les candidatures', url('/entreprise/candidatures'))
            ->salutation("L'équipe KamerLink");
    }

    public function toDatabase($notifiable): array
    {
        $nom   = $this->candidature->candidat?->user?->name ?? 'Un candidat';
        $offre = $this->candidature->offre?->title ?? 'votre offre';

        return [
            'type'         => 'candidature',
            'message'      => "{$nom} a retiré sa candidature pour « {$offre} ».",
            'candidat_nom' => $nom,
            'offre_titre'  => $offre,
            'offre_id'     => $this->candidature->offre_id,
        ];
    }
}
