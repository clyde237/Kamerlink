<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Entreprise extends Model
{
    protected $fillable = [
        'user_id',
        'logo',
        'nom_entreprise',
        'identifiant_unique',
        'nif_siret',
        'secteur_activite',
        'taille_entreprise',
        'adresse',
        'region',
        'ville',
        'quartier',
        'pays',
        'email_contact',
        'email_professionnel',
        'telephone',
        'site_web',
        'nom_responsable',
        'fonction_responsable',
        'telephone_responsable',
        'email_responsable',
        'nombre_employes',
        'description',
        'avantages',
        'linkedin_url',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        // Paramètres compte
        'new_application_alert',
        'weekly_report',
        'public_company_profile',
    ];

    protected $casts = [
        'avantages'               => 'array',
        'new_application_alert'   => 'boolean',
        'weekly_report'           => 'boolean',
        'public_company_profile'  => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offres()
    {
        return $this->hasMany(Offre::class);
    }
}