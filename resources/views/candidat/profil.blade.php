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


    <style>
        .animate-pulse-once {
            animation: pulse 1.8s ease-in-out;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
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
                        <ul class="list-disc pl-5">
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
                    <button id="editProfileBtn" type="button"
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
                        <!-- Colonne gauche -->
                        <div class="space-y-6">
                            <!-- Photo + infos rapides -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                                <div class="relative inline-block group cursor-pointer">
                                    <div
                                        class="w-32 h-32 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full overflow-hidden mx-auto mb-4">
                                        <img id="photoPreview"
                                            src="{{ $candidat && $candidat->photo ? Storage::url($candidat->photo) : 'https://via.placeholder.com/128?text=Photo' }}"
                                            alt="Photo de profil" class="w-full h-full object-cover">
                                    </div>
                                    <div
                                        class="w-32 h-32 absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto">
                                        <span class="material-symbols-outlined text-white text-4xl">camera_alt</span>
                                    </div>
                                    <input type="file" name="photo" id="photoInput" accept="image/*" class="hidden">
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

                            <!-- Statistiques Rapides -->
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

                        <!-- Colonne droite -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Informations Personnelles -->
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
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm select-readonly"
                                                disabled>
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
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm select-readonly"
                                                disabled>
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
                                    <button type="button" id="editSkillsBtn"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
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
                                    <button type="button" id="editExperienceBtn"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
                                </div>
                                <div class="space-y-6">
                                    <div id="experiencesContainer">
                                        @php
                                            $currentExperiences = old('experiences', $candidat?->experiences ?? []);
                                            $currentExperiences = array_reverse($currentExperiences);
                                        @endphp
                                        @if (!empty($currentExperiences))
                                            @foreach ($currentExperiences as $i => $exp)
                                                @if (is_array($exp) && trim($exp['poste'] ?? '') && trim($exp['entreprise'] ?? '') && trim($exp['dates'] ?? ''))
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
                                                            @if (trim($exp['description'] ?? ''))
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
                                    <button type="button" id="editFormationBtn"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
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
                                                        @if (trim($formation['description'] ?? ''))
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
                                    <button type="button" id="editLanguesBtn"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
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
                                    <button type="button" id="editInteretsBtn"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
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

                            <!-- Créer votre CV -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-900">Créer votre CV</h3>
                                        <p class="text-gray-600 mt-1">Générez un CV professionnel à partir de vos
                                            informations</p>
                                    </div>
                                    {{-- <a href="{{ route('candidat.cv.generate') }}" target="_blank"
                                        class="flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-colors">
                                        <span class="material-symbols-outlined">note_add</span>
                                        <span>Créer mon CV</span>
                                    </a> --}}

                                    <button type="button" id="openCvModalBtn"
                                        class="flex items-center space-x-2 px-6 py-3 text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600 transition-colors">
                                        <span class="material-symbols-outlined">note_add</span>
                                        <span>Créer mon CV</span>
                                    </button>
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

                            <!-- Paramètres du Compte -->
                            {{-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Paramètres du Compte</h3>
                                    <button type="button"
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
                                            <button type="button"
                                                class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                                <span class="material-symbols-outlined">logout</span>
                                                <span>Se déconnecter</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <div x-data="accountSettings()" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Paramètres du Compte</h3>
                                    <button type="button"
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">settings</span>
                                    </button>
                                </div>

                                <div class="space-y-6">

                                    <!-- Notifications -->
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Préférences de Notification</h4>
                                        <div class="space-y-4">
                                            <!-- Email notifications -->
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Notifications par email
                                                    </p>
                                                    <p class="text-xs text-gray-500">Recevoir des notifications sur les
                                                        nouvelles offres</p>
                                                </div>
                                                <div class="custom-switch"
                                                    :class="{ 'active': settings.email_notifications }"
                                                    @click="toggle('email_notifications')"></div>
                                            </div>

                                            <!-- Push notifications -->
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Notifications push</p>
                                                    <p class="text-xs text-gray-500">Recevoir des notifications sur votre
                                                        navigateur</p>
                                                </div>
                                                <div class="custom-switch"
                                                    :class="{ 'active': settings.push_notifications }"
                                                    @click="toggle('push_notifications')"></div>
                                            </div>

                                            <!-- Newsletter -->
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Newsletter hebdomadaire
                                                    </p>
                                                    <p class="text-xs text-gray-500">Recevoir un résumé des nouvelles
                                                        offres</p>
                                                </div>
                                                <div class="custom-switch" :class="{ 'active': settings.newsletter }"
                                                    @click="toggle('newsletter')"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Confidentialité -->
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Confidentialité</h4>
                                        <div class="space-y-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Profil public</p>
                                                    <p class="text-xs text-gray-500">Permettre aux recruteurs de voir votre
                                                        profil</p>
                                                </div>
                                                <div class="custom-switch" :class="{ 'active': settings.public_profile }"
                                                    @click="toggle('public_profile')"></div>
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Recherche par email</p>
                                                    <p class="text-xs text-gray-500">Permettre la recherche par adresse
                                                        email</p>
                                                </div>
                                                <div class="custom-switch"
                                                    :class="{ 'active': settings.email_search_allowed }"
                                                    @click="toggle('email_search_allowed')"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Préférences Générales -->
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-4">Préférences Générales</h4>
                                        <div class="space-y-6">

                                            {{-- <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Langue
                                                    préférée</label>
                                                <select x-model="settings.preferred_language"
                                                    @change="save('preferred_language', $event.target.value)"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                                    <option value="fr">Français</option>
                                                    <option value="en">English</option>
                                                </select>
                                            </div> --}}

                                            <!-- Le select langue (inchangé sauf suppression old() qui n'a pas de sens avec x-model) -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">Langue préférée</label>
    <select x-model="settings.preferred_language"
            @change="save('preferred_language', $event.target.value)"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
        <option value="fr">Français</option>
        <option value="en">English</option>
    </select>
</div>

                                            <div>
                                                {{-- <label class="block text-sm font-medium text-gray-700 mb-2">Fuseau
                                                    horaire</label>
                                                <select x-model="settings.preferred_timezone"
                                                    @change="save('preferred_timezone', $event.target.value)"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3B82F6] text-sm">
                                                    <option value="Africa/Douala"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Africa/Douala' ? 'selected' : '' }}>
                                                        Afrique/Douala (GMT+1)</option>
                                                    <option value="Europe/Paris"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Europe/Paris' ? 'selected' : '' }}>
                                                        Europe/Paris (GMT+1)</option>
                                                    <option value="Europe/London"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Europe/London' ? 'selected' : '' }}>
                                                        Europe/London (GMT+0 / GMT+1)</option>
                                                    <option
                                                        value="America/New_York"{{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'America/New_York' ? 'selected' : '' }}>
                                                        Amérique/New York (GMT-5 / GMT-4)</option>
                                                    <option value="America/Chicago"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'America/Chicago' ? 'selected' : '' }}>
                                                        Amérique/Chicago (GMT-6 / GMT-5)</option>
                                                    <option value="America/Los_Angeles"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'America/Los_Angeles' ? 'selected' : '' }}>
                                                        Amérique/Los Angeles (GMT-8 / GMT-7)</option>
                                                    <option value="Asia/Tokyo"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Asia/Tokyo' ? 'selected' : '' }}>
                                                        Asie/Tokyo (GMT+9)</option>
                                                    <option value="Asia/Dubai"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Asia/Dubai' ? 'selected' : '' }}>
                                                        Asie/Dubai (GMT+4)</option>
                                                    <option
                                                        value="Australia/Sydney"{{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Australia/Sydney' ? 'selected' : '' }}>
                                                        Australie/Sydney (GMT+10 / GMT+11)</option>
                                                    <option value="Africa/Johannesburg"
                                                        {{ old('preferred_timezone', $user->preferred_timezone ?? 'Africa/Douala') == 'Africa/Johannesburg' ? 'selected' : '' }}>
                                                        Afrique/Johannesburg (GMT+2)</option>
                                                </select> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Feedback -->
                                    <div class="mt-4 min-h-[1.5rem] flex justify-end items-center gap-2 text-sm">
                                        <template x-if="saving">
                                            <div class="flex items-center text-gray-500">
                                                <span
                                                    class="material-symbols-outlined animate-spin mr-1 text-base">sync</span>
                                                Enregistrement...
                                            </div>
                                        </template>
                                        <template x-if="success">
                                            <div class="flex items-center text-green-600">
                                                <span class="material-symbols-outlined mr-1 text-base">check_circle</span>
                                                Enregistré
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Déconnexion -->
                                    <div class="pt-6 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <button type="button"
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
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById("profilForm");
            const editBtn = document.getElementById("editProfileBtn");
            let isEditing = false;


            document.querySelectorAll("select").forEach(s => s.disabled = true);


            const photoWrapper = document.querySelector(".relative.inline-block.group");
            const photoImg = document.getElementById("photoPreview");
            const photoInput = document.getElementById("photoInput");

            [photoImg, photoWrapper, photoWrapper?.querySelector(".absolute")].forEach(el => {
                if (el) {
                    el.addEventListener("click", e => {
                        photoInput.click();
                    });
                }
            });

            photoInput.addEventListener("change", function() {
                const file = this.files?.[0];
                if (!file) return;

                if (!file.type.startsWith("image/")) {
                    alert("Veuillez sélectionner une image.");
                    this.value = "";
                    return;
                }

                const reader = new FileReader();
                reader.onload = e => photoImg.src = e.target.result;
                reader.readAsDataURL(file);
            });

            // Mode édition
            editBtn.addEventListener("click", () => {
                if (!isEditing) {
                    isEditing = true;
                    toggleEdit(true);
                    editBtn.innerHTML =
                        '<span class="material-symbols-outlined">save</span><span>Enregistrer</span>';
                } else {
                    form.submit();
                }
            });

            function toggleEdit(enable) {
                // Inputs texte, date, url, tel...
                form.querySelectorAll("input[readonly]").forEach(input => {
                    if (enable) {
                        input.removeAttribute("readonly");
                        input.classList.add("edit-mode");
                    } else {
                        input.setAttribute("readonly", "readonly");
                        input.classList.remove("edit-mode");
                    }
                });

                // Selects
                form.querySelectorAll("select").forEach(select => {
                    if (enable) {
                        select.removeAttribute("disabled");
                        select.classList.remove("select-readonly");
                    } else {
                        select.disabled = true;
                        select.classList.add("select-readonly");
                    }
                });
            }

            function escapeHtml(unsafe) {
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            function addTag(containerId, inputId, bgClass, name) {
                const input = document.getElementById(inputId);
                const value = input.value.trim();
                if (!value) return;

                const container = document.getElementById(containerId);
                const tag = document.createElement("span");
                tag.className = `skill-tag px-3 py-1 ${bgClass} rounded-full text-sm font-medium`;
                tag.innerHTML =
                    `${escapeHtml(value)} <span class="tag-delete">×</span><input type="hidden" name="${name}" value="${escapeHtml(value)}">`;

                tag.querySelector(".tag-delete").onclick = () => tag.remove();
                container.appendChild(tag);
                input.value = "";
            }

            // Compétences
            document.getElementById("editSkillsBtn").onclick = () => {
                document.querySelectorAll("#technicalInput, #softInput").forEach(el => el.classList.remove(
                    "hidden"));
                document.querySelectorAll(
                    "#technicalSkillsContainer .tag-delete, #softSkillsContainer .tag-delete").forEach(el =>
                    el.classList.remove("hidden"));
                document.getElementById("editSkillsBtn").classList.add("hidden");
            };

            document.getElementById("addTechnicalBtn").onclick = () => addTag("technicalSkillsContainer",
                "newTechnicalSkill", "bg-blue-100 text-blue-800", "competences[]");
            document.getElementById("addSoftBtn").onclick = () => addTag("softSkillsContainer", "newSoftSkill",
                "bg-gray-100 text-gray-800", "soft_skills[]");

            // Expériences
            document.getElementById("editExperienceBtn").onclick = () => {
                document.getElementById("experienceInput").classList.remove("hidden");
                document.querySelectorAll("#experiencesContainer .tag-delete").forEach(el => el.classList
                    .remove("hidden"));
                document.getElementById("editExperienceBtn").classList.add("hidden");
            };

            document.getElementById("addExperienceBtn").onclick = () => {
                const poste = document.getElementById("newExpPoste").value.trim();
                const entreprise = document.getElementById("newExpEntreprise").value.trim();
                const dates = document.getElementById("newExpDates").value.trim();
                const description = document.getElementById("newExpDescription").value.trim();

                if (!poste || !entreprise || !dates) return;

                const container = document.getElementById("experiencesContainer");
                const index = container.querySelectorAll(".experience-item").length;

                const div = document.createElement("div");
                div.className = "experience-item flex items-start space-x-4 border-b border-gray-200 pb-6";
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
                        ${description ? `<p class="text-gray-600 text-sm">${escapeHtml(description)}</p>` : ""}
                    </div>
                    <span class="tag-delete text-red-600 cursor-pointer">×</span>
                    <input type="hidden" name="experiences[${index}][poste]" value="${escapeHtml(poste)}">
                    <input type="hidden" name="experiences[${index}][entreprise]" value="${escapeHtml(entreprise)}">
                    <input type="hidden" name="experiences[${index}][dates]" value="${escapeHtml(dates)}">
                    <input type="hidden" name="experiences[${index}][description]" value="${escapeHtml(description)}">
                `;

                div.querySelector(".tag-delete").onclick = () => {
                    div.remove();
                    if (!container.querySelector(".experience-item")) {
                        const p = document.createElement("p");
                        p.className = "text-gray-500";
                        p.textContent = "Aucune expérience professionnelle renseignée";
                        container.appendChild(p);
                    }
                };

                container.prepend(div);
                if (container.querySelector("p.text-gray-500")) container.querySelector("p.text-gray-500")
                    .remove();

                document.getElementById("newExpPoste").value = "";
                document.getElementById("newExpEntreprise").value = "";
                document.getElementById("newExpDates").value = "";
                document.getElementById("newExpDescription").value = "";
            };

            // Formations (même logique)
            document.getElementById("editFormationBtn").onclick = () => {
                document.getElementById("formationInput").classList.remove("hidden");
                document.querySelectorAll("#formationsContainer .tag-delete").forEach(el => el.classList.remove(
                    "hidden"));
                document.getElementById("editFormationBtn").classList.add("hidden");
            };

            document.getElementById("addFormationBtn").onclick = () => {
                const titre = document.getElementById("newFormationTitre").value.trim();
                const etablissement = document.getElementById("newFormationEtablissement").value.trim();
                const dates = document.getElementById("newFormationDates").value.trim();
                const description = document.getElementById("newFormationDescription").value.trim();

                if (!titre || !etablissement || !dates) return;

                const container = document.getElementById("formationsContainer");
                const index = container.querySelectorAll(".formation-item").length;

                const div = document.createElement("div");
                div.className =
                    "formation-item flex items-start space-x-4 border-b border-gray-200 pb-6 last:border-0";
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
                        ${description ? `<p class="text-gray-600 text-sm">${escapeHtml(description)}</p>` : ""}
                    </div>
                    <span class="tag-delete text-red-600 cursor-pointer">×</span>
                    <input type="hidden" name="formations[${index}][titre]" value="${escapeHtml(titre)}">
                    <input type="hidden" name="formations[${index}][etablissement]" value="${escapeHtml(etablissement)}">
                    <input type="hidden" name="formations[${index}][dates]" value="${escapeHtml(dates)}">
                    <input type="hidden" name="formations[${index}][description]" value="${escapeHtml(description)}">
                `;

                div.querySelector(".tag-delete").onclick = () => {
                    div.remove();
                    if (!container.querySelector(".formation-item")) {
                        const p = document.createElement("p");
                        p.className = "text-gray-500";
                        p.textContent = "Aucune formation renseignée";
                        container.appendChild(p);
                    }
                };

                container.prepend(div);
                if (container.querySelector("p.text-gray-500")) container.querySelector("p.text-gray-500")
                    .remove();

                document.getElementById("newFormationTitre").value = "";
                document.getElementById("newFormationEtablissement").value = "";
                document.getElementById("newFormationDates").value = "";
                document.getElementById("newFormationDescription").value = "";
            };

            // Langues
            document.getElementById("editLanguesBtn").onclick = () => {
                document.getElementById("langueInput").classList.remove("hidden");
                document.querySelectorAll("#languesContainer .tag-delete").forEach(el => el.classList.remove(
                    "hidden"));
                document.getElementById("editLanguesBtn").classList.add("hidden");
            };

            document.getElementById("addLangueBtn").onclick = () => {
                const nameInput = document.getElementById("newLangueName");
                const levelSelect = document.getElementById("newLangueLevel");

                const langue = nameInput.value.trim();
                const niveau = levelSelect.value; // "Natif", "Courant", etc.

                if (!langue) {
                    alert("Veuillez entrer le nom de la langue");
                    nameInput.focus();
                    return;
                }

                if (!niveau) { // normalement impossible car <option> par défaut, mais sécurité
                    alert("Veuillez sélectionner un niveau pour la langue");
                    levelSelect.focus();
                    return;
                }

                const container = document.getElementById("languesContainer");

                // Création de l'élément
                const div = document.createElement("div");
                div.className = "langue-item flex items-center justify-between bg-gray-50 p-3 rounded-lg";
                div.innerHTML = `
                    <span class="text-sm text-gray-700">${escapeHtml(langue)}</span>
                    <span class="text-sm font-medium text-gray-900">${escapeHtml(niveau)}</span>
                    <span class="tag-delete text-red-600 cursor-pointer">×</span>
                    <input type="hidden" name="langues[${escapeHtml(langue)}]" value="${escapeHtml(niveau)}">
                `;

                // Suppression
                div.querySelector(".tag-delete").onclick = () => {
                    div.remove();
                    if (!container.querySelector(".langue-item")) {
                        const p = document.createElement("p");
                        p.className = "text-gray-500";
                        p.textContent = "Aucune langue renseignée";
                        container.appendChild(p);
                    }
                };

                // Ajout + nettoyage du message "aucune langue"
                container.appendChild(div);
                if (container.querySelector("p.text-gray-500")) {
                    container.querySelector("p.text-gray-500").remove();
                }

                // Reset inputs
                nameInput.value = "";
                levelSelect.selectedIndex = 0; // ← remet sur la première option (Natif)
                nameInput.focus(); // remet le curseur dans le champ langue
            };

            // Centres d'intérêt
            document.getElementById("editInteretsBtn").onclick = () => {
                document.getElementById("interetInput").classList.remove("hidden");
                document.querySelectorAll("#interetsContainer .tag-delete").forEach(el => el.classList.remove(
                    "hidden"));
                document.getElementById("editInteretsBtn").classList.add("hidden");
            };

            document.getElementById("addInteretBtn").onclick = () => {
                const interet = document.getElementById("newInteret").value.trim();
                if (!interet) return;

                const container = document.getElementById("interetsContainer");
                const span = document.createElement("span");
                span.className =
                    "skill-tag px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium";
                span.innerHTML =
                    `${escapeHtml(interet)} <span class="tag-delete">×</span><input type="hidden" name="interets[]" value="${escapeHtml(interet)}">`;

                span.querySelector(".tag-delete").onclick = () => {
                    span.remove();
                    if (!container.querySelector(".skill-tag")) {
                        const p = document.createElement("p");
                        p.className = "text-gray-500 w-full";
                        p.textContent = "Aucun centre d'intérêt renseigné";
                        container.appendChild(p);
                    }
                };

                container.appendChild(span);
                if (container.querySelector("p.text-gray-500")) container.querySelector("p.text-gray-500")
                    .remove();

                document.getElementById("newInteret").value = "";
            };

            // Suppression tags existants
            document.querySelectorAll(".tag-delete").forEach(del => {
                del.onclick = () => del.parentElement.remove();
            });

            // Fake modal CV
            document.getElementById("createCVBtn")?.addEventListener("click", () => {
                const modal = document.createElement("div");
                modal.className =
                    "fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50";
                modal.innerHTML = `
                    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-semibold text-gray-900">Création du CV</h3>
                            <button class="text-gray-500 hover:text-gray-700">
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
                            <button class="px-4 py-2 text-sm font-medium text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600">Télécharger le CV</button>
                        </div>
                    </div>
                `;
                modal.querySelectorAll("button").forEach(b => b.onclick = () => modal.remove());
                document.body.appendChild(modal);
            });

            document.getElementById("openCvModalBtn")?.addEventListener("click", async () => {
                try {
                    const response = await fetch("{{ route('candidat.cv.modal') }}", {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    });

                    if (!response.ok) throw new Error("Erreur chargement modal");

                    const html = await response.text();
                    document.body.insertAdjacentHTML("beforeend", html);

                    // Optionnel : fermer modal avec touche Échap
                    document.addEventListener("keydown", function(e) {
                        if (e.key === "Escape") {
                            document.getElementById("cvModal")?.remove();
                        }
                    });
                } catch (error) {
                    alert("Impossible de charger les modèles de CV pour le moment.");
                    console.error(error);
                }
            });

            // Switches
            // document.querySelectorAll(".custom-switch").forEach(sw => {
            //     sw.onclick = () => sw.classList.toggle("active");
            // });
        });
    </script>

    {{-- <script>
        function accountSettings() {
            return {
                saving: false,
                success: false,

                settings: {
                    email_notifications: {{ json_encode($user->email_notifications ?? true) }},
                    push_notifications: {{ json_encode($user->push_notifications ?? false) }},
                    newsletter: {{ json_encode($user->newsletter ?? true) }},
                    public_profile: {{ json_encode($user->public_profile ?? true) }},
                    email_search_allowed: {{ json_encode($user->email_search_allowed ?? false) }},
                    preferred_language: '{{ $user->preferred_language ?? 'fr' }}',
                    preferred_timezone: '{{ $user->preferred_timezone ?? 'Africa/Douala' }}'
                },

                toggle(key) {
                    this.settings[key] = !this.settings[key];
                    this.save(key, this.settings[key]);
                },

                async save(key, value) {
                    this.saving = true;
                    this.success = false;

                    const formData = new FormData();
                    formData.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : value);

                    try {
                        const response = await fetch('{{ route('candidat.profil.settings.update') }}', {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        if (!response.ok) throw new Error('Erreur ' + response.status);

                        this.success = true;
                        setTimeout(() => this.success = false, 1800);

                    } catch (err) {
                        console.error('Erreur sauvegarde:', err);
                        // Option : remettre l'ancienne valeur si tu veux rollback
                        // this.settings[key] = !this.settings[key]; // pour les toggles
                    } finally {
                        this.saving = false;
                    }
                }
            }
        }
    </script> --}}

    <script>
function accountSettings() {
    return {
        saving: false,
        success: false,
        error: false,
        errorMessage: '',

        settings: {
            email_notifications:   {{ json_encode($user->email_notifications   ?? true) }},
            push_notifications:    {{ json_encode($user->push_notifications    ?? false) }},
            newsletter:            {{ json_encode($user->newsletter            ?? true) }},
            public_profile:        {{ json_encode($user->public_profile        ?? true) }},
            email_search_allowed:  {{ json_encode($user->email_search_allowed  ?? false) }},
            preferred_language:    '{{ $user->preferred_language ?? 'fr' }}',   // ← CORRIGÉ : UNE SEULE LIGNE
            preferred_timezone:    '{{ $user->preferred_timezone ?? 'Africa/Douala' }}'
        },

        toggle(key) {
            this.settings[key] = !this.settings[key];
            this.save(key, this.settings[key]);
        },

        async save(key, value) {
            this.saving = true;
            this.success = false;
            this.error = false;
            this.errorMessage = '';

            const formData = new FormData();
            formData.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : value);

            try {
                const response = await fetch('{{ route("candidat.profil.settings.update") }}', {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!response.ok) {
                    const errData = await response.json().catch(() => ({}));
                    throw new Error(errData.message || 'Erreur ' + response.status);
                }

                this.success = true;
                setTimeout(() => this.success = false, 2000);

            } catch (err) {
                console.error('Erreur:', err);
                this.error = true;
                this.errorMessage = err.message || 'Impossible d’enregistrer';
                setTimeout(() => this.error = false, 4000);
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>
@endsection
