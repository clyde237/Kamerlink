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
        ]);

        /** @var \App\Models\User $user */
        $user->name = $request->name;
        $user->save();

        $candidat->telephone = $request->telephone;
        $candidat->adresse = $request->adresse;
        $candidat->ville = $request->ville;
        $candidat->date_naissance = $request->date_naissance;
        $candidat->linkedin = $request->linkedin;
        $candidat->niveau_etude = $request->niveau_etude;
        $candidat->domaine_activite = $request->domaine_activite;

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
            $candidat->photo,
            $candidat->date_naissance,
            $candidat->adresse,
            $candidat->linkedin,
            $candidat->langues,
            $candidat->formations,
        ];

        $filled = count(array_filter($fields, fn($f) => !empty($f)));
        $total = count($fields);

        return $total > 0 ? round(($filled / $total) * 100) : 0;
    }
}
