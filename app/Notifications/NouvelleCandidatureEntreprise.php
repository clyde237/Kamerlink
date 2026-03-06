<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleCandidatureEntreprise extends Notification
{
    use Queueable;

    protected $candidatures;

    /**
     * Create a new notification instance.
     */
    public function __construct($candidatures)
    {
        $this->candidatures = $candidatures;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if($notifiable->email_notfications) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable):MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle candidature reçue')
            ->line('Un candidat a postulé à votre offre : ' . $this->candidatures->offre->title)
            ->line('Candidat : ' . $this->candidatures->candidat->name)
            ->action('Voir les candidatures', url('/entreprise/candidatures'))
            ->line('Merci d’utiliser notre plateforme.');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Nouvelle candidature pour l’offre ' . $this->candidatures->offre->title,
            'type' => 'candidature',
            'offre_id' => $this->candidatures->offre->id,
            'candidat_id' => $this->candidatures->candidat->id,
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->line('The introduction to the notification.')
    //         ->action('Notification Action', url('/'))
    //         ->line('Thank you for using our application!');
    // }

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
