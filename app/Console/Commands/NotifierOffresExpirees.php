<?php

namespace App\Console\Commands;

use App\Models\Offre;
use App\Notifications\OffreExpirationNotification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class NotifierOffresExpirees extends Command
{
    protected $signature   = 'offres:notifier-expiration';
    protected $description = 'Envoie une notification aux entreprises dont les offres expirent bientôt';

    public function handle(): void
    {
        // Offres qui expirent dans 7 jours ou dans 3 jours
        $seuils = [7, 3];

        foreach ($seuils as $jours) {
            $dateExpiration = Carbon::now()->addDays($jours)->toDateString();

            $offres = Offre::where('status', 'published')
                ->whereDate('date_expiration', $dateExpiration)
                ->with('entreprise.user')
                ->get();

            foreach ($offres as $offre) {
                $entrepriseUser = $offre->entreprise?->user;
                if (!$entrepriseUser) continue;

                $entrepriseUser->notify(
                    new OffreExpirationNotification($offre, $jours)
                );

                $this->info("Notif envoyée : {$offre->title} expire dans {$jours}j");
            }
        }

        $this->info('Vérification des expirations terminée.');
    }
}
