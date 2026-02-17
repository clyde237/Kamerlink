<?php

namespace App\Notifications;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class CandidatureAccepteeNotification extends Notification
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
        // $channels = ['database'];

        // if($notifiable->email_notifications) {
        //     $channels[] = 'mail';
        // }

        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Votre Candidature pour " '. $this->candidature->offre->title . '" a été acceptée',
            'type' => 'candidature',
            'candidature_id' => $this->candidature->id,
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Candidature acceptée')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Bonne nouvelle ! Votre candidature a été acceptée.')
            ->action('Voir mes candidatures', url('/candidat/candidatures'))
            ->line('Félicitations')
            ->success();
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

    // public function accepter($id)
    // {
    //     $candidature = Candidature::with('candidat.user')->findOrFail($id);

    //     // Logique métier
    //     $candidature->status = 'acceptee';
    //     $candidature->save();

    //     // NOTIFICATION
    //     $candidature->candidat->user
    //         ->notify(new CandidatureAccepteeNotification($candidature));

    //     return redirect()->back()->with('success', 'Candidature acceptée');
    // }
}
