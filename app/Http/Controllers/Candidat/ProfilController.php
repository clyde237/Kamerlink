<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $candidat = $user->candidat;
        $candidaturesCount = $candidat?->candidatures()->count() ?? 0;
        $profilCompletion = $this->calculateProfileCompletion($candidat);

        return view('candidat.profil', compact('candidat', 'user', 'candidaturesCount', 'profilCompletion'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $candidat = $user->candidat ?? abort(404);

        $request->validate([
            'name' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'required|string|max:100',
            'date_naissance' => 'nullable|date',
            'linkedin' => 'nullable|url',
            'niveau_etude' => ['required', Rule::in(['Master', 'Licence', 'BTS/DUT', 'Baccalauréat'])],
            'domaine_activite' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'competences' => 'nullable|array',
            'competences.*' => 'string|max:50',
            'soft_skills' => 'nullable|array',
            'soft_skills.*' => 'string|max:50',
            'formations' => 'nullable|array',
            'experiences' => 'nullable|array',
            'langues' => 'nullable|array',
            'interets' => 'nullable|array',
            'interets.*' => 'string|max:50',
        ]);

        /** @var \App\Models\User|null $user */
        $user->name = $request->name;
        $user->save();

        $candidat->telephone = $request->telephone;
        $candidat->adresse = $request->adresse;
        $candidat->ville = $request->ville;
        $candidat->date_naissance = $request->date_naissance;
        $candidat->linkedin = $request->linkedin;
        $candidat->niveau_etude = $request->niveau_etude;
        $candidat->domaine_activite = $request->domaine_activite;
        $candidat->competences = array_filter($request->competences ?? []);
        $candidat->soft_skills = array_filter($request->soft_skills ?? []);

        // Formations
        $formations = [];
        if ($request->filled('formations')) {
            foreach ($request->formations as $item) {
                if (is_array($item)) {
                    $titre = trim($item['titre'] ?? '');
                    $etablissement = trim($item['etablissement'] ?? '');
                    $dates = trim($item['dates'] ?? '');
                    $description = trim($item['description'] ?? '');
                    if ($titre && $etablissement && $dates) {
                        $formations[] = compact('titre', 'etablissement', 'dates', 'description');
                    }
                }
            }
        }
        $candidat->formations = array_reverse($formations);

        // Expériences
        $experiences = [];
        if ($request->filled('experiences')) {
            foreach ($request->experiences as $item) {
                if (is_array($item)) {
                    $poste = trim($item['poste'] ?? '');
                    $entreprise = trim($item['entreprise'] ?? '');
                    $dates = trim($item['dates'] ?? '');
                    $description = trim($item['description'] ?? '');
                    if ($poste && $entreprise && $dates) {
                        $experiences[] = compact('poste', 'entreprise', 'dates', 'description');
                    }
                }
            }
        }
        $candidat->experiences = array_reverse($experiences);

        // Langues
        $langues = [];
        if ($request->filled('langues')) {
            foreach ($request->langues as $langue => $niveau) {
                $langue = trim($langue);
                $niveau = trim($niveau);
                if ($langue && $niveau) {
                    $langues[$langue] = $niveau;
                }
            }
        }
        $candidat->langues = $langues;

        // Centres d'intérêt
        $candidat->interets = array_filter($request->interets ?? []);

        // Photo
        if ($request->hasFile('photo')) {
            if ($candidat->photo && Storage::disk('public')->exists($candidat->photo)) {
                Storage::disk('public')->delete($candidat->photo);
            }
            $path = $request->file('photo')->store('photos/candidats', 'public');
            $candidat->photo = $path;
        }

        $candidat->save();

        return redirect()->route('candidat.profil')->with('success', 'Profil mis à jour avec succès !');
    }

    private function calculateProfileCompletion($candidat)
    {
        if (!$candidat) return 0;

        $fields = [
            $candidat->telephone,
            $candidat->ville,
            $candidat->niveau_etude,
            $candidat->domaine_activite,
            $candidat->competences,
            $candidat->soft_skills,
            $candidat->photo,
            $candidat->date_naissance,
            $candidat->adresse,
            $candidat->linkedin,
            $candidat->formations,
            $candidat->experiences,
            $candidat->langues,
            $candidat->interets,
        ];

        $filled = count(array_filter($fields, fn($f) => !empty($f)));
        $total = count($fields);

        return $total > 0 ? round(($filled / $total) * 100) : 0;
    }
}
