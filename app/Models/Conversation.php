<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'candidature_id',
        'candidat_id',
        'entreprise_id',
        'initiee_par_entreprise',
        'candidat_last_seen',
        'entreprise_last_seen',
    ];

    protected $casts = [
        'candidat_last_seen' => 'datetime',
        'entreprise_last_seen' => 'datetime',
    ];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }

    public function candidat()
    {
        return $this->belongsTo(Candidat::class);
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function dernierMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // Nombre de messages non lus pour le candidat
    public function nonLusCandidат()
    {
        return $this->messages()->where('lu_candidat', false)
            ->where('sender_type', 'entreprise')->count();
    }

    // Nombre de messages non lus pour l'entreprise
    public function nonLusEntreprise()
    {
        return $this->messages()->where('lu_entreprise', false)
            ->where('sender_type', 'candidat')->count();
    }


}
