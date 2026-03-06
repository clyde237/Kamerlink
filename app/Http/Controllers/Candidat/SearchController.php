<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) {
            return response()->json(['offres' => [], 'entreprises' => []]);
        }

        // ── Recherche dans les offres ──────────────────────
        $offres = Offre::where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('ville', 'like', "%{$query}%")
                  ->orWhere('contract_type', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get(['id', 'title', 'contract_type', 'ville', 'status']);

        // ── Recherche dans les entreprises ─────────────────
        // ✅ Correction : secteur_activite (pas secteur) + nom_entreprise
        $entreprises = Entreprise::whereHas('offres', function ($q) {
                $q->where('status', 'published');
            })
            ->where(function ($q) use ($query) {
                $q->where('nom_entreprise', 'like', "%{$query}%")
                  ->orWhere('secteur_activite', 'like', "%{$query}%")  // ✅ nom correct
                  ->orWhere('ville', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->withCount(['offres as offres_count' => function ($q) {
                $q->where('status', 'published');
            }])
            ->limit(3)
            ->get(['id', 'nom_entreprise', 'secteur_activite', 'ville']); // ✅ nom correct

        // ── Page résultats (si accès direct navigateur) ────
        if (!$request->wantsJson() && !$request->ajax()) {
            return view('candidat.search-results', compact('offres', 'entreprises', 'query'));
        }

        return response()->json([
            'offres'      => $offres,
            'entreprises' => $entreprises,
        ]);
    }
}