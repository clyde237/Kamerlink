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
        }

        .skill-tag:hover {
            transform: translateY(-1px);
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
                                    {{ $candidat?->domaine_activite ?? 'Non renseigné' }}
                                </p>

                                <div class="flex items-center justify-center space-x-1 text-sm text-gray-500 mb-4">
                                    <span class="material-symbols-outlined">location_on</span>
                                    <span>{{ $candidat?->ville ?? 'Non renseigné' }}</span>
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

                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Compétences</h3>
                                    <button
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">add</span>
                                    </button>
                                </div>
                                <div class="space-y-6">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-3">Compétences Techniques</h4>
                                        <div class="flex flex-wrap gap-2">
                                            @if ($candidat && $candidat->competences)
                                                @foreach ($candidat->competences as $skill)
                                                    <span
                                                        class="skill-tag px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                                        {{ $skill }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <p class="text-gray-500">Aucune compétence renseignée</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-3">Compétences Transversales</h4>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Leadership</span>
                                            <span
                                                class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Gestion
                                                de projet</span>
                                            <span
                                                class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Communication</span>
                                            <span
                                                class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Travail
                                                d'équipe</span>
                                            <span
                                                class="skill-tag px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Résolution
                                                de problèmes</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-3">Langues</h4>
                                        <div class="space-y-3">
                                            @if ($candidat && $candidat->langues)
                                                @foreach ($candidat->langues as $langue => $niveau)
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-sm text-gray-700">{{ $langue }}</span>
                                                        <span
                                                            class="text-sm font-medium text-gray-900">{{ $niveau }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="text-gray-500">Aucune langue renseignée</p>
                                            @endif
                                        </div>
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
                                    <button id="createCVBtn"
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

                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-semibold text-gray-900">Formation</h3>
                                    <button
                                        class="p-2 text-gray-500 hover:text-[#3B82F6] hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">add</span>
                                    </button>
                                </div>
                                <div class="space-y-6">
                                    @if ($candidat && $candidat->formations && count($candidat->formations) > 0)
                                        @foreach ($candidat->formations as $formation)
                                            <div class="flex items-start space-x-4">
                                                <div
                                                    class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <span
                                                        class="material-symbols-outlined text-xl text-blue-600">school</span>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-start justify-between mb-2">
                                                        <div>
                                                            <h4 class="text-lg font-semibold text-gray-900">
                                                                {{ $formation['titre'] ?? 'Formation' }}</h4>
                                                            <p class="text-gray-700 font-medium">
                                                                {{ $formation['etablissement'] ?? '' }}</p>
                                                        </div>
                                                        <span
                                                            class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ $formation['dates'] ?? '' }}</span>
                                                    </div>
                                                    <p class="text-gray-600 text-sm">{{ $formation['description'] ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-gray-500">Aucune formation renseignée</p>
                                    @endif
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
            let isEditing = false;
            const editProfileBtn = document.getElementById("editProfileBtn");
            const form = document.getElementById("profilForm");
            const createCVBtn = document.getElementById("createCVBtn");

            // Modal CV
            createCVBtn.addEventListener("click", function() {
                const modal = document.createElement("div");
                modal.className =
                    "fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50";
                modal.innerHTML = `
                <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">Création du CV</h3>
                        <button class="text-gray-500 hover:text-gray-700" onclick="this.closest('.fixed').remove()">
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
                        <button class="px-4 py-2 text-sm font-medium text-white bg-[#3B82F6] rounded-lg hover:bg-blue-600" onclick="downloadCV()">
                            Télécharger le CV
                        </button>
                    </div>
                </div>
            `;
                document.body.appendChild(modal);
            });

            window.downloadCV = function() {
                const link = document.createElement("a");
                link.href = "#";
                link.download = "mon-cv.pdf";
                link.click();
                document.querySelector(".fixed").remove();
            };

            // Photo : preview + auto-save immédiat (méthode ChatGPT)
            const photoPreview = document.getElementById("photoPreview");
            const photoInput = document.getElementById("photoInput");

            // Clic sur l'image ou overlay ouvre le picker
            photoPreview.addEventListener("click", () => photoInput.click());
            document.querySelector(".group .cursor-pointer").addEventListener("click", () => photoInput.click());

            photoInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        photoPreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);

                    // Auto-submit pour sauvegarde immédiate de la photo
                    setTimeout(() => form.submit(), 500);
                }
            });

            // Édition globale
            editProfileBtn.addEventListener("click", function() {
                if (!isEditing) {
                    isEditing = true;
                    toggleInputs(true);
                    this.innerHTML =
                        '<span class="material-symbols-outlined">save</span><span>Sauvegarder</span>';
                } else {
                    form.submit();
                }
            });

            function toggleInputs(enable) {
                const inputs = form.querySelectorAll("input[readonly]");
                inputs.forEach(input => {
                    if (enable) {
                        input.removeAttribute("readonly");
                        input.classList.add("edit-mode");
                    } else {
                        input.setAttribute("readonly", true);
                        input.classList.remove("edit-mode");
                    }
                });

                const selects = form.querySelectorAll("select");
                selects.forEach(select => {
                    if (enable) {
                        select.classList.remove("select-readonly");
                    } else {
                        select.classList.add("select-readonly");
                    }
                });
            }

            // Switches
            const switches = document.querySelectorAll(".custom-switch");
            switches.forEach(switchEl => {
                switchEl.addEventListener("click", function() {
                    this.classList.toggle("active");
                });
            });

            // Suppression tags (pour plus tard)
            const skillTags = document.querySelectorAll(".skill-tag");
            skillTags.forEach(tag => {
                tag.addEventListener("click", function() {
                    if (isEditing) {
                        this.remove();
                    }
                });
            });
        });
    </script>
@endsection
