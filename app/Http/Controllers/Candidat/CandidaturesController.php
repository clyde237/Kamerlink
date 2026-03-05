<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Notifications\NouvelleCandidatureNotification;
use App\Notifications\CandidatureRetireeNotification;

class CandidaturesController extends Controller
{
    public function index(Request $request)
    {
        $candidat = Auth::user()->candidat;

        $query = Candidature::with(['offre.entreprise'])
            ->where('candidat_id', $candidat->id);

        if ($request->filled('statut') && $request->statut !== 'all') {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('offre', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })->orWhereHas('offre.entreprise', function ($q) use ($search) {
                $q->where('nom_entreprise', 'like', "%{$search}%");
            });
        }

        $sortField     = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        switch ($sortField) {
            case 'company':
                $query->join('offres', 'candidatures.offre_id', '=', 'offres.id')
                    ->join('entreprises', 'offres.entreprise_id', '=', 'entreprises.id')
                    ->orderBy('entreprises.nom_entreprise', $sortDirection)
                    ->select('candidatures.*');
                break;
            case 'status':
                $query->orderBy('statut', $sortDirection);
                break;
            default:
                $query->orderBy('created_at', $sortDirection);
        }

        $candidatures = $query->paginate(10);

        $stats = [
            'total'    => Candidature::where('candidat_id', $candidat->id)->count(),
            'nouveau'  => Candidature::where('candidat_id', $candidat->id)->where('statut', 'nouveau')->count(),
            'en_cours' => Candidature::where('candidat_id', $candidat->id)->where('statut', 'en-cours')->count(),
            'accepte'  => Candidature::where('candidat_id', $candidat->id)->where('statut', 'accepte')->count(),
            'refuse'   => Candidature::where('candidat_id', $candidat->id)->where('statut', 'refuse')->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json(['candidatures' => $candidatures, 'stats' => $stats]);
        }

        return view('candidat.candidatures', compact('candidatures', 'stats'));
    }

    public function show($id)
    {
        $candidat = Auth::user()->candidat;

        $candidature = Candidature::with(['offre.entreprise', 'candidat.user'])
            ->where('candidat_id', $candidat->id)
            ->findOrFail($id);

        return response()->json($candidature);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'offre_id'          => 'required|exists:offres,id',
            'lettre_motivation' => 'nullable|string|max:10000',
            'cv_path'           => 'nullable|file|mimes:pdf,doc,docx|max:4096',
        ]);

        $candidat = Auth::user()->candidat;

        // Vérifier si déjà candidaté
        $existante = Candidature::where('candidat_id', $candidat->id)
            ->where('offre_id', $validated['offre_id'])
            ->first();

        if ($existante) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà postulé à cette offre.',
            ], 422);
        }

        // Gérer le CV
        $cvPath = $candidat->cv_path;
        if ($request->hasFile('cv_path')) {
            $cvPath = $request->file('cv_path')->store('cvs', 'public');
        }

        // Créer la candidature
        $candidature = Candidature::create([
            'candidat_id'       => $candidat->id,
            'offre_id'          => $validated['offre_id'],
            'lettre_motivation' => $validated['lettre_motivation'] ?? null,
            'cv_path'           => $cvPath,
            'statut'            => 'nouveau',
        ]);

        // ── Notifier l'entreprise (BDD + email) ──────────────
        try {
            $candidature->load(['candidat.user', 'offre.entreprise.user']);
            $entrepriseUser = $candidature->offre?->entreprise?->user ?? null;

            if ($entrepriseUser) {
                $entrepriseUser->notify(new NouvelleCandidatureNotification($candidature));
                Log::info("Notification envoyée à {$entrepriseUser->email} pour candidature #{$candidature->id}");
            } else {
                Log::warning("Entreprise introuvable pour l'offre #{$candidature->offre_id}");
            }
        } catch (\Exception $e) {
            Log::error('Erreur notification nouvelle candidature: ' . $e->getMessage());
        }

        return response()->json([
            'success'     => true,
            'message'     => 'Candidature envoyée avec succès !',
            'candidature' => $candidature,
        ]);
    }

    public function destroy($id)
    {
        $candidat = Auth::user()->candidat;

        $candidature = Candidature::where('id', $id)
            ->where('candidat_id', $candidat->id)
            ->where('statut', '!=', 'accepte')
            ->firstOrFail();

        // ── Notifier l'entreprise du retrait ─────────────────
        try {
            $candidature->load(['candidat.user', 'offre.entreprise.user']);
            $entrepriseUser = $candidature->offre?->entreprise?->user ?? null;

            if ($entrepriseUser) {
                $entrepriseUser->notify(new CandidatureRetireeNotification($candidature));
            }
        } catch (\Exception $e) {
            Log::error('Erreur notification retrait candidature: ' . $e->getMessage());
        }

        $candidature->delete(); // ⚠️ supprimé le double delete() qui existait

        return response()->json([
            'success' => true,
            'message' => 'Candidature retirée avec succès.',
        ]);
    }

    public function showDetails($id)
    {
        $candidat = Auth::user()->candidat;

        $candidature = Candidature::with(['offre.entreprise', 'candidat.user'])
            ->where('candidat_id', $candidat->id)
            ->findOrFail($id);

        return response()->json($candidature);
    }
}
