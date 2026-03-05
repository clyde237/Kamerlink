<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouveauMessageNotification extends Notification
{
    use Queueable;

    public function __construct(public Message $message) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $candidat    = $this->message->conversation->candidat;
        $nomCandidat = $candidat->user->name ?? 'Un candidat';
        $apercu      = strlen($this->message->body) > 60
            ? substr($this->message->body, 0, 60) . '...'
            : $this->message->body;

        return [
            'type'            => 'message',
            'message'         => "{$nomCandidat} vous a envoyé un message : \"{$apercu}\"",
            'conversation_id' => $this->message->conversation_id,
            'candidat_nom'    => $nomCandidat,
            'lien'            => '/entreprise/chatbox',
        ];
    }
}
