<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Notifications\ProfilCandidatCompleteNotification;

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
        $candidat = $user->candidat ?? abort(404, 'Profil candidat introuvable');

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'telephone'        => 'required|string|max:20',
            'adresse'          => 'nullable|string|max:255',
            'ville'            => 'required|string|max:100',
            'date_naissance'   => 'nullable|date',
            'linkedin'         => 'nullable|url|max:255',
            'niveau_etude'     => ['required', Rule::in(['Master', 'Licence', 'BTS/DUT', 'Baccalauréat'])],
            'domaine_activite' => 'required|string|max:100',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            'competences'      => 'nullable|array',
            'competences.*'    => 'string|max:50',
            'soft_skills'      => 'nullable|array',
            'soft_skills.*'    => 'string|max:50',
            'interets'         => 'nullable|array',
            'interets.*'       => 'string|max:50',

            'experiences'      => 'nullable|array',
            'experiences.*.poste'       => 'required_with:experiences|string|max:100',
            'experiences.*.entreprise'  => 'required_with:experiences|string|max:100',
            'experiences.*.dates'       => 'required_with:experiences|string|max:50',
            'experiences.*.description' => 'nullable|string',

            'formations'       => 'nullable|array',
            'formations.*.titre'        => 'required_with:formations|string|max:100',
            'formations.*.etablissement' => 'required_with:formations|string|max:100',
            'formations.*.dates'        => 'required_with:formations|string|max:50',
            'formations.*.description'  => 'nullable|string',

            'langues'          => 'nullable|array',
            'langues.*'        => 'string|in:Natif,Courant,Intermédiaire,Débutant',

            'email_notification'  => 'boolean',
            'push_notifications'  => 'boolean',
            'newsletter'          => 'boolean',
            'public_profile'      => 'boolean',
            'email_search_allowed' => 'boolean',
            'preferred_language'   => 'in:fr,en',
            'preferred_timezone'   => 'timezone',
        ]);



        if (isset($validated['preferred_language'])) {
            session(['local' => $validated['preferred_language']]);
        }

        DB::transaction(function () use ($validated, $request, $user, $candidat) {
            // Mise à jour utilisateur
            /** @var \App\Models\User|null $user */
            $user->name = $validated['name'];
            $user->save();


            // Mise à jour utilisateur
            /** @var \App\Models\User|null $user */
            $user->name = $validated['name'];
            $user->save();

            // Mise à jour candidat (champs simples)
            $candidat->fill($request->only([
                'telephone',
                'adresse',
                'ville',
                'date_naissance',
                'linkedin',
                'niveau_etude',
                'domaine_activite'
            ]));

            // Photo
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                if ($candidat->photo && Storage::disk('public')->exists($candidat->photo)) {
                    Storage::disk('public')->delete($candidat->photo);
                }

                $path = $request->file('photo')->store('photos/candidats', 'public');
                $candidat->photo = $path;
            }

            // Tableaux castés en JSON automatiquement grâce au model
            $candidat->competences  = array_filter($request->input('competences', []), 'trim');
            $candidat->soft_skills  = array_filter($request->input('soft_skills', []), 'trim');
            $candidat->interets     = array_filter($request->input('interets', []), 'trim');

            // Langues (clé = langue, valeur = niveau)
            $langues = [];
            if ($request->filled('langues')) {
                foreach ($request->input('langues') as $langue => $niveau) {
                    $langue = trim($langue);
                    $niveau = trim($niveau);
                    if ($langue && $niveau) {
                        $langues[$langue] = $niveau;
                    }
                }
            }
            $candidat->langues = $langues;

            // Expériences (filtrage + reverse)
            $experiences = [];
            if ($request->filled('experiences')) {
                foreach ($request->input('experiences') as $item) {
                    if (
                        is_array($item) &&
                        trim($item['poste'] ?? '') &&
                        trim($item['entreprise'] ?? '') &&
                        trim($item['dates'] ?? '')
                    ) {
                        $experiences[] = array_map('trim', $item);
                    }
                }
            }
            $candidat->experiences = array_reverse($experiences);

            // Formations (même logique)
            $formations = [];
            if ($request->filled('formations')) {
                foreach ($request->input('formations') as $item) {
                    if (
                        is_array($item) &&
                        trim($item['titre'] ?? '') &&
                        trim($item['etablissement'] ?? '') &&
                        trim($item['dates'] ?? '')
                    ) {
                        $formations[] = array_map('trim', $item);
                    }
                }
            }
            $candidat->formations = array_reverse($formations);

            $candidat->save();
        });

        $estComplet = !empty($candidat->bio)
            && !empty($candidat->photo)
            && !empty($candidat->cv_path)
            && !empty($candidat->ville);

        if ($estComplet) {
            // Notifier toutes les entreprises qui ont une conversation ouverte avec ce candidat
            $entreprisesEnContact = \App\Models\Conversation::where('candidat_id', $candidat->id)
                ->with('entreprise.user')
                ->get()
                ->pluck('entreprise.user')
                ->filter();

            foreach ($entreprisesEnContact as $entrepriseUser) {
                $entrepriseUser->notify(new ProfilCandidatCompleteNotification($candidat));
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Parametres enregistrés avec success'
            ]);
        }

        return redirect()->route('candidat.profil')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    private function calculateProfileCompletion($candidat)
    {
        if (!$candidat) {
            return 0;
        }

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

        $filled = count(array_filter($fields, fn($f) => !empty($f) && $f !== []));
        $total  = count($fields);

        return $total > 0 ? round(($filled / $total) * 100) : 0;
    }
}
