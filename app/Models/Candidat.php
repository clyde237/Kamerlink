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
        'formations',
        'experiences',
        'langues',
        'interets',
    ];

    protected $casts = [
        'competences'   => 'array',
        'soft_skills'   => 'array',
        'experiences'   => 'array',
        'formations'    => 'array',
        'langues'       => 'array',
        'interets'      => 'array',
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
