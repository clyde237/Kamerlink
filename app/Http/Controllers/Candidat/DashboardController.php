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
        }

        $messagesNonLus = $user->unreadNotifications()->count();

        $offresRecommandees = Offre::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('candidat.dashboard', compact(
            'stats',
            'candidaturesSemaine',
            'dernieresCandidatures',
            'matching',
            'messagesNonLus',
            'offresRecommandees'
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
