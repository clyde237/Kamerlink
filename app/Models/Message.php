<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'sender_type',
        'contenu',
        'fichier_path',
        'fichier_nom',
        'fichier_type',
        'lu_candidat',
        'lu_entreprise',
        'typing_at',
    ];

    protected $casts = [
        'lu_candidat'   => 'boolean',
        'lu_entreprise' => 'boolean',
        'typing_at'     => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Est-ce un fichier image ?
    public function estImage(): bool
    {
        return in_array($this->fichier_type, ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    }
}
