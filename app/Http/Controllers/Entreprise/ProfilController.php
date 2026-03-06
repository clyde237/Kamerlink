<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $user       = Auth::user();
        $entreprise = $user->entreprise;

        $offresActivesCount      = 0;
        $candidaturesRecuesCount = 0;

        if ($entreprise) {
            $offresActivesCount = $entreprise->offres()->count();

            $candidaturesRecuesCount = \App\Models\Candidature::whereHas('offre', function ($q) use ($entreprise) {
                $q->where('entreprise_id', $entreprise->id);
            })->count();
        }

        $profilCompletion = $this->calculateCompletion($entreprise, $user);

        // Préparer les settings en variables simples pour éviter les erreurs Blade
        // avec json_encode + opérateur ?-> + cast (bool)
        $settingNewApplicationAlert = $entreprise ? (bool) $entreprise->new_application_alert : true;
        $settingWeeklyReport        = $entreprise ? (bool) $entreprise->weekly_report        : true;
        $settingPublicProfile       = $entreprise ? (bool) $entreprise->public_company_profile : true;

        // Si la valeur n'a jamais été enregistrée (null), on force true par défaut
        if ($entreprise && is_null($entreprise->new_application_alert)) {
            $settingNewApplicationAlert = true;
        }
        if ($entreprise && is_null($entreprise->weekly_report)) {
            $settingWeeklyReport = true;
        }
        if ($entreprise && is_null($entreprise->public_company_profile)) {
            $settingPublicProfile = true;
        }

        return view('entreprise.profil', compact(
            'user',
            'entreprise',
            'offresActivesCount',
            'candidaturesRecuesCount',
            'profilCompletion',
            'settingNewApplicationAlert',
            'settingWeeklyReport',
            'settingPublicProfile'
        ));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nom_entreprise'    => 'required|string|max:255',
            'secteur_activite'  => 'sometimes|nullable|string|max:100',
            'taille_entreprise' => 'sometimes|nullable|string|max:50',
            'site_web'          => 'nullable|url|max:255',
            'email_contact'     => 'nullable|email|max:255',
            'telephone'         => 'nullable|string|max:30',
            'adresse'           => 'nullable|string|max:255',
            'ville'             => 'nullable|string|max:100',
            'region'            => 'nullable|string|max:100',
            'pays'              => 'nullable|string|max:100',
            'description'       => 'nullable|string|max:3000',
            'avantages'         => 'nullable|array',
            'avantages.*'       => 'string|max:100',
            'linkedin_url'      => 'nullable|url|max:255',
            'facebook_url'      => 'nullable|url|max:255',
            'instagram_url'     => 'nullable|url|max:255',
            'twitter_url'       => 'nullable|url|max:255',
            'logo'              => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        // Mise à jour du nom dans users
        $user->update(['name' => $validated['nom_entreprise']]);

        // Gestion logo
        if ($request->hasFile('logo')) {
            $current = $user->entreprise;
            if ($current && $current->logo) {
                Storage::disk('public')->delete($current->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos/entreprises', 'public');
        }

        // Selects avec hidden inputs
        $validated['secteur_activite']  = $request->input('secteur_activite') ?: null;
        $validated['taille_entreprise'] = $request->input('taille_entreprise') ?: null;
        $validated['region']            = $request->input('region') ?: null;
        $validated['ville']             = $request->input('ville') ?: null;

        // Nettoyer avantages vides
        if (isset($validated['avantages'])) {
            $validated['avantages'] = array_values(
                array_filter($validated['avantages'], fn($a) => trim($a) !== '')
            );
        }

        $user->entreprise()->updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['user_id' => $user->id])
        );

        return redirect()
            ->route('entreprise.profil')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        // Accepte les valeurs booléennes sous toutes leurs formes (0/1, true/false, "0"/"1")
        $validated = $request->validate([
            'new_application_alert'  => 'sometimes|nullable',
            'weekly_report'          => 'sometimes|nullable',
            'public_company_profile' => 'sometimes|nullable',
        ]);

        // Convertir manuellement en booléen
        $data = [];
        foreach (['new_application_alert', 'weekly_report', 'public_company_profile'] as $key) {
            if ($request->has($key)) {
                $data[$key] = filter_var($request->input($key), FILTER_VALIDATE_BOOLEAN);
            }
        }

        if (empty($data)) {
            return response()->json(['error' => 'Aucun paramètre reçu'], 422);
        }

        $user->entreprise()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return response()->json(['success' => true, 'updated' => $data]);
    }

    private function calculateCompletion($entreprise, $user): int
    {
        if (!$entreprise) return 5;

        $fields = [
            $user->name,
            $entreprise->secteur_activite,
            $entreprise->taille_entreprise,
            $entreprise->email_contact,
            $entreprise->telephone,
            $entreprise->adresse,
            $entreprise->ville,
            $entreprise->region,
            $entreprise->description,
            $entreprise->logo,
            $entreprise->site_web,
            !empty($entreprise->avantages),
        ];

        $filled = count(array_filter($fields, fn($v) => !empty($v)));
        return (int) round(($filled / count($fields)) * 100);
    }
}