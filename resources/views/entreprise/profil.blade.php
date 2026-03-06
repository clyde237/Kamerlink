@extends('entreprise.layouts.app')
@section('title', 'Mon Profil Entreprise')
@section('content')

<style>
    .edit-mode {
        border: 2px solid #3b82f6 !important;
        background-color: #f0f9ff !important;
        transition: all 0.2s ease;
    }
    .custom-switch {
        width: 3rem;
        height: 1.5rem;
        background-color: #d1d5db;
        border-radius: 9999px;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .custom-switch.active { background-color: #3b82f6; }
    .custom-switch::after {
        content: "";
        position: absolute;
        top: 2px; left: 2px;
        width: 1.25rem; height: 1.25rem;
        background-color: white;
        border-radius: 50%;
        transition: all 0.2s ease;
    }
    .custom-switch.active::after { transform: translateX(1.5rem); }
    .select-readonly { opacity: 0.6; pointer-events: none; background-color: #f9fafb; }
    input[readonly] { background-color: #f9fafb; cursor: default; }
    .field-locked {
        background-color: #f1f5f9 !important;
        cursor: not-allowed !important;
        color: #64748b;
        border-color: #e2e8f0 !important;
    }
</style>

<div class="flex flex-col h-full bg-gray-50">
    <div class="flex-1 overflow-y-auto p-6">
        <div class="max-w-7xl mx-auto">

            {{-- Flash --}}
            @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-6 shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
            @endif
            @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 shadow-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Header --}}
            <header class="mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Mon Profil Entreprise</h1>
                    <p class="text-gray-600 mt-1">Gérez votre présence et attirez les meilleurs talents du Cameroun.</p>
                </div>
                <button id="editProfileBtn" type="button"
                    class="flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-all shadow-md">
                    <span class="material-symbols-outlined">edit_square</span>
                    <span>Modifier le profil</span>
                </button>
            </header>

            <form id="profilForm" action="{{ route('entreprise.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                    {{-- ══════════ COLONNE GAUCHE ══════════ --}}
                    <div class="lg:col-span-4 space-y-6">

                        {{-- Carte identité --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-full h-20 bg-gradient-to-r from-blue-500 to-blue-700"></div>

                            <div class="relative inline-block mt-8" id="logoWrapper" style="cursor:default;">
                                <div class="w-32 h-32 bg-white rounded-full overflow-hidden mx-auto mb-4 shadow-lg border-4 border-white">
                                    <img id="logoPreview"
                                        src="{{ $entreprise && $entreprise->logo ? Storage::url($entreprise->logo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=3B82F6&color=fff&size=150' }}"
                                        alt="Logo" class="w-full h-full object-cover">
                                </div>
                                <div id="logoOverlay"
                                    class="absolute inset-0 w-32 h-32 mx-auto bg-black bg-opacity-40 rounded-full flex items-center justify-center opacity-0 transition-opacity pointer-events-none">
                                    <span class="material-symbols-outlined text-white text-3xl">camera_alt</span>
                                </div>
                                <input type="file" name="logo" id="logoInput" accept="image/*" class="hidden">
                            </div>

                            <p class="text-xl font-bold text-gray-900 mb-1">{{ $user->name }}</p>
                            <p class="text-gray-500 text-sm italic mb-3">{{ $entreprise?->secteur_activite ?? 'Secteur non défini' }}</p>
                            <div class="flex items-center justify-center gap-1 text-sm text-gray-500 mb-5">
                                <span class="material-symbols-outlined text-gray-400 text-base">location_on</span>
                                {{ $entreprise?->ville ?? 'Ville non renseignée' }}
                                @if($entreprise && $entreprise->region), {{ $entreprise->region }}@endif
                            </div>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="material-symbols-outlined text-sm mr-1">verified</span>
                                Compte Vérifié
                            </div>
                        </div>

                        {{-- Tableau de bord --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-500">insights</span>
                                Tableau de Bord
                            </h3>
                            <div class="space-y-5">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm text-gray-600">Complétion du profil</span>
                                        <span class="text-sm font-bold text-gray-800">{{ $profilCompletion }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-[#3B82F6] h-2 rounded-full transition-all duration-500"
                                            style="width: {{ $profilCompletion }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Un profil complet attire 3× plus de candidats.</p>
                                </div>
                                <div class="pt-4 border-t border-gray-100 grid grid-cols-2 gap-4 text-center">
                                    <div>
                                        <p class="text-2xl font-bold text-gray-900">{{ $offresActivesCount }}</p>
                                        <p class="text-xs text-gray-500">Offres publiées</p>
                                    </div>
                                    <div>
                                        <p class="text-2xl font-bold text-gray-900">{{ $candidaturesRecuesCount }}</p>
                                        <p class="text-xs text-gray-500">Candidatures</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Premium --}}
                        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl shadow-lg p-6 text-white">
                            <h3 class="font-bold text-lg mb-2">Besoin de plus de visibilité ?</h3>
                            <p class="text-blue-100 text-sm mb-4">Mettez vos offres en avant avec un compte Premium.</p>
                            <button type="button"
                                class="w-full bg-white text-blue-700 font-semibold py-2 rounded-lg hover:bg-blue-50 transition-colors text-sm">
                                Découvrir les offres Premium
                            </button>
                        </div>
                    </div>

                    {{-- ══════════ COLONNE DROITE ══════════ --}}
                    <div class="lg:col-span-8 space-y-6">

                        {{-- ① Informations légales & contact --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined text-gray-400">business_center</span>
                                Informations Légales & Contact
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                {{-- Nom entreprise --}}
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'entreprise</label>
                                    <input type="text" name="nom_entreprise"
                                        value="{{ old('nom_entreprise', $user->name) }}"
                                        readonly
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- NUI — lecture seule permanente --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-1">
                                        NUI
                                        <span class="text-xs text-gray-400 font-normal">(Numéro d'Identification Unique)</span>
                                        <span title="Renseigné à l'inscription, non modifiable"
                                            class="material-symbols-outlined text-gray-400 text-sm cursor-help">lock</span>
                                    </label>
                                    <input type="text"
                                        value="{{ $entreprise ? $entreprise->identifiant_unique : '—' }}"
                                        readonly disabled
                                        class="w-full px-4 py-2 border rounded-lg text-sm font-mono field-locked">
                                </div>

                                {{-- Secteur d'activité --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Secteur d'activité</label>
                                    @php
                                        $secteurs = [
                                            'Informatique & Télécoms',
                                            'Banque & Microfinance',
                                            'BTP & Immobilier',
                                            'Commerce & Distribution',
                                            'Agriculture & Agro-industrie',
                                            'Santé & Pharmacie',
                                            'Éducation & Formation',
                                            'Transport & Logistique',
                                            'Hôtellerie & Restauration',
                                            'Industrie & Manufacture',
                                            'Médias & Communication',
                                            'ONG & Associations',
                                            'Pétrole & Mines',
                                            'Autre',
                                        ];
                                        $currentSecteur = old('secteur_activite', $entreprise ? $entreprise->secteur_activite : '');
                                        $isAutreSecteur = $currentSecteur && !in_array($currentSecteur, $secteurs);
                                    @endphp
                                    <input type="hidden" id="hidden_secteur" name="secteur_activite"
                                        value="{{ $currentSecteur }}">
                                    <select id="select_secteur"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm select-readonly"
                                        disabled>
                                        <option value="">Sélectionner</option>
                                        @foreach ($secteurs as $s)
                                            <option value="{{ $s }}"
                                                {{ ($currentSecteur === $s || ($s === 'Autre' && $isAutreSecteur)) ? 'selected' : '' }}>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" id="secteur_autre"
                                        placeholder="Précisez votre secteur d'activité..."
                                        value="{{ $isAutreSecteur ? $currentSecteur : '' }}"
                                        readonly
                                        class="{{ $isAutreSecteur ? '' : 'hidden' }} mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Site web --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Site Web</label>
                                    <input type="url" name="site_web"
                                        value="{{ old('site_web', $entreprise ? $entreprise->site_web : '') }}"
                                        readonly placeholder="https://www.exemple.cm"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Effectif --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Effectif (nombre d'employés)</label>
                                    @php
                                        $tailles = [
                                            '1-10'   => '1 – 10 employés (Très petite entreprise)',
                                            '11-50'  => '11 – 50 employés (Petite entreprise)',
                                            '51-200' => '51 – 200 employés (Moyenne entreprise)',
                                            '200+'   => 'Plus de 200 employés (Grande entreprise)',
                                        ];
                                        $currentTaille = old('taille_entreprise', $entreprise ? $entreprise->taille_entreprise : '');
                                    @endphp
                                    <input type="hidden" id="hidden_taille" name="taille_entreprise"
                                        value="{{ $currentTaille }}">
                                    <select id="select_taille"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm select-readonly"
                                        disabled>
                                        <option value="">Sélectionner</option>
                                        @foreach ($tailles as $val => $label)
                                            <option value="{{ $val }}" {{ $currentTaille === $val ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Email contact --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email de contact (RH)</label>
                                    <input type="email" name="email_contact"
                                        value="{{ old('email_contact', $entreprise ? ($entreprise->email_contact ?? $entreprise->email_professionnel ?? $user->email) : $user->email) }}"
                                        readonly
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Téléphone --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                    <input type="tel" name="telephone"
                                        value="{{ old('telephone', $entreprise ? ($entreprise->telephone ?? $entreprise->telephone_responsable ?? '') : '') }}"
                                        readonly placeholder="Ex : +237 6XX XXX XXX"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Adresse --}}
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Adresse / Quartier</label>
                                    <input type="text" name="adresse"
                                        value="{{ old('adresse', $entreprise ? $entreprise->adresse : '') }}"
                                        readonly placeholder="Ex : Rue de la Joie, Bastos"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Ville --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                                    @php
                                        $villes = [
                                            'Yaoundé','Douala','Bafoussam','Garoua','Maroua',
                                            'Bamenda','Ngaoundéré','Bertoua','Ebolowa','Limbé',
                                            'Kribi','Buea','Kumba','Nkongsamba','Autre',
                                        ];
                                        $currentVille = old('ville', $entreprise ? $entreprise->ville : '');
                                        $isAutreVille = $currentVille && !in_array($currentVille, $villes);
                                    @endphp
                                    <input type="hidden" id="hidden_ville" name="ville"
                                        value="{{ $currentVille }}">
                                    <select id="select_ville"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm select-readonly"
                                        disabled>
                                        <option value="">Sélectionner</option>
                                        @foreach ($villes as $v)
                                            <option value="{{ $v }}"
                                                {{ ($currentVille === $v || ($v === 'Autre' && $isAutreVille)) ? 'selected' : '' }}>
                                                {{ $v }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" id="ville_autre"
                                        placeholder="Précisez votre ville..."
                                        value="{{ $isAutreVille ? $currentVille : '' }}"
                                        readonly
                                        class="{{ $isAutreVille ? '' : 'hidden' }} mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>

                                {{-- Région --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Région</label>
                                    @php
                                        $regions = [
                                            'Adamaoua','Centre','Est','Extrême-Nord','Littoral',
                                            'Nord','Nord-Ouest','Ouest','Sud','Sud-Ouest',
                                        ];
                                        $currentRegion = old('region', $entreprise ? $entreprise->region : '');
                                    @endphp
                                    <input type="hidden" id="hidden_region" name="region"
                                        value="{{ $currentRegion }}">
                                    <select id="select_region"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm select-readonly"
                                        disabled>
                                        <option value="">Sélectionner</option>
                                        @foreach ($regions as $r)
                                            <option value="{{ $r }}" {{ $currentRegion === $r ? 'selected' : '' }}>
                                                {{ $r }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        {{-- ② À propos --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">À propos de l'entreprise</h3>

                            <div id="descriptionDisplay"
                                class="text-gray-600 bg-gray-50 p-4 rounded-lg border border-gray-100 min-h-[100px] text-sm leading-relaxed">
                                @if($entreprise && $entreprise->description)
                                    {{ $entreprise->description }}
                                @else
                                    <span class="text-gray-400 italic">
                                        Aucune description renseignée. Présentez votre mission, vos activités et ce qui vous distingue.
                                    </span>
                                @endif
                            </div>

                            <textarea id="descriptionInput" name="description" rows="6"
                                class="hidden w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                placeholder="Décrivez votre entreprise, vos activités, votre histoire...">{{ old('description', $entreprise ? $entreprise->description : '') }}</textarea>

                            <p class="text-xs text-gray-400 mt-2 text-right">
                                Conseil : Mentionnez votre domaine d'expertise et vos projets au Cameroun.
                            </p>
                        </div>

                        {{-- ③ Avantages proposés --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900">Avantages proposés</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">Ce que vous offrez à vos employés</p>
                                </div>
                                <button type="button" id="editAvantagesBtn"
                                    class="hidden p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined">add_circle</span>
                                </button>
                            </div>

                            <div id="suggestionsArea" class="hidden mb-4">
                                <p class="text-xs text-gray-500 mb-2 font-medium">Suggestions rapides :</p>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $suggestions = [
                                            'Assurance CNPS', 'Transport domicile-bureau', 'Logement de fonction',
                                            '13ème mois', 'Prime de rendement', 'Prime annuelle',
                                            'Formation continue', 'Téléphone de service', 'Véhicule de fonction',
                                            'Tickets repas', 'Mutuelle santé', 'Congé maternité/paternité étendu',
                                        ];
                                    @endphp
                                    @foreach ($suggestions as $sug)
                                        <button type="button"
                                            onclick="addSuggestion('{{ $sug }}')"
                                            class="px-3 py-1 text-xs rounded-full border border-blue-200 text-blue-700 bg-blue-50 hover:bg-blue-100 transition-colors">
                                            + {{ $sug }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div id="avantagesContainer" class="flex flex-wrap gap-3 mb-4">
                                @php
                                    $currentAvantages = old('avantages', $entreprise ? ($entreprise->avantages ?? []) : []);
                                @endphp
                                @forelse ($currentAvantages as $avantage)
                                    @if(trim($avantage) !== '')
                                    <span class="avantage-tag inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-blue-50 text-blue-800 border border-blue-200">
                                        <span class="material-symbols-outlined text-sm mr-1">check_circle</span>
                                        {{ e($avantage) }}
                                        <span class="tag-delete hidden ml-2 cursor-pointer text-red-400 hover:text-red-600 font-bold">×</span>
                                        <input type="hidden" name="avantages[]" value="{{ e($avantage) }}">
                                    </span>
                                    @endif
                                @empty
                                    <p id="avantagesEmpty" class="text-gray-400 text-sm italic">
                                        Aucun avantage listé. Exemples : Assurance CNPS, Transport, 13ème mois...
                                    </p>
                                @endforelse
                            </div>

                            <div id="avantageInputArea" class="hidden flex items-center gap-2 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <input type="text" id="newAvantage"
                                    placeholder="Ajouter un avantage personnalisé..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                <button type="button" id="addAvantageBtn"
                                    class="px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm font-medium hover:bg-blue-600 whitespace-nowrap">
                                    Ajouter
                                </button>
                            </div>
                        </div>

                        {{-- ④ Réseaux sociaux --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Réseaux Sociaux</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <span class="text-blue-700 font-bold">in</span> LinkedIn
                                    </label>
                                    <input type="url" name="linkedin_url"
                                        value="{{ old('linkedin_url', $entreprise ? $entreprise->linkedin_url : '') }}"
                                        readonly placeholder="https://linkedin.com/company/..."
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <span class="text-blue-500 font-bold">f</span> Facebook
                                    </label>
                                    <input type="url" name="facebook_url"
                                        value="{{ old('facebook_url', $entreprise ? $entreprise->facebook_url : '') }}"
                                        readonly placeholder="https://facebook.com/..."
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fab fa-instagram"></i> Instagram
                                        {{-- <span class="text-pink-500">📷</span> Instagram --}}
                                    </label>
                                    <input type="url" name="instagram_url"
                                        value="{{ old('instagram_url', $entreprise ? $entreprise->instagram_url : '') }}"
                                        readonly placeholder="https://instagram.com/..."
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <span class="text-sky-500 font-bold">𝕏</span> Twitter / X
                                    </label>
                                    <input type="url" name="twitter_url"
                                        value="{{ old('twitter_url', $entreprise ? $entreprise->twitter_url : '') }}"
                                        readonly placeholder="https://twitter.com/..."
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                            </div>
                        </div>
                        <div x-data="accountSettings()" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-semibold text-gray-900">Paramètres du Compte</h3>
                                <span class="material-symbols-outlined text-gray-400">settings</span>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <h4 class="text-xs font-semibold text-gray-500 mb-4 uppercase tracking-widest">Notifications</h4>
                                    <div class="space-y-5">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Nouvelle candidature</p>
                                                <p class="text-xs text-gray-500 mt-0.5">Recevoir une alerte dès qu'un candidat postule</p>
                                            </div>
                                            <div class="custom-switch mt-0.5"
                                                :class="{ 'active': settings.new_application_alert }"
                                                @click="toggle('new_application_alert')"></div>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Rapport hebdomadaire</p>
                                                <p class="text-xs text-gray-500 mt-0.5">Résumé des vues et statistiques de vos offres</p>
                                            </div>
                                            <div class="custom-switch mt-0.5"
                                                :class="{ 'active': settings.weekly_report }"
                                                @click="toggle('weekly_report')"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-6 border-t border-gray-100">
                                    <h4 class="text-xs font-semibold text-gray-500 mb-4 uppercase tracking-widest">Visibilité</h4>
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Profil visible publiquement</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Afficher votre entreprise dans l'annuaire KamerLink</p>
                                        </div>
                                        <div class="custom-switch mt-0.5"
                                            :class="{ 'active': settings.public_company_profile }"
                                            @click="toggle('public_company_profile')"></div>
                                    </div>
                                </div>

                                <div class="min-h-[1.5rem] flex justify-end items-center gap-2 text-sm">
                                    <template x-if="saving">
                                        <div class="flex items-center text-gray-500">
                                            <span class="material-symbols-outlined animate-spin mr-1 text-base">sync</span>
                                            Enregistrement...
                                        </div>
                                    </template>
                                    <template x-if="!saving && success">
                                        <div class="flex items-center text-green-600">
                                            <span class="material-symbols-outlined mr-1 text-base">check_circle</span>
                                            Paramètres mis à jour
                                        </div>
                                    </template>
                                    <template x-if="!saving && error">
                                        <div class="flex items-center text-red-600">
                                            <span class="material-symbols-outlined mr-1 text-base">error</span>
                                            <span x-text="errorMessage"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Barre enregistrement --}}
                        <div id="saveBar"
                            class="hidden bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center justify-between">
                            <p class="text-sm text-gray-600 flex items-center gap-1">
                                <span class="material-symbols-outlined text-yellow-500">warning</span>
                                Modifications non enregistrées
                            </p>
                            <div class="flex gap-3">
                                <button type="button" id="cancelBtn"
                                    class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 text-sm font-medium">
                                    Annuler
                                </button>
                                <button type="submit"
                                    class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium flex items-center gap-2">
                                    <span class="material-symbols-outlined text-sm">save</span>
                                    Enregistrer
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════ SCRIPTS ══════════════ --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    const form        = document.getElementById("profilForm");
    const editBtn     = document.getElementById("editProfileBtn");
    const cancelBtn   = document.getElementById("cancelBtn");
    const saveBar     = document.getElementById("saveBar");
    const logoWrapper = document.getElementById("logoWrapper");
    const logoOverlay = document.getElementById("logoOverlay");
    const logoInput   = document.getElementById("logoInput");
    const logoPreview = document.getElementById("logoPreview");

    let isEditing = false;

    function escapeHtml(text) {
        const d = document.createElement('div');
        d.appendChild(document.createTextNode(text));
        return d.innerHTML;
    }

    function syncSelect(selectId, hiddenId) {
        const sel = document.getElementById(selectId);
        const hid = document.getElementById(hiddenId);
        if (!sel || !hid) return;
        sel.value = hid.value || "";
        sel.addEventListener("change", () => { hid.value = sel.value; });
    }

    function setupAutreField(selectId, autreInputId, hiddenId) {
        const select     = document.getElementById(selectId);
        const autreInput = document.getElementById(autreInputId);
        const hidden     = document.getElementById(hiddenId);
        if (!select || !autreInput || !hidden) return;

        select.addEventListener("change", function () {
            if (this.value === "Autre") {
                autreInput.classList.remove("hidden");
                autreInput.classList.add("edit-mode");
                autreInput.value = "";
                hidden.value     = "";
                autreInput.focus();
            } else {
                autreInput.classList.add("hidden");
                autreInput.classList.remove("edit-mode");
                autreInput.value = "";
                hidden.value     = this.value;
            }
        });

        autreInput.addEventListener("input", function () {
            hidden.value = this.value;
        });
    }

    syncSelect("select_secteur", "hidden_secteur");
    syncSelect("select_taille",  "hidden_taille");
    syncSelect("select_ville",   "hidden_ville");
    syncSelect("select_region",  "hidden_region");
    setupAutreField("select_secteur", "secteur_autre", "hidden_secteur");
    setupAutreField("select_ville",   "ville_autre",   "hidden_ville");

    function lockForm() {
        isEditing = false;

        form.querySelectorAll("input[type=text], input[type=email], input[type=tel], input[type=url]")
            .forEach(i => { i.setAttribute("readonly", ""); i.classList.remove("edit-mode"); });

        form.querySelectorAll("select").forEach(s => {
            s.disabled = true;
            s.classList.add("select-readonly");
            s.classList.remove("edit-mode");
        });

        ["secteur_autre", "ville_autre"].forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            el.setAttribute("readonly", "");
            el.classList.remove("edit-mode");
            if (!el.value.trim()) el.classList.add("hidden");
        });

        document.getElementById("descriptionInput").classList.add("hidden");
        document.getElementById("descriptionDisplay").classList.remove("hidden");
        document.getElementById("avantageInputArea").classList.add("hidden");
        document.getElementById("editAvantagesBtn").classList.add("hidden");
        document.getElementById("suggestionsArea").classList.add("hidden");
        document.querySelectorAll(".tag-delete").forEach(el => el.classList.add("hidden"));

        logoWrapper.style.cursor        = "default";
        logoOverlay.style.pointerEvents = "none";
        logoOverlay.style.opacity       = "0";

        editBtn.innerHTML = '<span class="material-symbols-outlined">edit_square</span><span>Modifier le profil</span>';
        editBtn.className = "flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-all shadow-md";
        saveBar.classList.add("hidden");
    }

    function unlockForm() {
        isEditing = true;

        form.querySelectorAll("input[type=text], input[type=email], input[type=tel], input[type=url]")
            .forEach(i => {
                if (i.classList.contains("field-locked")) return;
                i.removeAttribute("readonly");
                i.classList.add("edit-mode");
            });

        form.querySelectorAll("select").forEach(s => {
            s.disabled = false;
            s.classList.remove("select-readonly");
            s.classList.add("edit-mode");
        });

        ["secteur_autre", "ville_autre"].forEach(id => {
            const el       = document.getElementById(id);
            const selectId = id === "secteur_autre" ? "select_secteur" : "select_ville";
            const sel      = document.getElementById(selectId);
            if (!el || !sel) return;
            el.removeAttribute("readonly");
            el.classList.add("edit-mode");
            if (sel.value === "Autre") el.classList.remove("hidden");
        });

        const display  = document.getElementById("descriptionDisplay");
        const textarea = document.getElementById("descriptionInput");
        const isDefault = display.querySelector("span.italic") !== null;
        textarea.value = isDefault ? "" : display.textContent.trim();
        display.classList.add("hidden");
        textarea.classList.remove("hidden");
        textarea.classList.add("edit-mode");

        document.getElementById("editAvantagesBtn").classList.remove("hidden");
        document.getElementById("suggestionsArea").classList.remove("hidden");
        document.querySelectorAll(".tag-delete").forEach(el => el.classList.remove("hidden"));

        logoWrapper.style.cursor        = "pointer";
        logoOverlay.style.pointerEvents = "auto";

        editBtn.innerHTML = '<span class="material-symbols-outlined">close</span><span>Annuler</span>';
        editBtn.className = "flex items-center space-x-2 px-6 py-3 text-white bg-gray-500 rounded-lg hover:bg-gray-600 transition-all shadow-md";
        saveBar.classList.remove("hidden");
    }

    lockForm();
    editBtn.addEventListener("click",   () => isEditing ? lockForm() : unlockForm());
    cancelBtn.addEventListener("click", () => lockForm());

    logoWrapper.addEventListener("click",      () => { if (isEditing) logoInput.click(); });
    logoWrapper.addEventListener("mouseenter", () => { if (isEditing) logoOverlay.style.opacity = "1"; });
    logoWrapper.addEventListener("mouseleave", () => { logoOverlay.style.opacity = "0"; });
    logoInput.addEventListener("change", function () {
        const file = this.files?.[0];
        if (file && file.type.startsWith("image/")) {
            const reader = new FileReader();
            reader.onload = e => logoPreview.src = e.target.result;
            reader.readAsDataURL(file);
        }
    });

    const editAvantagesBtn   = document.getElementById("editAvantagesBtn");
    const avantageInputArea  = document.getElementById("avantageInputArea");
    const addAvantageBtn     = document.getElementById("addAvantageBtn");
    const newAvantageInput   = document.getElementById("newAvantage");
    const avantagesContainer = document.getElementById("avantagesContainer");

    editAvantagesBtn.addEventListener("click", () => {
        avantageInputArea.classList.toggle("hidden");
        if (!avantageInputArea.classList.contains("hidden")) newAvantageInput.focus();
    });

    function addAvantageTag(value) {
        value = value.trim();
        if (!value) return;
        const existing = [...avantagesContainer.querySelectorAll("input[name='avantages[]']")]
            .map(i => i.value.toLowerCase());
        if (existing.includes(value.toLowerCase())) {
            newAvantageInput.style.borderColor = "#f87171";
            setTimeout(() => newAvantageInput.style.borderColor = "", 1500);
            return;
        }
        const emptyMsg = document.getElementById("avantagesEmpty");
        if (emptyMsg) emptyMsg.remove();
        const span = document.createElement("span");
        span.className = "avantage-tag inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-blue-50 text-blue-800 border border-blue-200";
        span.innerHTML = `
            <span class="material-symbols-outlined text-sm mr-1">check_circle</span>
            ${escapeHtml(value)}
            <span class="tag-delete ml-2 cursor-pointer text-red-400 hover:text-red-600 font-bold">×</span>
            <input type="hidden" name="avantages[]" value="${escapeHtml(value)}">
        `;
        span.querySelector(".tag-delete").addEventListener("click", () => span.remove());
        avantagesContainer.appendChild(span);
        newAvantageInput.value = "";
        newAvantageInput.focus();
    }

    addAvantageBtn.addEventListener("click", () => addAvantageTag(newAvantageInput.value));
    newAvantageInput.addEventListener("keypress", e => {
        if (e.key === "Enter") { e.preventDefault(); addAvantageTag(newAvantageInput.value); }
    });
    avantagesContainer.addEventListener("click", e => {
        if (e.target.classList.contains("tag-delete")) e.target.closest(".avantage-tag")?.remove();
    });
});

function addSuggestion(value) {
    const input = document.getElementById("newAvantage");
    if (input) { input.value = value; document.getElementById("addAvantageBtn").click(); }
}
</script>
<script>
function accountSettings() {
    return {
        saving: false,
        success: false,
        error: false,
        errorMessage: '',
        settings: {
            new_application_alert:  {{ $settingNewApplicationAlert ? 'true' : 'false' }},
            weekly_report:          {{ $settingWeeklyReport ? 'true' : 'false' }},
            public_company_profile: {{ $settingPublicProfile ? 'true' : 'false' }},
        },
        toggle(key) {
            this.settings[key] = !this.settings[key];
            this.save(key, this.settings[key]);
        },
        async save(key, value) {
            this.saving  = true;
            this.success = false;
            this.error   = false;

            const formData = new FormData();
            formData.append(key, value ? '1' : '0');
            formData.append('_method', 'PATCH');
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const response = await fetch('{{ route("entreprise.profil.settings.update") }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                // Debug : affiche la réponse brute si ce n'est pas du JSON
                const text = await response.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error('Réponse non-JSON reçue :', text);
                    throw new Error('Réponse invalide du serveur');
                }

                if (!response.ok) throw new Error(json.message || 'Erreur serveur ' + response.status);

                this.success = true;
                setTimeout(() => this.success = false, 2500);

            } catch (err) {
                console.error('Erreur settings:', err.message);
                this.error         = true;
                this.errorMessage  = err.message || "Échec de la mise à jour";
                this.settings[key] = !this.settings[key]; // rollback visuel
                setTimeout(() => this.error = false, 4000);
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>

@endsection