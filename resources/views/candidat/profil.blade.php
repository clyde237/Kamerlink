@extends('candidat.layouts.app')
@section('title', 'Mon Profil')
@section('content')
    <style>
        .edit-mode {
            border: 2px solid #3b82f6;
            background-color: #f0f9ff;
        }

        .skill-tag {
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
        }

        .skill-tag:hover {
            transform: translateY(-1px);
        }

        .tag-delete {
            margin-left: 8px;
            cursor: pointer;
            font-weight: bold;
            color: red;
        }

        .custom-switch {
            width: 3rem;
            height: 1.5rem;
            background-color: #d1d5db;
            border-radius: 9999px;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .custom-switch.active {
            background-color: #3b82f6;
        }

        .custom-switch::after {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 1.25rem;
            height: 1.25rem;
            background-color: white;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .custom-switch.active::after {
            transform: translateX(1.5rem);
        }

        .select-readonly {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
    <div class="flex flex-col h-full">
        <div class="flex-1 overflow-y-auto p-6">
            <div class="max-w-6xl mx-auto">
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <header class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Mon Profil</h1>
                        <p class="text-gray-600 mt-1">Gérez vos informations personnelles et professionnelles</p>
                    </div>
                    <button id="editProfileBtn"
                        class="flex items-center space-x-2 px-5 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-colors">
                        <span class="material-symbols-outlined">edit</span>
                        <span>Modifier le profil</span>
                    </button>
                </header>
                <form id="profilForm" action="{{ route('candidat.profil.update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="space-y-6">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                                <div class="relative inline-block group">
                                    <div
                                        class="w-32 h-32 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full overflow-hidden mx-auto mb-4">
                                        <img id="photoPreview"
                                            src="{{ $candidat && $candidat->photo ? asset('storage/' . $candidat->photo) : 'https://via.placeholder.com/128?text=Photo' }}"
                                            alt="Photo de profil" class="w-full h-full object-cover cursor-pointer">
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                        <span class="material-symbols-outlined text-white text-4xl">camera_alt</span>
                                        <input type="file" name="photo" id="photoInput" accept="image/*"
                                            class="hidden">
                                    </div>
                                </div>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" readonly
                                    class="text-xl font-semibold text-gray-900 mb-4 w-full text-center bg-transparent border-0 focus:outline-none">
                                <p class="text-gray-600 mb-2">
                                    {{ old('domaine_activite', $candidat?->domaine_activite ?? 'Non renseigné') }}
                                </p>
                                <div class="flex items-center justify-center space-x-1 text-sm text-gray-500 mb-4">
                                    <span class="material-symbols-outlined">location_on</span>
                                    <span>{{ old('ville', $candidat?->ville ?? 'Non renseigné') }}</span>
                                </div>
                                <div class="flex items-center justify-center space-x-2">
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <span class="text-sm text-gray-600">Disponible pour de nouveaux projets</span>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistiques Rapides</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Profil complété</span>
                                        <span class="text-sm font-semibold text-gray-800">{{ $profilCompletion }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-[#3B82F6] h-2 rounded-full" style="width: {{ $profilCompletion }}%">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between pt-2">
                                        <span class="text-sm text-gray-600">Candidatures envoyées</span>
                                        <span class="text-sm font-semibold text-gray-800">{{ $candidaturesCount }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Entretiens obtenus</span>
                                        <span class="text-sm font-semibold text-gray-800">0</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Offres reçues</span>
                                        <span class="text-sm font-semibold text-gray-800">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-xl font-semibold text-gray-900 mb-6">Informations Personnelles</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                                readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Email
                                                professionnel</label>
                                            <input type="email" value="{{ $user->email }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de
                                                naissance</label>
                                            <input type="date" name="date_naissance"
                                                value="{{ old('date_naissance', $candidat?->date_naissance) }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Niveau
                                                d'étude</label>
                                            <select name="niveau_etude"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm select-readonly">
                                                <option value="">Sélectionner</option>
                                                <option value="Master"
                                                    {{ old('niveau_etude', $candidat?->niveau_etude) == 'Master' ? 'selected' : '' }}>
                                                    Master</option>
                                                <option value="Licence"
                                                    {{ old('niveau_etude', $candidat?->niveau_etude) == 'Licence' ? 'selected' : '' }}>
                                                    Licence</option>
                                                <option value="BTS/DUT"
                                                    {{ old('niveau_etude', $candidat?->niveau_etude) == 'BTS/DUT' ? 'selected' : '' }}>
                                                    BTS/DUT</option>
                                                <option value="Baccalauréat"
                                                    {{ old('niveau_etude', $candidat?->niveau_etude) == 'Baccalauréat' ? 'selected' : '' }}>
                                                    Baccalauréat</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Domaine
                                                d'activité</label>
                                            <select name="domaine_activite"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm select-readonly">
                                                <option value="">Sélectionner</option>
                                                <option value="Développement Informatique"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Développement Informatique' ? 'selected' : '' }}>
                                                    Développement Informatique</option>
                                                <option value="Design & Création"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Design & Création' ? 'selected' : '' }}>
                                                    Design & Création</option>
                                                <option value="Marketing Digital"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Marketing Digital' ? 'selected' : '' }}>
                                                    Marketing Digital</option>
                                                <option value="Gestion de Projet"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Gestion de Projet' ? 'selected' : '' }}>
                                                    Gestion de Projet</option>
                                                <option value="Finance & Comptabilité"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Finance & Comptabilité' ? 'selected' : '' }}>
                                                    Finance & Comptabilité</option>
                                                <option value="Ressources Humaines"
                                                    {{ old('domaine_activite', $candidat?->domaine_activite) == 'Ressources Humaines' ? 'selected' : '' }}>
                                                    Ressources Humaines</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                            <input type="tel" name="telephone"
                                                value="{{ old('telephone', $candidat?->telephone) }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                            <input type="text" name="adresse"
                                                value="{{ old('adresse', $candidat?->adresse) }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                                            <input type="url" name="linkedin"
                                                value="{{ old('linkedin', $candidat?->linkedin) }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                                            <input type="text" name="ville"
                                                value="{{ old('ville', $candidat?->ville) }}" readonly
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Compétences -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Compétences</h3>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="editSkillsBtn"
                                            class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button type="button" id="saveSkillsBtn"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors hidden">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-8">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-3">Compétences Techniques</h4>
                                        <div id="technicalSkillsContainer" class="flex flex-wrap gap-2 mb-4">
                                            @php $currentTechnical = old('competences', $candidat?->competences ?? []); @endphp
                                            @foreach ($currentTechnical as $skill)
                                                @if (is_string($skill) && trim($skill) !== '')
                                                    <span
                                                        class="skill-tag px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                                        {{ e($skill) }}
                                                        <span class="tag-delete hidden">×</span>
                                                        <input type="hidden" name="competences[]"
                                                            value="{{ e($skill) }}">
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div id="technicalInput" class="hidden flex items-center">
                                            <input type="text" id="newTechnicalSkill" placeholder="Ex: Laravel"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1">
                                            <button type="button" id="addTechnicalBtn"
                                                class="ml-2 px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter</button>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-3">Compétences Transversales</h4>
                                        <div id="softSkillsContainer" class="flex flex-wrap gap-2 mb-4">
                                            @php $currentSoft = old('soft_skills', $candidat?->soft_skills ?? []); @endphp
                                            @foreach ($currentSoft as $skill)
                                                @if (is_string($skill) && trim($skill) !== '')
                                                    <span
                                                        class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                                                        {{ e($skill) }}
                                                        <span class="tag-delete hidden">×</span>
                                                        <input type="hidden" name="soft_skills[]"
                                                            value="{{ e($skill) }}">
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div id="softInput" class="hidden flex items-center">
                                            <input type="text" id="newSoftSkill" placeholder="Ex: Leadership"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1">
                                            <button type="button" id="addSoftBtn"
                                                class="ml-2 px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Expériences Professionnelles -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Expériences Professionnelles</h3>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="editExperienceBtn"
                                            class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button type="button" id="saveExperienceBtn"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors hidden">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-6">
                                    <div id="experiencesContainer">
                                        @php
                                            $currentExperiences = old('experiences', $candidat?->experiences ?? []);
                                            $currentExperiences = array_reverse($currentExperiences);
                                        @endphp
                                        @if (!empty($currentExperiences))
                                            @foreach ($currentExperiences as $i => $exp)
                                                @if (is_array($exp) &&
                                                        !empty(trim($exp['poste'] ?? '')) &&
                                                        !empty(trim($exp['entreprise'] ?? '')) &&
                                                        !empty(trim($exp['dates'] ?? '')))
                                                    <div
                                                        class="experience-item flex items-start space-x-4 border-b border-gray-200 pb-6 last:border-0">
                                                        <div
                                                            class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                            <span
                                                                class="material-symbols-outlined text-xl text-green-600">work</span>
                                                        </div>
                                                        <div class="flex-1">
                                                            <div class="flex items-start justify-between mb-2">
                                                                <div>
                                                                    <h4 class="text-lg font-semibold text-gray-900">
                                                                        {{ e($exp['poste']) }}</h4>
                                                                    <p class="text-gray-700 font-medium">
                                                                        {{ e($exp['entreprise']) }}</p>
                                                                </div>
                                                                <span
                                                                    class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ e($exp['dates']) }}</span>
                                                            </div>
                                                            @if (!empty($exp['description'] ?? ''))
                                                                <p class="text-gray-600 text-sm">
                                                                    {{ e($exp['description']) }}</p>
                                                            @endif
                                                        </div>
                                                        <span
                                                            class="tag-delete hidden text-red-600 cursor-pointer">×</span>
                                                        <input type="hidden"
                                                            name="experiences[{{ $i }}][poste]"
                                                            value="{{ e($exp['poste']) }}">
                                                        <input type="hidden"
                                                            name="experiences[{{ $i }}][entreprise]"
                                                            value="{{ e($exp['entreprise']) }}">
                                                        <input type="hidden"
                                                            name="experiences[{{ $i }}][dates]"
                                                            value="{{ e($exp['dates']) }}">
                                                        <input type="hidden"
                                                            name="experiences[{{ $i }}][description]"
                                                            value="{{ e($exp['description'] ?? '') }}">
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <p class="text-gray-500">Aucune expérience professionnelle renseignée</p>
                                        @endif
                                    </div>
                                    <div id="experienceInput" class="hidden mt-6 p-4 bg-gray-50 rounded-lg">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <input type="text" id="newExpPoste" placeholder="Poste occupé"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <input type="text" id="newExpEntreprise" placeholder="Entreprise"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <input type="text" id="newExpDates" placeholder="Dates (ex: 2020-2023)"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <textarea id="newExpDescription" placeholder="Description / Réalisations (optionnel)" rows="3"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm md:col-span-2"></textarea>
                                        </div>
                                        <button type="button" id="addExperienceBtn"
                                            class="px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter cette
                                            expérience</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Formation -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Formation</h3>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="editFormationBtn"
                                            class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button type="button" id="saveFormationBtn"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors hidden">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-6">
                                    <div id="formationsContainer">
                                        @php
                                            $formations = old('formations', $candidat?->formations ?? []);
                                            $formations = array_reverse($formations);
                                        @endphp
                                        @if (!empty($formations))
                                            @foreach ($formations as $index => $formation)
                                                <div
                                                    class="formation-item flex items-start space-x-4 border-b border-gray-200 pb-6 last:border-0">
                                                    <div
                                                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <span
                                                            class="material-symbols-outlined text-xl text-blue-600">school</span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <div class="flex items-start justify-between mb-2">
                                                            <div>
                                                                <h4 class="text-lg font-semibold text-gray-900">
                                                                    {{ e($formation['titre'] ?? '') }}</h4>
                                                                <p class="text-gray-700 font-medium">
                                                                    {{ e($formation['etablissement'] ?? '') }}</p>
                                                            </div>
                                                            <span
                                                                class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ e($formation['dates'] ?? '') }}</span>
                                                        </div>
                                                        @if (!empty($formation['description'] ?? ''))
                                                            <p class="text-gray-600 text-sm">
                                                                {{ e($formation['description']) }}</p>
                                                        @endif
                                                    </div>
                                                    <span class="tag-delete hidden text-red-600 cursor-pointer">×</span>
                                                    <input type="hidden" name="formations[{{ $index }}][titre]"
                                                        value="{{ e($formation['titre'] ?? '') }}">
                                                    <input type="hidden"
                                                        name="formations[{{ $index }}][etablissement]"
                                                        value="{{ e($formation['etablissement'] ?? '') }}">
                                                    <input type="hidden" name="formations[{{ $index }}][dates]"
                                                        value="{{ e($formation['dates'] ?? '') }}">
                                                    <input type="hidden"
                                                        name="formations[{{ $index }}][description]"
                                                        value="{{ e($formation['description'] ?? '') }}">
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-gray-500">Aucune formation renseignée</p>
                                        @endif
                                    </div>
                                    <div id="formationInput" class="hidden mt-6 p-4 bg-gray-50 rounded-lg">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <input type="text" id="newFormationTitre" placeholder="Titre du diplôme"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <input type="text" id="newFormationEtablissement"
                                                placeholder="Établissement"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <input type="text" id="newFormationDates"
                                                placeholder="Dates (ex: 2018-2021)"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            <textarea id="newFormationDescription" placeholder="Description (optionnel)" rows="3"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm md:col-span-2"></textarea>
                                        </div>
                                        <button type="button" id="addFormationBtn"
                                            class="px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter cette
                                            formation</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Langues -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Langues</h3>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="editLanguesBtn"
                                            class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button type="button" id="saveLanguesBtn"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors hidden">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-6">
                                    <div id="languesContainer" class="space-y-3">
                                        @php $currentLangues = old('langues', $candidat?->langues ?? []); @endphp
                                        @if (!empty($currentLangues))
                                            @foreach ($currentLangues as $langue => $niveau)
                                                @if (trim($langue) !== '')
                                                    <div
                                                        class="langue-item flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                                        <span class="text-sm text-gray-700">{{ e($langue) }}</span>
                                                        <span
                                                            class="text-sm font-medium text-gray-900">{{ e($niveau) }}</span>
                                                        <span class="tag-delete hidden">×</span>
                                                        <input type="hidden" name="langues[{{ e($langue) }}]"
                                                            value="{{ e($niveau) }}">
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <p class="text-gray-500">Aucune langue renseignée</p>
                                        @endif
                                    </div>
                                    <div id="langueInput" class="hidden flex flex-col gap-2 mt-4">
                                        <div class="flex items-center gap-2">
                                            <input type="text" id="newLangueName" placeholder="Langue (ex: Anglais)"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1">
                                            <select id="newLangueLevel"
                                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                <option value="Natif">Natif</option>
                                                <option value="Courant">Courant</option>
                                                <option value="Intermédiaire">Intermédiaire</option>
                                                <option value="Débutant">Débutant</option>
                                            </select>
                                            <button type="button" id="addLangueBtn"
                                                class="px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Centres d'intérêt -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Centres d'intérêt</h3>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="editInteretsBtn"
                                            class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button type="button" id="saveInteretsBtn"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors hidden">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-6">
                                    <div id="interetsContainer" class="flex flex-wrap gap-2">
                                        @php $currentInterets = old('interets', $candidat?->interets ?? []); @endphp
                                        @foreach ($currentInterets as $interet)
                                            @if (is_string($interet) && trim($interet) !== '')
                                                <span
                                                    class="skill-tag px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium">
                                                    {{ e($interet) }}
                                                    <span class="tag-delete hidden">×</span>
                                                    <input type="hidden" name="interets[]" value="{{ e($interet) }}">
                                                </span>
                                            @endif
                                        @endforeach
                                        @if (empty($currentInterets) || count(array_filter($currentInterets)) === 0)
                                            <p class="text-gray-500 w-full">Aucun centre d'intérêt renseigné</p>
                                        @endif
                                    </div>
                                    <div id="interetInput" class="hidden flex items-center mt-4">
                                        <input type="text" id="newInteret" placeholder="Ex: Voyage, Sport, Lecture"
                                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1">
                                        <button type="button" id="addInteretBtn"
                                            class="ml-2 px-4 py-2 bg-[#3B82F6] text-white rounded-lg text-sm">Ajouter</button>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-900">Créer votre CV</h3>
                                        <p class="text-gray-600 mt-1">Générez un CV professionnel à partir de vos
                                            informations</p>
                                    </div>
                                    {{-- <button id="createCVBtn"
                                        class="flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-colors">
                                        <span class="material-symbols-outlined">note_add</span>
                                        <span>Créer mon CV</span>
                                    </button> --}}

                                    <a href="{{ route('candidat.cv.generate') }}" target="_blank"
                                        class="flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-colors">
                                        <span class="material-symbols-outlined">note_add</span>
                                        <span>Créer mon CV</span>
                                    </a>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="p-4 bg-blue-50 rounded-lg flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <span
                                                class="material-symbols-outlined text-xl text-blue-600">description</span>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">CV Moderne</h4>
                                            <p class="text-xs text-gray-600">Design professionnel et épuré</p>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-green-50 rounded-lg flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <span
                                                class="material-symbols-outlined text-xl text-green-600">view_quilt</span>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">Mise en page optimisée</h4>
                                            <p class="text-xs text-gray-600">Structure claire et lisible</p>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-purple-50 rounded-lg flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <span class="material-symbols-outlined text-xl text-purple-600">download</span>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">Export PDF</h4>
                                            <p class="text-xs text-gray-600">Téléchargement instantané</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Paramètres du Compte</h3>
                                    <button
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">settings</span>
                                    </button>
                                </div>
                                <div class="space-y-6">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Préférences de Notification</h4>
                                        <div class="space-y-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Notifications par email
                                                    </p>
                                                    <p class="text-xs text-gray-500">Recevoir des notifications sur les
                                                        nouvelles offres</p>
                                                </div>
                                                <div class="custom-switch active" data-setting="email-notifications">
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Notifications push</p>
                                                    <p class="text-xs text-gray-500">Recevoir des notifications sur votre
                                                        navigateur</p>
                                                </div>
                                                <div class="custom-switch" data-setting="push-notifications"></div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Newsletter hebdomadaire
                                                    </p>
                                                    <p class="text-xs text-gray-500">Recevoir un résumé des nouvelles
                                                        offres</p>
                                                </div>
                                                <div class="custom-switch active" data-setting="newsletter"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Confidentialité</h4>
                                        <div class="space-y-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Profil public</p>
                                                    <p class="text-xs text-gray-500">Permettre aux recruteurs de voir votre
                                                        profil</p>
                                                </div>
                                                <div class="custom-switch active" data-setting="public-profile"></div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Recherche par email</p>
                                                    <p class="text-xs text-gray-500">Permettre la recherche par adresse
                                                        email</p>
                                                </div>
                                                <div class="custom-switch" data-setting="email-search"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Préférences Générales</h4>
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Langue
                                                    préférée</label>
                                                <select
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                                    <option value="fr">Français</option>
                                                    <option value="en">English</option>
                                                    <option value="de">Deutsch</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Fuseau
                                                    horaire</label>
                                                <select
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                                    <option value="africa/douala">Afrique/Douala (GMT+1)</option>
                                                    <option value="europe/paris">Europe/Paris (GMT+1)</option>
                                                    <option value="america/new_york">Amérique/New York (GMT-5)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pt-6 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <button
                                                class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                                <span class="material-symbols-outlined">logout</span>
                                                <span>Se déconnecter</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const profilForm = document.getElementById("profilForm");
            const editProfileBtn = document.getElementById("editProfileBtn");
            let isEditing = false;

            const editSkillsBtn = document.getElementById("editSkillsBtn");
            const saveSkillsBtn = document.getElementById("saveSkillsBtn");
            const addTechnicalBtn = document.getElementById("addTechnicalBtn");
            const addSoftBtn = document.getElementById("addSoftBtn");

            const editExperienceBtn = document.getElementById("editExperienceBtn");
            const saveExperienceBtn = document.getElementById("saveExperienceBtn");
            const addExperienceBtn = document.getElementById("addExperienceBtn");
            const newExpPoste = document.getElementById("newExpPoste");
            const newExpEntreprise = document.getElementById("newExpEntreprise");
            const newExpDates = document.getElementById("newExpDates");
            const newExpDescription = document.getElementById("newExpDescription");

            const editFormationBtn = document.getElementById("editFormationBtn");
            const saveFormationBtn = document.getElementById("saveFormationBtn");
            const addFormationBtn = document.getElementById("addFormationBtn");

            const editLanguesBtn = document.getElementById("editLanguesBtn");
            const saveLanguesBtn = document.getElementById("saveLanguesBtn");
            const addLangueBtn = document.getElementById("addLangueBtn");

            const editInteretsBtn = document.getElementById("editInteretsBtn");
            const saveInteretsBtn = document.getElementById("saveInteretsBtn");
            const addInteretBtn = document.getElementById("addInteretBtn");

            const photoPreview = document.getElementById("photoPreview");
            const photoInput = document.getElementById("photoInput");
            const createCVBtn = document.getElementById("createCVBtn");

            let formationIndex = {{ count(old('formations', $candidat?->formations ?? [])) }};
            let experienceIndex = {{ count(old('experiences', $candidat?->experiences ?? [])) }};

            function escapeHtml(unsafe) {
                return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;").replace(/'/g, "&#039;");
            }

            // Édition globale
            editProfileBtn.addEventListener("click", function() {
                if (!isEditing) {
                    isEditing = true;
                    toggleInputs(true);
                    this.innerHTML =
                        '<span class="material-symbols-outlined">save</span><span>Sauvegarder</span>';
                } else {
                    profilForm.submit();
                }
            });

            function toggleInputs(enable) {
                const inputs = profilForm.querySelectorAll("input[readonly]");
                inputs.forEach(input => {
                    if (enable) {
                        input.removeAttribute("readonly");
                        input.classList.add("edit-mode");
                    } else {
                        input.setAttribute("readonly", true);
                        input.classList.remove("edit-mode");
                    }
                });
                const selects = profilForm.querySelectorAll("select");
                selects.forEach(select => {
                    if (enable) {
                        select.classList.remove("select-readonly");
                    } else {
                        select.classList.add("select-readonly");
                    }
                });
            }

            // Compétences
            editSkillsBtn.addEventListener("click", function() {
                toggleSkillsEdit(true);
                editSkillsBtn.classList.add("hidden");
                saveSkillsBtn.classList.remove("hidden");
            });
            saveSkillsBtn.addEventListener("click", function() {
                profilForm.submit();
            });

            function toggleSkillsEdit(enable) {
                document.querySelectorAll('#technicalInput, #softInput').forEach(el => el.classList.toggle('hidden',
                    !enable));
                document.querySelectorAll('#technicalSkillsContainer .tag-delete, #softSkillsContainer .tag-delete')
                    .forEach(el => el.classList.toggle('hidden', !enable));
            }

            addTechnicalBtn.addEventListener('click', () => addSkill('technicalSkillsContainer',
                'newTechnicalSkill', 'bg-blue-100 text-blue-800', 'competences[]'));
            addSoftBtn.addEventListener('click', () => addSkill('softSkillsContainer', 'newSoftSkill',
                'bg-gray-100 text-gray-800', 'soft_skills[]'));

            function addSkill(containerId, inputId, colorClass, name) {
                const input = document.getElementById(inputId);
                const value = input.value.trim();
                if (value) {
                    const container = document.getElementById(containerId);
                    const tag = document.createElement('span');
                    tag.className = `skill-tag px-3 py-1 ${colorClass} rounded-full text-sm font-medium`;
                    tag.innerHTML =
                        `${escapeHtml(value)} <span class="tag-delete">×</span> <input type="hidden" name="${name}" value="${escapeHtml(value)}">`;
                    tag.querySelector('.tag-delete').addEventListener('click', () => tag.remove());
                    container.appendChild(tag);
                    input.value = '';
                }
            }

            document.querySelectorAll('#technicalSkillsContainer .tag-delete, #softSkillsContainer .tag-delete')
                .forEach(del => {
                    del.addEventListener('click', () => del.parentElement.remove());
                });

            // Expériences
            editExperienceBtn.addEventListener("click", () => {
                document.getElementById("experienceInput").classList.remove("hidden");
                document.querySelectorAll('#experiencesContainer .tag-delete').forEach(el => el.classList
                    .remove("hidden"));
                editExperienceBtn.classList.add("hidden");
                saveExperienceBtn.classList.remove("hidden");
            });

            saveExperienceBtn.addEventListener("click", () => profilForm.submit());

            addExperienceBtn.addEventListener("click", () => {
                const poste = newExpPoste.value.trim();
                const entreprise = newExpEntreprise.value.trim();
                const dates = newExpDates.value.trim();
                const description = newExpDescription.value.trim();

                if (poste && entreprise && dates) {
                    const container = document.getElementById("experiencesContainer");
                    const div = document.createElement("div");
                    div.className =
                        "experience-item flex items-start space-x-4 border-b border-gray-200 pb-6";

                    div.innerHTML = `
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl text-green-600">work</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">${escapeHtml(poste)}</h4>
                                    <p class="text-gray-700 font-medium">${escapeHtml(entreprise)}</p>
                                </div>
                                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">${escapeHtml(dates)}</span>
                            </div>
                            ${description ? `<p class="text-gray-600 text-sm">${escapeHtml(description)}</p>` : ''}
                        </div>
                        <span class="tag-delete text-red-600 cursor-pointer">×</span>
                        <input type="hidden" name="experiences[${experienceIndex}][poste]" value="${escapeHtml(poste)}">
                        <input type="hidden" name="experiences[${experienceIndex}][entreprise]" value="${escapeHtml(entreprise)}">
                        <input type="hidden" name="experiences[${experienceIndex}][dates]" value="${escapeHtml(dates)}">
                        <input type="hidden" name="experiences[${experienceIndex}][description]" value="${escapeHtml(description)}">
                    `;

                    div.querySelector(".tag-delete").addEventListener("click", () => {
                        div.remove();
                        checkEmptyExperience();
                    });

                    container.prepend(div);
                    const noMsg = container.querySelector('p.text-gray-500');
                    if (noMsg) noMsg.remove();

                    experienceIndex++;

                    newExpPoste.value = "";
                    newExpEntreprise.value = "";
                    newExpDates.value = "";
                    newExpDescription.value = "";
                }
            });

            function checkEmptyExperience() {
                const container = document.getElementById('experiencesContainer');
                if (container.querySelectorAll('.experience-item').length === 0) {
                    const p = document.createElement('p');
                    p.className = 'text-gray-500';
                    p.textContent = 'Aucune expérience professionnelle renseignée';
                    container.appendChild(p);
                }
            }

            document.querySelectorAll('#experiencesContainer .tag-delete').forEach(del => {
                del.addEventListener('click', () => {
                    del.parentElement.remove();
                    checkEmptyExperience();
                });
            });

            // Formations
            editFormationBtn.addEventListener("click", () => {
                document.getElementById("formationInput").classList.remove("hidden");
                document.querySelectorAll('#formationsContainer .tag-delete').forEach(el => el.classList
                    .remove("hidden"));
                editFormationBtn.classList.add("hidden");
                saveFormationBtn.classList.remove("hidden");
            });
            saveFormationBtn.addEventListener("click", () => profilForm.submit());

            addFormationBtn.addEventListener("click", () => {
                const titre = document.getElementById("newFormationTitre").value.trim();
                const etablissement = document.getElementById("newFormationEtablissement").value.trim();
                const dates = document.getElementById("newFormationDates").value.trim();
                const description = document.getElementById("newFormationDescription").value.trim();

                if (titre && etablissement && dates) {
                    const container = document.getElementById("formationsContainer");
                    const div = document.createElement("div");
                    div.className =
                        "formation-item flex items-start space-x-4 border-b border-gray-200 pb-6";

                    div.innerHTML = `
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl text-blue-600">school</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">${escapeHtml(titre)}</h4>
                                    <p class="text-gray-700 font-medium">${escapeHtml(etablissement)}</p>
                                </div>
                                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">${escapeHtml(dates)}</span>
                            </div>
                            ${description ? `<p class="text-gray-600 text-sm">${escapeHtml(description)}</p>` : ''}
                        </div>
                        <span class="tag-delete text-red-600 cursor-pointer">×</span>
                        <input type="hidden" name="formations[${formationIndex}][titre]" value="${escapeHtml(titre)}">
                        <input type="hidden" name="formations[${formationIndex}][etablissement]" value="${escapeHtml(etablissement)}">
                        <input type="hidden" name="formations[${formationIndex}][dates]" value="${escapeHtml(dates)}">
                        <input type="hidden" name="formations[${formationIndex}][description]" value="${escapeHtml(description)}">
                    `;

                    div.querySelector(".tag-delete").addEventListener("click", () => {
                        div.remove();
                        checkEmptyFormation();
                    });

                    container.prepend(div);
                    const noMsg = container.querySelector("p.text-gray-500");
                    if (noMsg) noMsg.remove();

                    formationIndex++;

                    document.getElementById("newFormationTitre").value = "";
                    document.getElementById("newFormationEtablissement").value = "";
                    document.getElementById("newFormationDates").value = "";
                    document.getElementById("newFormationDescription").value = "";
                }
            });

            function checkEmptyFormation() {
                const container = document.getElementById('formationsContainer');
                if (container.querySelectorAll('.formation-item').length === 0) {
                    const p = document.createElement('p');
                    p.className = 'text-gray-500';
                    p.textContent = 'Aucune formation renseignée';
                    container.appendChild(p);
                }
            }

            document.querySelectorAll("#formationsContainer .tag-delete").forEach(del => {
                del.addEventListener("click", () => {
                    del.parentElement.remove();
                    checkEmptyFormation();
                });
            });

            // Langues
            editLanguesBtn.addEventListener("click", () => {
                document.getElementById('langueInput').classList.remove("hidden");
                document.querySelectorAll('#languesContainer .tag-delete').forEach(el => el.classList
                    .remove("hidden"));
                editLanguesBtn.classList.add("hidden");
                saveLanguesBtn.classList.remove("hidden");
            });
            saveLanguesBtn.addEventListener("click", () => profilForm.submit());

            addLangueBtn.addEventListener('click', () => {
                const langue = document.getElementById('newLangueName').value.trim();
                const niveau = document.getElementById('newLangueLevel').value;
                if (langue) {
                    const container = document.getElementById('languesContainer');
                    const div = document.createElement('div');
                    div.className =
                        'langue-item flex items-center justify-between bg-gray-50 p-3 rounded-lg';
                    div.innerHTML = `
                        <span class="text-sm text-gray-700">${escapeHtml(langue)}</span>
                        <span class="text-sm font-medium text-gray-900">${escapeHtml(niveau)}</span>
                        <span class="tag-delete text-red-600 cursor-pointer">×</span>
                        <input type="hidden" name="langues[${escapeHtml(langue)}]" value="${escapeHtml(niveau)}">
                    `;
                    div.querySelector('.tag-delete').addEventListener('click', () => {
                        div.remove();
                        checkEmptyLangue();
                    });
                    container.appendChild(div);
                    const noMsg = container.querySelector('p.text-gray-500');
                    if (noMsg) noMsg.remove();
                    document.getElementById('newLangueName').value = '';
                }
            });

            function checkEmptyLangue() {
                const container = document.getElementById('languesContainer');
                if (container.querySelectorAll('.langue-item').length === 0) {
                    const p = document.createElement('p');
                    p.className = 'text-gray-500';
                    p.textContent = 'Aucune langue renseignée';
                    container.appendChild(p);
                }
            }

            document.querySelectorAll("#languesContainer .tag-delete").forEach(del => {
                del.addEventListener("click", () => {
                    del.parentElement.remove();
                    checkEmptyLangue();
                });
            });

            // Centres d'intérêt
            editInteretsBtn.addEventListener("click", () => {
                document.getElementById('interetInput').classList.remove("hidden");
                document.querySelectorAll('#interetsContainer .tag-delete').forEach(el => el.classList
                    .remove("hidden"));
                editInteretsBtn.classList.add("hidden");
                saveInteretsBtn.classList.remove("hidden");
            });
            saveInteretsBtn.addEventListener("click", () => profilForm.submit());

            addInteretBtn.addEventListener('click', () => {
                const interet = document.getElementById('newInteret').value.trim();
                if (interet) {
                    const container = document.getElementById('interetsContainer');
                    const span = document.createElement('span');
                    span.className =
                        'skill-tag px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium';
                    span.innerHTML =
                        `${escapeHtml(interet)} <span class="tag-delete">×</span> <input type="hidden" name="interets[]" value="${escapeHtml(interet)}">`;
                    span.querySelector('.tag-delete').addEventListener('click', () => {
                        span.remove();
                        checkEmptyInteret();
                    });
                    container.appendChild(span);
                    const noMsg = container.querySelector('p.text-gray-500');
                    if (noMsg) noMsg.remove();
                    document.getElementById('newInteret').value = '';
                }
            });

            function checkEmptyInteret() {
                const container = document.getElementById('interetsContainer');
                if (container.querySelectorAll('.skill-tag').length === 0) {
                    const p = document.createElement('p');
                    p.className = 'text-gray-500 w-full';
                    p.textContent = 'Aucun centre d\'intérêt renseigné';
                    container.appendChild(p);
                }
            }

            document.querySelectorAll("#interetsContainer .tag-delete").forEach(del => {
                del.addEventListener("click", () => {
                    del.parentElement.remove();
                    checkEmptyInteret();
                });
            });

            // Photo
            photoPreview.addEventListener("click", () => photoInput.click());
            document.querySelector(".group .cursor-pointer").addEventListener("click", () => photoInput.click());
            photoInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => photoPreview.src = e.target.result;
                    reader.readAsDataURL(file);
                    setTimeout(() => profilForm.submit(), 500);
                }
            });

            // Modal CV fake
            createCVBtn.addEventListener("click", function() {
                const modal = document.createElement("div");
                modal.className =
                    "fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50";
                modal.innerHTML = `
                    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-semibold text-gray-900">Création du CV</h3>
                            <button type="button" class="text-gray-500 hover:text-gray-700">
                                <span class="material-symbols-outlined text-2xl">close</span>
                            </button>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-2 text-sm text-gray-600">
                                <span class="material-symbols-outlined">schedule</span>
                                <span>Génération en cours...</span>
                            </div>
                            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-[#3B82F6] w-3/4 rounded-full transition-all duration-1000"></div>
                            </div>
                            <p class="text-sm text-gray-600">Votre CV est en cours de génération. Cela peut prendre quelques instants.</p>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600">
                                Télécharger le CV
                            </button>
                        </div>
                    </div>
                `;
                modal.querySelectorAll("button").forEach(btn => btn.addEventListener("click", () => modal
                    .remove()));
                document.body.appendChild(modal);
            });

            // Switches
            document.querySelectorAll(".custom-switch").forEach(sw => {
                sw.addEventListener("click", () => sw.classList.toggle("active"));
            });
        });
    </script>
@endsection
