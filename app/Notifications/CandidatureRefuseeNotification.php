<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CandidatureRefuseeNotification extends Notification
{
    use Queueable;

    public $candidature;

    /**
     * Create a new notification instance.
     */
    public function __construct($candidature)
    {
        $this->candidature = $candidature;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {


        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Candidature refusée')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Nous sommes désolés, votre candidature n’a pas été retenue.')
            ->action('Voir mes candidatures', url('/candidat/candidatures'))
            ->error();
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Votre Candidature pour " '. $this->candidature->offre->title. '" a été refusée',
            'type' => 'candidatures',
            'candidatures_id' => $this->candidature->id,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
