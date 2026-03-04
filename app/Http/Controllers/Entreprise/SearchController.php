<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $entreprise = Auth::user()->entreprise;
        $query      = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['offres' => [], 'candidatures' => []]);
        }

        // ── Recherche dans les offres ──────────────────────
        $offres = Offre::where('entreprise_id', $entreprise->id)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('ville', 'like', "%{$query}%")
                    ->orWhere('departement', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get(['id', 'title', 'contract_type', 'ville', 'status']);

        // ── Recherche dans les candidatures ───────────────
        $candidatures = Candidature::with(['candidat.user', 'offre'])
            ->whereHas('offre', function ($q) use ($entreprise) {
                $q->where('entreprise_id', $entreprise->id);
            })
            ->whereHas('candidat.user', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orWhereHas('offre', function ($q) use ($query, $entreprise) {
                $q->where('entreprise_id', $entreprise->id)
                    ->where('title', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(fn($c) => [
                'id'     => $c->id,
                'nom'    => $c->candidat?->user?->name ?? '—',
                'offre'  => $c->offre?->title ?? '—',
                'statut' => $c->statut,
            ]);

        // ── Vue résultats (si pas JSON) ───────────────────
        if (!$request->wantsJson() && !$request->ajax()) {
            return view('entreprise.search-results', compact(
                'offres',
                'candidatures',
                'query'
            ));
        }

        return response()->json([
            'offres'        => $offres,
            'candidatures'  => $candidatures,
        ]);
    }
}
