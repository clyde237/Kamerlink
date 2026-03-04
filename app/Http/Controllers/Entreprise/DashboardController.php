<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Offre;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Rappel;

class DashboardController extends Controller
{
    public function index()
    {
        $user       = Auth::user();
        $entreprise = $user->entreprise;

        // ── Offres ──────────────────────────────────────────
        // Offres actives (publiées)
        $offresActives = Offre::where('entreprise_id', $entreprise->id)
            ->where('status', 'published')
            ->count();

        // Nouvelles offres cette semaine
        $nouvellesOffres = Offre::where('entreprise_id', $entreprise->id)
            ->where('status', 'published')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        // ── Candidatures ─────────────────────────────────────
        // Total candidatures reçues
        $totalCandidatures = Candidature::whereHas('offre', function ($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id);
        })->count();

        // Nouvelles candidatures aujourd'hui
        $candidaturesToday = Candidature::whereHas('offre', function ($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id);
        })->whereDate('created_at', today())->count();

        // ── Entretiens (= candidatures acceptées) ────────────
        $entretiens = Candidature::whereHas('offre', function ($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id);
        })->where('statut', 'accepte')->count();

        // Acceptées cette semaine
        $entretiensSeamine = Candidature::whereHas('offre', function ($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id);
        })
        ->where('statut', 'accepte')
        ->where('updated_at', '>=', Carbon::now()->subDays(7))
        ->count();

        // ── Messages non lus ─────────────────────────────────
        $messagesNonLus = Message::whereHas('conversation', function ($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id);
        })
        ->where('sender_type', 'candidat')
        ->where('lu_entreprise', false)
        ->whereNull('typing_at')
        ->count();

        // ── Score RH ─────────────────────────────────────────
        $scoreRH = $this->calculateScoreRH($entreprise, $offresActives, $totalCandidatures);

        // ── Annonces les plus populaires ─────────────────────
        $offresPopulaires = Offre::withCount('candidatures')
            ->where('entreprise_id', $entreprise->id)
            ->where('status', 'published')
            ->orderByDesc('candidatures_count')
            ->take(3)
            ->get();

        // ── Candidatures récentes ─────────────────────────────
        $candidaturesRecentes = Candidature::with(['candidat.user', 'offre'])
            ->whereHas('offre', function ($q) use ($entreprise) {
                $q->where('entreprise_id', $entreprise->id);
            })
            ->latest()
            ->take(5)
            ->get();

        $rappels = Rappel::where('entreprise_id', $entreprise->id)
            ->orderBy('completee')
            ->orderBy('date_rappel')
            ->orderByDesc('created_at')
            ->get();

        return view('entreprise.dashboard', compact(
            'offresActives',
            'nouvellesOffres',
            'totalCandidatures',
            'candidaturesToday',
            'entretiens',
            'entretiensSeamine',
            'messagesNonLus',
            'scoreRH',
            'offresPopulaires',
            'candidaturesRecentes',
            'rappels',
        ));
    }

    // ── Score RH calculé dynamiquement ───────────────────────
    private function calculateScoreRH($entreprise, int $offresActives, int $totalCandidatures): int
    {
        $score = 30; // base

        // Profil entreprise complété
        if (!empty($entreprise->description))    $score += 15;
        if (!empty($entreprise->logo))           $score += 10;
        if (!empty($entreprise->site_web))       $score += 5;
        if (!empty($entreprise->nom_entreprise)) $score += 5;

        // Activité recrutement
        if ($offresActives >= 1)  $score += 10;
        if ($offresActives >= 3)  $score += 5;
        if ($totalCandidatures >= 5)  $score += 10;
        if ($totalCandidatures >= 20) $score += 10;

        return min(99, $score);
    }
}
