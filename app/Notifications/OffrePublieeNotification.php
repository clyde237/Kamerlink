<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class OffrePublieeNotification extends Notification
{
    use Queueable;

    public $offre;

    /**
     * Create a new notification instance.
     */
    public function __construct($offre)
    {
        $this->offre = $offre;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {

        $channels = ['database'];

        if($notifiable->email_notifications) {
            $channels[] = 'mail';
        }
        return $channels;
    }


    //stockage en base de données

    public function toDatabase($notifiable) {

        return [
            'message' => 'Nouvelle offre publiée :' . $this->offre->title,
            'offre_id' => $this->offre->id,
            'type' => 'offre',
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouvelle offre d\'emploi')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Une nouvelle offre vient d\'etre publiée.')
            ->action('voir l\'offre', url('/offres/' . $this->offre->id))
            ->line('Bonne Chance !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    // public function toArray(object $notifiable): array
    // {
    //     return [
    //         //
    //     ];
    // }
}
