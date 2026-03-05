<?php

namespace App\Notifications;

use App\Models\Candidat;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ProfilCandidatCompleteNotification extends Notification
{
    use Queueable;

    public function __construct(public Candidat $candidat) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $nom = $this->candidat->user?->name ?? 'Un candidat';

        return (new MailMessage)
            ->subject("Profil complété — {$nom}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("**{$nom}** vient de compléter son profil.")
            ->line("Ses informations (bio, photo, CV, localisation) sont maintenant disponibles.")
            ->action('Voir les candidatures', route('entreprise.candidatures'))
            ->salutation("L'équipe JobConnect");
    }

    public function toDatabase($notifiable): array
    {
        $nom = $this->candidat->user?->name ?? 'Un candidat';

        return [
            'type'         => 'profil',
            'message'      => "{$nom} a complété son profil. Consultez ses informations mises à jour.",
            'candidat_id'  => $this->candidat->id,
            'candidat_nom' => $nom,
        ];
    }
}
