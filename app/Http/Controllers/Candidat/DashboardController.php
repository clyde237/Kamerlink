<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidature;
use App\Models\Offre;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Non authentifié');
        }

        $candidat = $user->candidat;
        $stats = [
            'total' => 0,
        ];
        $candidaturesSemaine = 0;
        $dernieresCandidatures = collect([]);
        $matching = 0;
        $taches = collect([]);

        if ($candidat) {
            $stats = [
                'total' => Candidature::where('candidat_id', $candidat->id)->count(),
            ];

            $candidaturesSemaine = Candidature::where('candidat_id', $candidat->id)
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->count();

            $dernieresCandidatures = Candidature::with('offre.entreprise')
                ->where('candidat_id', $candidat->id)
                ->latest()
                ->take(5)
                ->get();

            $matching = $this->calculateMatchingScore($candidat);
            // Photo de profil
            if (!$candidat->photo) {
                $taches->push([
                    'titre'     => 'Ajouter une photo de profil',
                    'detail'    => 'Les profils avec photo sont 3× plus consultés',
                    'completee' => false,
                    'lien'      => route('candidat.profil'),
                    'icone'     => 'fa-camera',
                ]);
            } else {
                $taches->push([
                    'titre'     => 'Photo de profil ajoutée',
                    'detail'    => 'Votre profil est plus attractif',
                    'completee' => true,
                    'lien'      => null,
                    'icone'     => 'fa-circle-user',
                ]);
            }

            // Bio et compétences
            if (empty($candidat->bio) && empty($candidat->competences)) {
                $taches->push([
                    'titre'     => 'Compléter votre profil',
                    'detail'    => 'Ajoutez votre bio et vos compétences',
                    'completee' => false,
                    'lien'      => route('candidat.profil'),
                    'icone'     => 'fa-user-pen',
                ]);
            } else {
                $taches->push([
                    'titre'     => 'Profil complété',
                    'detail'    => 'Bio et compétences renseignées',
                    'completee' => true,
                    'lien'      => null,
                    'icone'     => 'fa-user-check',
                ]);
            }

            // Première candidature
            if ($stats['total'] === 0) {
                $taches->push([
                    'titre'     => 'Postuler à votre première offre',
                    'detail'    => 'Des opportunités vous attendent',
                    'completee' => false,
                    'lien'      => route('candidat.offres'),
                    'icone'     => 'fa-paper-plane',
                ]);
            } else {
                $taches->push([
                    'titre'     => 'Première candidature envoyée',
                    'detail'    => $stats['total'] . ' candidature(s) au total',
                    'completee' => true,
                    'lien'      => null,
                    'icone'     => 'fa-paper-plane',
                ]);
            }

            // Messages non lus — sera pleinement actif quand le chatbox sera fait
            // if ($messagesNonLus > 0) {
            //     $taches->push([
            //         'titre'     => 'Répondre à vos messages',
            //         'detail'    => $messagesNonLus . ' message(s) non lu(s) en attente',
            //         'completee' => false,
            //         'lien'      => route('candidat.chatbox'),
            //         'icone'     => 'fa-comment-dots',
            //     ]);
            // }

            $messagesNonLus = \App\Models\Conversation::whereHas('messages', function ($q) use ($candidat) {
                $q->where('sender_type', 'entreprise')
                    ->where('lu_candidat', false);
            })->where('candidat_id', $candidat->id)->count();

            if ($messagesNonLus > 0) {
                $taches->push([
                    'titre'     => 'Répondre à vos messages',
                    'detail'    => $messagesNonLus . ' message(s) non lu(s) en attente',
                    'completee' => false,
                    'lien'      => route('candidat.chatbox'),
                    'icone'     => 'fa-comment-dots',
                ]);
            }
        }

        // $messagesNonLus = $user->unreadNotifications()->count();

        $offresRecommandees = Offre::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // ✅ Compteur total des offres recommandées
        $totalRecommandations = Offre::where('status', 'published')->count();

        // ✅ Nouvelles offres aujourd'hui
        $nouvellesAujourdhui = Offre::where('status', 'published')
            ->whereDate('created_at', today())
            ->count();

        $alertes = $user->unreadNotifications()->count();

        return view('candidat.dashboard', compact(
            'stats',
            'candidaturesSemaine',
            'dernieresCandidatures',
            'matching',
            'messagesNonLus',
            'offresRecommandees',
            'taches',
            'totalRecommandations',
            'nouvellesAujourdhui',
            'alertes',
        ));
    }

    private function calculateMatchingScore($candidat): int
    {
        if (!$candidat) {
            return 0;
        }

        $score = 20;

        if ($candidat->cv_path) {
            $score += 35;
        }

        if (!empty($candidat->bio) || !empty($candidat->competences)) {
            $score += 15;
        }

        $count = Candidature::where('candidat_id', $candidat->id)->count();
        if ($count >= 3)  $score += 10;
        if ($count >= 8)  $score += 10;
        if ($count >= 15) $score += 10;

        return min(98, $score);
    }
}
