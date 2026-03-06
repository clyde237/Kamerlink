<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;

class OffresAccueilController extends Controller
{
    // Couleurs et icônes attribuées selon le type de contrat
    private array $contractColors = [
        'CDI'       => ['bg' => 'bg-blue-100',   'text' => 'text-blue-600',   'icon' => 'fa-briefcase'],
        'CDD'       => ['bg' => 'bg-green-100',  'text' => 'text-green-600',  'icon' => 'fa-file-contract'],
        'Stage'     => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'icon' => 'fa-user-graduate'],
        'Freelance' => ['bg' => 'bg-pink-100',   'text' => 'text-pink-600',   'icon' => 'fa-laptop-code'],
        'default'   => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'icon' => 'fa-briefcase'],
    ];

    public function index(Request $request)
    {
        $query = Offre::with('entreprise.user')
            ->where('status', 'published');

        // ── Recherche mot-clé ─────────────────────────────────────────────────
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title',       'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('departement', 'like', "%{$q}%");
            });
        }

        // ── Recherche localisation ────────────────────────────────────────────
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where('ville', 'like', "%{$location}%");
        }

        // ── Filtre type de contrat ────────────────────────────────────────────
        if ($request->filled('types')) {
            $query->whereIn('contract_type', $request->types);
        }

        // ── Filtre ville (select) ─────────────────────────────────────────────
        if ($request->filled('ville') && $request->ville !== 'toutes') {
            $query->where('ville', $request->ville);
        }

        // ── Tri ───────────────────────────────────────────────────────────────
        match ($request->get('sort', 'recent')) {
            'recent' => $query->latest('created_at'),
            'salary' => $query->orderByRaw("ISNULL(salary), salary ASC"),
            default  => $query->latest('created_at'),
        };

        $offres = $query->paginate(9)->withQueryString();

        // ── Compteurs par catégorie (pour la section "Explorez par Catégorie") ─
        $countEmplois   = Offre::where('status', 'published')
            ->whereIn('contract_type', ['CDI', 'CDD'])->count();
        $countStages    = Offre::where('status', 'published')
            ->where('contract_type', 'Stage')->count();
        $countFreelance = Offre::where('status', 'published')
            ->where('contract_type', 'Freelance')->count();
        $countTotal     = Offre::where('status', 'published')->count();

        // ── Villes disponibles pour le filtre ─────────────────────────────────
        $villes = Offre::where('status', 'published')
            ->whereNotNull('ville')
            ->distinct()
            ->pluck('ville')
            ->sort()
            ->values();

        return view('offres-accueil', compact(
            'offres',
            'countEmplois',
            'countStages',
            'countFreelance',
            'countTotal',
            'villes'
        ));
    }

    /**
     * Retourne le style (bg + text + icon) selon le type de contrat
     */
    public static function contractStyle(string $type): array
    {
        $map = [
            'CDI'       => ['bg' => 'bg-blue-100',   'text' => 'text-blue-600',   'icon' => 'fa-briefcase'],
            'CDD'       => ['bg' => 'bg-green-100',  'text' => 'text-green-600',  'icon' => 'fa-file-contract'],
            'Stage'     => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'icon' => 'fa-user-graduate'],
            'Freelance' => ['bg' => 'bg-pink-100',   'text' => 'text-pink-600',   'icon' => 'fa-laptop-code'],
        ];
        return $map[$type] ?? ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'icon' => 'fa-briefcase'];
    }
}
