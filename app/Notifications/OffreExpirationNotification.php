<?php

namespace App\Notifications;

use App\Models\Offre;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OffreExpirationNotification extends Notification
{
    use Queueable;

    public function __construct(public Offre $offre, public int $joursRestants) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $urgence = $this->joursRestants <= 3 ? '🔴' : '🟡';

        return (new MailMessage)
            ->subject("{$urgence} Votre offre expire dans {$this->joursRestants} jour(s)")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Votre offre **« {$this->offre->title} »** expire dans **{$this->joursRestants} jour(s)**.")
            ->line("Pensez à la renouveler pour continuer à recevoir des candidatures.")
            ->action('Gérer mes offres', route('entreprise.offres'))
            ->salutation("L'équipe JobConnect");
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'           => 'candidature',
            'message'        => "Votre offre « {$this->offre->title} » expire dans {$this->joursRestants} jour(s). Pensez à la renouveler.",
            'offre_id'       => $this->offre->id,
            'offre_titre'    => $this->offre->title,
            'jours_restants' => $this->joursRestants,
        ];
    }
}
