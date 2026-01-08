<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    protected $fillable = [
        'user_id',
        'telephone',
        'ville',
        'competences',
        'soft_skills',
        'cv_path',
        'niveau_etude',
        'domaine_activite',
        'photo',
        'date_naissance',
        'adresse',
        'linkedin',
        'langues',
        'formations',
    ];

    protected $casts = [
        'competences' => 'array',
        'soft_skills' => 'array',
        'formations' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }
}
