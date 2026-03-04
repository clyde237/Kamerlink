@extends('entreprise.layouts.app')
@section('title', 'Offres Entreprise')
@section('content')
    <main class="pl-3 py-5 mr-0">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Offres D'emplois</h1>
                <p class="text-gray-600 mt-1">Gérez toutes vos offres d'emploi et suivez les candidatures</p>
            </div>
            <button id="openOfferModal"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-primary/90 transition-colors flex items-center !rounded-button whitespace-nowrap">
                <div class="w-5 h-5 flex items-center justify-center mr-2">
                    <i class="ri-add-line">
                        <span class="material-symbols-outlined">
                            add
                        </span>
                    </i>
                </div>
                Créer une nouvelle offre
            </button>
        </div>
        <div class="grid grid-cols-4 gap-6 mb-8">
            <!-- Stats statiques -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Offres Actives</div>
                        <div class="text-2xl font-bold text-gray-800">8</div>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="ri-briefcase-line text-green-600 text-xl">
                            <span class="material-symbols-outlined">
                                business_center
                            </span>
                        </i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Offres Fermées</div>
                        <div class="text-2xl font-bold text-gray-800">4</div>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="ri-briefcase-fill text-gray-600 text-xl">
                            <span class="material-symbols-outlined">
                                business_center
                            </span>
                        </i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Total Candidatures</div>
                        <div class="text-2xl font-bold text-gray-800">156</div>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="ri-file-user-line text-blue-600 text-xl">
                            <span class="material-symbols-outlined">
                                3p
                            </span>
                        </i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Moyenne par Offre</div>
                        <div class="text-2xl font-bold text-gray-800">19.5</div>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#9333ea">
                            <path d="M640-160v-280h160v280H640Zm-240 0v-640h160v640H400Zm-240 0v-440h160v440H160Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <!-- Filtres et bar d'action -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            {{-- <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex bg-gray-100 rounded-lg p-1">
                        <button
                            class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-md transition-colors !rounded-button whitespace-nowrap bg-blue-600"
                            data-filter="all">Toutes</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-filter="open">Ouvertes</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-filter="closed">Fermées</button>
                    </div>
                    <div class="relative">


                        <button data-sort
                            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg
                                text-gray-700 hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center mr-2">
                                <span class="material-symbols-outlined">filter_list</span>
                            </div>
                            <span>Trier par Date ↓</span>
                            <div class="w-4 h-4 flex items-center justify-center ml-2">
                                <span class="material-symbols-outlined">keyboard_arrow_down</span>
                            </div>
                        </button>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500" id="totalOffres">0 offres au total</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">Afficher :</span>
                        <select class="border border-gray-300 rounded px-3 py-1 text-sm pr-8">
                            <option>10 par page</option>
                            <option>20 par page</option>
                            <option>50 par page</option>
                        </select>
                    </div>
                </div>
            </div> --}}

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">

                    {{-- Boutons filtre statut --}}
                    <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                        <button
                            class="filtre-offre px-4 py-2 text-sm font-medium rounded-md transition-all
                       bg-blue-600 text-white"
                            data-filter="all">Toutes</button>
                        <button
                            class="filtre-offre px-4 py-2 text-sm font-medium rounded-md transition-all
                       text-gray-600 hover:text-gray-800"
                            data-filter="open">Ouvertes</button>
                        <button
                            class="filtre-offre px-4 py-2 text-sm font-medium rounded-md transition-all
                       text-gray-600 hover:text-gray-800"
                            data-filter="closed">Fermées</button>
                    </div>

                    {{-- Bouton tri date --}}
                    <button id="sortDateBtn"
                        class="flex items-center px-4 py-2 border border-gray-300 rounded-lg
                   text-gray-700 hover:bg-gray-50 transition-colors text-sm">
                        <span class="material-symbols-outlined text-base mr-1">filter_list</span>
                        <span id="sortLabel">Trier par Date ↓</span>
                    </button>
                </div>

                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500" id="totalOffres">0 offres au total</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">Afficher :</span>
                        <select class="border border-gray-300 rounded px-3 py-1 text-sm">
                            <option>10 par page</option>
                            <option>20 par page</option>
                            <option>50 par page</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre
                                du Poste</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Département</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                                Publication</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Candidatures</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody id="offersTableBody" class="bg-white divide-y divide-gray-200">
                        {{-- Lignes chargées dynamiquement en JS --}}
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-500">
                    Affichage de 1 à <span id="currentPageCount">0</span> sur <span id="totalCount">0</span> offres
                </div>
                <div class="flex items-center space-x-2">
                    <button
                        class="px-3 py-2 border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed !rounded-button whitespace-nowrap"
                        disabled>
                        <div class="w-4 h-4 flex items-center justify-center">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </div>
                    </button>
                    <button
                        class="px-3 py-2 bg-[#00bcd4] text-white rounded-[8px] !rounded-button whitespace-nowrap">1</button>
                    <button
                        class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 !rounded-button whitespace-nowrap">2</button>
                    <button
                        class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 !rounded-button whitespace-nowrap">
                        <div class="w-4 h-4 flex justify-center items-center">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </main>

    {{-- Modal Création/Modification --}}
    <div id="offerModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl p-6 overflow-auto relative">
            <!-- Close -->
            <button id="closeModal"
                class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 text-2xl leading-none">✕</button>
            <!-- Header -->
            <div class="mb-4">
                <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Publier une offre</h2>
            </div>
            <!-- Progress bar (cachée en mode édition) -->
            <div id="progressContainer" class="mb-6">
                <div class="relative h-2 bg-gray-200 rounded-full">
                    <div id="progressFill" class="absolute left-0 top-0 h-full bg-blue-600 rounded-full transition-all"
                        style="width:0%;"></div>
                </div>
                <div class="mt-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center bg-blue-600 text-white font-semibold"
                            data-step="0">1</div>
                        <div class="text-sm text-gray-700">Informations générales</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold"
                            data-step="1">2</div>
                        <div class="text-sm text-gray-700 text-center">Description du poste</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold"
                            data-step="2">3</div>
                        <div class="text-sm text-gray-700">Publication</div>
                    </div>
                </div>
            </div>
            <!-- Toggle Offre / Stage -->
            <div class="mb-6">
                <div class="inline-flex bg-gray-100 p-1 rounded-lg">
                    <button type="button" id="tab-offre"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white">Offre d'emploi</button>
                    <button type="button" id="tab-stage"
                        class="px-4 py-2 text-sm font-medium rounded-lg text-gray-600">Stage</button>
                </div>
            </div>

            <form id="offerForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="methodInput" value="POST">
                <input type="hidden" name="id" id="offerIdInput">
                <!-- STEP 1: DETAILS -->
                <div class="form-step" data-step="0">
                    <h3 class="text-lg font-semibold mb-4">Détails du poste</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Intitulé du poste *</label>
                            <input id="title" name="title" type="text" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2"
                                placeholder="Développeur Full Stack Senior">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type de contrat *</label>
                            <div class="mt-2 space-y-2">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="contract_type" value="CDI" class="contract-radio"
                                        checked>
                                    <span>CDI</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="contract_type" value="CDD" class="contract-radio">
                                    <span>CDD</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="contract_type" value="Stage" class="contract-radio">
                                    <span>Stage</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="contract_type" value="Indépendant"
                                        class="contract-radio">
                                    <span>Indépendant</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date de début</label>
                            <input name="start_date" type="date"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rémunération</label>
                            <input name="salary" type="text" placeholder="45 000 - 55 000 €/an"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Niveau d'études requis</label>
                            <select name="education_level"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                                <option>Bac +3 (Licence)</option>
                                <option>Bac +5 (Master/Ingénieur)</option>
                                <option>Doctorat</option>
                                <option>Sans diplôme</option>
                            </select>
                        </div>
                        <!-- Département -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Département</label>
                            <select id="departementSelect" name="departement"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                                <option value="">Choisir un département</option>
                                <option value="Informatique">Informatique</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Finance">Finance</option>
                                <option value="Ressources Humaines">Ressources Humaines</option>
                                <option value="Design">Design</option>
                                <option value="Stratégie">Stratégie</option>
                                <option value="Ventes">Ventes</option>
                                <option value="Autre">Autre</option>
                            </select>
                            <div id="departementCustomField" class="mt-2 hidden">
                                <input id="departementCustom" name="departement_custom" type="text"
                                    placeholder="Décrivez votre département"
                                    class="block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                            </div>
                        </div>
                        <!-- Ville -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Ville</label>
                            <select name="ville"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                                <option value="">Choisir une ville</option>
                                <option value="Yaoundé">Yaoundé</option>
                                <option value="Douala">Douala</option>
                                <option value="Garoua">Garoua</option>
                                <option value="Bamenda">Bamenda</option>
                                <option value="Bafoussam">Bafoussam</option>
                                <option value="Maroua">Maroua</option>
                                <option value="Ngaoundéré">Ngaoundéré</option>
                                <option value="Bertoua">Bertoua</option>
                                <option value="Ebolowa">Ebolowa</option>
                                <option value="Kumba">Kumba</option>
                                <option value="Limbe">Limbe</option>
                                <option value="Nkongsamba">Nkongsamba</option>
                                <option value="Buea">Buea</option>
                                <option value="Mbouda">Mbouda</option>
                                <option value="Foumban">Foumban</option>
                                <option value="Nkoteng">Nkoteng</option>
                                <option value="Mbalmayo">Mbalmayo</option>
                                <option value="Bafia">Bafia</option>
                                <option value="Sangmélima">Sangmélima</option>
                                <option value="Eséka">Eséka</option>
                                <option value="Obala">Obala</option>
                                <option value="Messa">Messa</option>
                                <option value="Sa'a">Sa'a</option>
                                <option value="Monatéle">Monatéle</option>
                                <option value="Edéa">Edéa</option>
                                <option value="Loum">Loum</option>
                                <option value="Melong">Melong</option>
                                <option value="Manjo">Manjo</option>
                                <option value="Mbanga">Mbanga</option>
                                <option value="Penja">Penja</option>
                                <option value="Bonabéri">Bonabéri</option>
                                <option value="Deido">Deido</option>
                                <option value="Akwa">Akwa</option>
                                <option value="Bonapriso">Bonapriso</option>
                                <option value="Makepe">Makepe</option>
                                <option value="New Bell">New Bell</option>
                                <option value="Bonaléa">Bonaléa</option>
                                <option value="Dizangué">Dizangué</option>
                                <option value="Kribi">Kribi</option>
                                <option value="Lolodorf">Lolodorf</option>
                                <option value="Campo">Campo</option>
                                <option value="Union">Union</option>
                                <option value="Ndom">Ndom</option>
                                <option value="Muyuka">Muyuka</option>
                                <option value="Tiko">Tiko</option>
                                <option value="Mutengene">Mutengene</option>
                                <option value="Idenau">Idenau</option>
                                <option value="Ekona">Ekona</option>
                                <option value="Penabe">Penabe</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <!-- DURATION -->
                        <div id="durationField" class="md:col-span-2 hidden">
                            <label class="block text-sm font-medium text-gray-700">Durée du stage</label>
                            <input name="duration" type="text" placeholder="ex : 6 mois"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">
                        </div>
                    </div>
                </div>
                <!-- STEP 2: DESCRIPTION -->
                <div class="form-step hidden" data-step="1">
                    <h3 class="text-lg font-semibold mb-4">Description du poste</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description générale *</label>
                            <textarea id="description" name="description" rows="6" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2" placeholder="Décrivez le poste..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Missions principales</label>
                            <div id="missionsContainer" class="space-y-2 mt-2">
                                <div class="flex gap-2 items-start mission-row">
                                    <input type="checkbox" class="custom-checkbox mt-2 hidden" aria-hidden="true">
                                    <input name="missions[]" type="text" class="flex-1 px-3 py-2 border rounded-lg"
                                        placeholder="Ex: Développement d'applications web">
                                    <button type="button"
                                        class="remove-mission text-red-600 px-3 py-1 rounded">Supprimer</button>
                                </div>
                            </div>
                            <div class="mt-2">
                                <button id="addMissionBtn" type="button" class="text-blue-600 font-medium">+ Ajouter une
                                    mission</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Compétences requises</label>
                            <div id="skillsContainer" class="flex flex-wrap gap-2 mt-2"></div>
                            <div class="mt-2 flex gap-2">
                                <input id="skillInput" type="text" placeholder="Tapez une compétence"
                                    class="flex-1 px-3 py-2 border rounded-lg">
                                <button id="addSkillBtn" type="button"
                                    class="px-3 py-2 bg-blue-600 text-white rounded-lg">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- STEP 3: PUBLICATION -->
                <div class="form-step hidden" data-step="2">
                    <h3 class="text-lg font-semibold mb-4">Publication</h3>
                    <div id="summaryBox" class="border rounded-lg p-4 bg-gray-50 text-sm text-gray-700">
                        <p class="text-gray-500">Aperçu de votre offre — cliquez sur « Publier l’offre » pour enregistrer.
                        </p>
                    </div>
                </div>
                <!-- NAV -->
                <div class="mt-6 flex items-center justify-between">
                    <button type="button" class="prev hidden px-4 py-2 rounded-lg border border-gray-300 text-gray-700">←
                        Précédent</button>
                    <div class="flex items-center gap-3">
                        <button type="button" class="next px-4 py-2 rounded-lg bg-blue-600 text-white">Suivant →</button>
                        <button type="submit" class="submit hidden px-4 py-2 rounded-lg bg-green-600 text-white">Publier
                            l’offre</button>
                    </div>
                </div>
            </form>
            <div id="toast" class="hidden fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow"></div>
        </div>
    </div>

    {{-- NOUVEAU: Modal Détails (lecture seule) --}}
    <div id="detailsModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div
            class="bg-white rounded-2xl shadow-xl w-full max-w-4xl p-6 overflow-auto relative max-h-[90vh] overflow-y-auto">
            <button id="closeDetailsModal"
                class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 text-2xl leading-none">✕</button>
            <div class="mb-4">
                <h2 class="text-2xl font-bold text-gray-800">Détails de l'offre</h2>
            </div>
            <div id="detailsContent" class="space-y-4 text-sm text-gray-700">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>

    {{-- Styles --}}
    <style>
        .custom-checkbox {
            appearance: none;
            width: 1rem;
            height: 1rem;
            border: 2px solid #D1D5DB;
            border-radius: 0.25rem;
            display: inline-block;
            vertical-align: middle;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #EFF6FF;
            color: #1E40AF;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.875rem;
        }

        .tag .remove-tag {
            display: inline-flex;
            width: 1rem;
            height: 1rem;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: rgba(30, 64, 175, 0.12);
            cursor: pointer;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ── Variables globales ──────────────────────────────── */
            let allOffres = []; // toutes les offres chargées
            let filtreActif = 'all'; // filtre statut : all / open / closed
            let triActif = 'date_desc'; // tri par défaut

            /* ── Éléments DOM ────────────────────────────────────── */
            const modal = document.getElementById('offerModal');
            const detailsModal = document.getElementById('detailsModal');
            const closeModal = document.getElementById('closeModal');
            const closeDetailsModal = document.getElementById('closeDetailsModal');
            const openBtn = document.getElementById('openOfferModal');
            const modalTitle = document.getElementById('modalTitle');
            const progressContainer = document.getElementById('progressContainer');
            const steps = Array.from(document.querySelectorAll('.form-step'));
            const stepIndicators = Array.from(document.querySelectorAll('.step-indicator'));
            const progressFill = document.getElementById('progressFill');
            const nextBtn = document.querySelector('.next');
            const prevBtn = document.querySelector('.prev');
            const submitBtn = document.querySelector('.submit');
            const methodInput = document.getElementById('methodInput');
            const offerIdInput = document.getElementById('offerIdInput');
            const addMissionBtn = document.getElementById('addMissionBtn');
            const missionsContainer = document.getElementById('missionsContainer');
            const addSkillBtn = document.getElementById('addSkillBtn');
            const skillsContainer = document.getElementById('skillsContainer');
            const skillInput = document.getElementById('skillInput');
            const tabOffre = document.getElementById('tab-offre');
            const tabStage = document.getElementById('tab-stage');
            const durationField = document.getElementById('durationField');
            const contractRadios = document.querySelectorAll('.contract-radio');
            const summaryBox = document.getElementById('summaryBox');
            const detailsContent = document.getElementById('detailsContent');
            const form = document.getElementById('offerForm');
            const tbody = document.getElementById('offersTableBody');
            const totalOffresSpan = document.getElementById('totalOffres');
            const currentPageCount = document.getElementById('currentPageCount');
            const totalCount = document.getElementById('totalCount');
            const departementSelect = document.getElementById('departementSelect');
            const departementCustomField = document.getElementById('departementCustomField');
            const departementCustom = document.getElementById('departementCustom');
            let currentStep = 0;
            let isEditMode = false;
            let editId = null;

            /* ══════════════════════════════════════════════════════
               FILTRES & TRI
            ══════════════════════════════════════════════════════ */

            // Boutons filtres statut
            document.querySelectorAll('[data-filter]').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Style actif
                    document.querySelectorAll('[data-filter]').forEach(b => {
                        b.classList.remove('text-white', 'bg-blue-600');
                        b.classList.add('text-gray-600');
                    });
                    this.classList.add('text-white', 'bg-blue-600');
                    this.classList.remove('text-gray-600');

                    filtreActif = this.dataset.filter;
                    afficherOffres();
                });
            });

            // Bouton tri par date
            document.querySelector('[data-sort]')?.addEventListener('click', function() {
                triActif = triActif === 'date_desc' ? 'date_asc' : 'date_desc';
                this.querySelector('span:first-child').textContent =
                    triActif === 'date_desc' ? 'Trier par Date ↓' : 'Trier par Date ↑';
                afficherOffres();
            });

            /* ── Fonction principale d'affichage avec filtre + tri ── */
            function afficherOffres() {
                let offres = [...allOffres];

                // 1. Filtre statut
                if (filtreActif === 'open') {
                    offres = offres.filter(o => o.status === 'published');
                } else if (filtreActif === 'closed') {
                    offres = offres.filter(o => o.status !== 'published');
                }

                // 2. Tri par date
                offres.sort((a, b) => {
                    const dateA = new Date(a.created_at);
                    const dateB = new Date(b.created_at);
                    return triActif === 'date_desc' ? dateB - dateA : dateA - dateB;
                });

                // 3. Afficher
                tbody.innerHTML = '';

                if (offres.length === 0) {
                    tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-10 text-gray-400">
                        <div class="flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-4xl text-gray-200">search_off</span>
                            <p class="text-sm">Aucune offre trouvée pour ce filtre</p>
                        </div>
                    </td>
                </tr>`;
                } else {
                    offres.forEach(offre => tbody.appendChild(createTableRow(offre)));
                    attachTableListeners();
                }

                // 4. Mettre à jour les compteurs
                totalOffresSpan.textContent = `${offres.length} offre(s) affichée(s)`;
                currentPageCount.textContent = offres.length;
                totalCount.textContent = allOffres.length;
            }

            /* ══════════════════════════════════════════════════════
               CHARGEMENT OFFRES
            ══════════════════════════════════════════════════════ */
            function loadOffres() {
                tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-10 text-gray-400">
                    <span class="material-symbols-outlined animate-spin text-3xl text-blue-400">
                        progress_activity
                    </span>
                </td>
            </tr>`;

                fetch("{{ route('offres.index') }}", {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(r => r.json())
                    .then(offres => {
                        allOffres = offres;

                        // Stats dynamiques
                        const activeOffers = offres.filter(o => o.status === 'published').length;
                        const closedOffers = offres.length - activeOffers;
                        const totalCandidatures = offres.reduce((s, o) => s + (o.candidatures_count || 0), 0);
                        const moyenne = offres.length > 0 ?
                            (totalCandidatures / offres.length).toFixed(1) : '0';

                        const statsCards = document.querySelectorAll('.grid.grid-cols-4 > div');
                        if (statsCards.length === 4) {
                            statsCards[0].querySelector('.text-2xl').textContent = activeOffers;
                            statsCards[1].querySelector('.text-2xl').textContent = closedOffers;
                            statsCards[2].querySelector('.text-2xl').textContent = totalCandidatures;
                            statsCards[3].querySelector('.text-2xl').textContent = moyenne;
                        }

                        afficherOffres();
                    })
                    .catch(() => {
                        tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-6 text-red-400 text-sm">
                        Erreur de chargement. Réessayez.
                    </td>
                </tr>`;
                    });
            }

            /* ══════════════════════════════════════════════════════
               MODAL OPEN/CLOSE
            ══════════════════════════════════════════════════════ */
            function openModal(title = 'Publier une offre', hideProgress = false) {
                modalTitle.textContent = title;
                progressContainer.style.display = hideProgress ? 'none' : 'block';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                if (!isEditMode) updateUI();
            }

            function closeModalFn(resetForm = true) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (resetForm) {
                    form.reset();
                    currentStep = 0;
                    isEditMode = false;
                    editId = null;
                    methodInput.value = 'POST';
                    offerIdInput.value = '';
                    setAsStage(false);
                    departementCustomField.classList.add('hidden');
                    skillsContainer.innerHTML = '';
                    missionsContainer.innerHTML = createMissionRow().outerHTML;
                    progressContainer.style.display = 'block';
                    updateUI();
                }
            }

            openBtn.addEventListener('click', () => openModal());
            closeModal.addEventListener('click', () => closeModalFn());
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModalFn();
            });

            /* ── Détails Modal ── */
            function openDetailsModal() {
                detailsModal.classList.remove('hidden');
                detailsModal.classList.add('flex');
            }

            function closeDetailsFn() {
                detailsModal.classList.add('hidden');
                detailsModal.classList.remove('flex');
                detailsContent.innerHTML = '';
            }
            closeDetailsModal.addEventListener('click', closeDetailsFn);
            detailsModal.addEventListener('click', e => {
                if (e.target === detailsModal) closeDetailsFn();
            });

            /* ══════════════════════════════════════════════════════
               PROGRESS & STEPS
            ══════════════════════════════════════════════════════ */
            function updateProgress() {
                const pct = (currentStep / (steps.length - 1)) * 100;
                progressFill.style.width = pct + '%';
                stepIndicators.forEach((el, i) => {
                    el.classList.toggle('bg-blue-600', i <= currentStep);
                    el.classList.toggle('text-white', i <= currentStep);
                    el.classList.toggle('bg-gray-200', i > currentStep);
                    el.classList.toggle('text-gray-600', i > currentStep);
                });
            }

            function showStep(index) {
                steps.forEach((s, i) => s.classList.toggle('hidden', i !== index));
                prevBtn.classList.toggle('hidden', index === 0);
                nextBtn.classList.toggle('hidden', index === steps.length - 1);
                submitBtn.classList.toggle('hidden', index !== steps.length - 1);
                updateProgress();
                if (index === 2) populateSummary();
            }

            function updateUI() {
                showStep(currentStep);
            }

            nextBtn.addEventListener('click', function() {
                if (currentStep === 0 && !document.getElementById('title').value.trim()) {
                    alert('Veuillez saisir l\'intitulé du poste.');
                    return;
                }
                if (currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
            prevBtn.addEventListener('click', function() {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
            stepIndicators.forEach(ind => {
                ind.style.cursor = 'pointer';
                ind.addEventListener('click', function() {
                    currentStep = Number(this.dataset.step);
                    showStep(currentStep);
                });
            });

            /* ══════════════════════════════════════════════════════
               DÉPARTEMENT
            ══════════════════════════════════════════════════════ */
            departementSelect.addEventListener('change', function() {
                const isAutre = this.value === 'Autre';
                departementCustomField.classList.toggle('hidden', !isAutre);
                if (isAutre) departementCustom.focus();
                else departementCustom.value = '';
            });

            /* ══════════════════════════════════════════════════════
               MISSIONS
            ══════════════════════════════════════════════════════ */
            function createMissionRow(value = '') {
                const wrapper = document.createElement('div');
                wrapper.className = 'flex gap-2 items-start mission-row';
                const input = document.createElement('input');
                input.name = 'missions[]';
                input.type = 'text';
                input.className = 'flex-1 px-3 py-2 border rounded-lg';
                input.placeholder = 'Ex: Développement d\'applications web';
                input.value = value;
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-mission text-red-600 px-3 py-1 rounded';
                removeBtn.textContent = 'Supprimer';
                removeBtn.addEventListener('click', () => wrapper.remove());
                wrapper.appendChild(input);
                wrapper.appendChild(removeBtn);
                return wrapper;
            }
            addMissionBtn.addEventListener('click', function() {
                const row = createMissionRow();
                missionsContainer.appendChild(row);
                row.querySelector('input').focus();
            });
            missionsContainer.addEventListener('click', e => {
                if (e.target.classList.contains('remove-mission'))
                    e.target.closest('.mission-row').remove();
            });

            /* ══════════════════════════════════════════════════════
               SKILLS
            ══════════════════════════════════════════════════════ */
            function createSkillTag(skillText, removable = true) {
                const tag = document.createElement('span');
                tag.className = 'tag';
                const spanText = document.createElement('span');
                spanText.textContent = skillText;
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'skills[]';
                hidden.value = skillText;
                if (removable) {
                    const remove = document.createElement('span');
                    remove.className = 'remove-tag ml-2';
                    remove.innerHTML = '✕';
                    remove.addEventListener('click', () => tag.remove());
                    tag.appendChild(remove);
                }
                tag.appendChild(spanText);
                tag.appendChild(hidden);
                return tag;
            }
            addSkillBtn.addEventListener('click', function() {
                const v = skillInput.value.trim();
                if (!v) return;
                const exists = Array.from(skillsContainer.querySelectorAll('input[name="skills[]"]'))
                    .some(i => i.value.toLowerCase() === v.toLowerCase());
                if (!exists) skillsContainer.appendChild(createSkillTag(v));
                skillInput.value = '';
                skillInput.focus();
            });
            skillInput.addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addSkillBtn.click();
                }
            });

            /* ══════════════════════════════════════════════════════
               TOGGLE OFFRE / STAGE
            ══════════════════════════════════════════════════════ */
            function setAsStage(isStage) {
                tabStage.classList.toggle('bg-blue-600', isStage);
                tabStage.classList.toggle('text-white', isStage);
                tabStage.classList.toggle('text-gray-600', !isStage);
                tabOffre.classList.toggle('bg-blue-600', !isStage);
                tabOffre.classList.toggle('text-white', !isStage);
                tabOffre.classList.toggle('text-gray-600', isStage);
                durationField.classList.toggle('hidden', !isStage);
                contractRadios.forEach(r => {
                    r.checked = isStage ? r.value === 'Stage' : r.value === 'CDI';
                });
            }
            tabOffre.addEventListener('click', () => setAsStage(false));
            tabStage.addEventListener('click', () => setAsStage(true));
            contractRadios.forEach(r => r.addEventListener('change', function() {
                setAsStage(this.value === 'Stage');
            }));

            /* ══════════════════════════════════════════════════════
               SUMMARY (étape 3)
            ══════════════════════════════════════════════════════ */
            function populateSummary() {
                const title = document.getElementById('title')?.value.trim() || '';
                const contract = Array.from(contractRadios).find(r => r.checked)?.value || '';
                const start = form.querySelector('input[name="start_date"]')?.value || '';
                const salary = form.querySelector('input[name="salary"]')?.value || '';
                const education = form.querySelector('select[name="education_level"]')?.value || '';
                const departement = departementCustom.value.trim() || departementSelect.value || '';
                const ville = form.querySelector('select[name="ville"]')?.value || '';
                const desc = document.getElementById('description')?.value.trim() || '';
                const missions = Array.from(document.querySelectorAll('input[name="missions[]"]'))
                    .map(i => i.value).filter(Boolean);
                const skills = Array.from(document.querySelectorAll('input[name="skills[]"]'))
                    .map(i => i.value).filter(Boolean);

                let html = `<div class="mb-2"><strong>Titre :</strong> ${escapeHtml(title)}</div>`;
                html += `<div class="mb-2"><strong>Type :</strong> ${escapeHtml(contract)}</div>`;
                if (departement) html +=
                    `<div class="mb-2"><strong>Département :</strong> ${escapeHtml(departement)}</div>`;
                if (ville) html += `<div class="mb-2"><strong>Ville :</strong> ${escapeHtml(ville)}</div>`;
                if (!durationField.classList.contains('hidden')) {
                    const dur = form.querySelector('input[name="duration"]').value || '';
                    html += `<div class="mb-2"><strong>Durée (stage) :</strong> ${escapeHtml(dur)}</div>`;
                }
                if (start) html += `<div class="mb-2"><strong>Date début :</strong> ${escapeHtml(start)}</div>`;
                if (salary) html += `<div class="mb-2"><strong>Rémunération :</strong> ${escapeHtml(salary)}</div>`;
                if (education) html += `<div class="mb-2"><strong>Niveau :</strong> ${escapeHtml(education)}</div>`;
                if (desc) html +=
                    `<div class="mb-2"><strong>Description :</strong><div class="mt-1">${escapeHtml(desc)}</div></div>`;
                if (missions.length) {
                    html += `<div class="mb-2"><strong>Missions :</strong><ul class="list-disc ml-6">` +
                        missions.map(m => `<li>${escapeHtml(m)}</li>`).join('') + `</ul></div>`;
                }
                if (skills.length) {
                    html += `<div><strong>Compétences :</strong> ` +
                        skills.map(s =>
                            `<span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded mr-1">${escapeHtml(s)}</span>`
                        ).join('') +
                        `</div>`;
                }
                summaryBox.innerHTML = html;
            }

            /* ══════════════════════════════════════════════════════
               TABLE ROW
            ══════════════════════════════════════════════════════ */
            function createTableRow(offre) {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                tr.dataset.offreId = offre.id;

                const statutClass = offre.status === 'published' ?
                    'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
                const statutText = offre.status === 'published' ? 'Ouverte' : 'Fermée';
                const datePub = new Date(offre.created_at).toLocaleDateString('fr-FR', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="font-medium text-gray-900">${escapeHtml(offre.title)}</div>
                <div class="text-sm text-gray-500">${escapeHtml(offre.contract_type)} • ${escapeHtml(offre.ville || 'Non spécifiée')}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${escapeHtml(offre.departement || 'Non spécifié')}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${datePub}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="${statutClass} text-xs font-medium px-3 py-1 rounded-full">${statutText}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm font-medium text-gray-700">${offre.candidatures_count || 0}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center space-x-2">
                    <button class="details-btn text-blue-600 hover:text-blue-800 text-sm font-medium" data-id="${offre.id}">Détails</button>
                    <button class="edit-btn text-gray-600 hover:text-gray-800 text-sm font-medium" data-id="${offre.id}">Modifier</button>
                    <button class="delete-btn text-red-600 hover:text-red-800 text-sm font-medium" data-id="${offre.id}">Supprimer</button>
                </div>
            </td>
        `;
                return tr;
            }

            /* ══════════════════════════════════════════════════════
               LISTENERS BOUTONS TABLE
            ══════════════════════════════════════════════════════ */
            function attachTableListeners() {
                document.querySelectorAll('.details-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        loadOffreForDetails(this.dataset.id);
                    });
                });
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        loadOffreForEdit(this.dataset.id);
                    });
                });
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.dataset.id;
                        if (confirm('Êtes-vous sûr de vouloir supprimer cette offre ?'))
                            deleteOffre(id);
                    });
                });
            }

            /* ══════════════════════════════════════════════════════
               DÉTAILS
            ══════════════════════════════════════════════════════ */
            function loadOffreForDetails(id) {
                fetch(`{{ url('offres') }}/${id}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(r => r.json())
                    .then(offre => {
                        let html = `<div class="grid grid-cols-1 md:grid-cols-2 gap-4">`;
                        html += `<div><strong>Titre :</strong> ${escapeHtml(offre.title)}</div>`;
                        html += `<div><strong>Type :</strong> ${escapeHtml(offre.contract_type)}</div>`;
                        html +=
                            `<div><strong>Département :</strong> ${escapeHtml(offre.departement || 'Non spécifié')}</div>`;
                        html +=
                            `<div><strong>Ville :</strong> ${escapeHtml(offre.ville || 'Non spécifiée')}</div>`;
                        if (offre.duration) html +=
                            `<div><strong>Durée :</strong> ${escapeHtml(offre.duration)}</div>`;
                        if (offre.start_date) html +=
                            `<div><strong>Date début :</strong> ${new Date(offre.start_date).toLocaleDateString('fr-FR')}</div>`;
                        if (offre.salary) html +=
                            `<div><strong>Rémunération :</strong> ${escapeHtml(offre.salary)}</div>`;
                        if (offre.education_level) html +=
                            `<div><strong>Niveau :</strong> ${escapeHtml(offre.education_level)}</div>`;
                        html += `</div>`;
                        html +=
                            `<div class="mt-4"><strong>Description :</strong><p class="mt-1">${escapeHtml(offre.description)}</p></div>`;
                        if (offre.missions?.length) {
                            html += `<div class="mt-4"><strong>Missions :</strong><ul class="list-disc ml-6">` +
                                offre.missions.map(m => `<li>${escapeHtml(m)}</li>`).join('') + `</ul></div>`;
                        }
                        if (offre.skills?.length) {
                            html +=
                                `<div class="mt-4"><strong>Compétences :</strong><div class="flex flex-wrap gap-2 mt-1">` +
                                offre.skills.map(s =>
                                    `<span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded">${escapeHtml(s)}</span>`
                                ).join('') +
                                `</div></div>`;
                        }
                        detailsContent.innerHTML = html;
                        openDetailsModal();
                    })
                    .catch(() => alert('Erreur lors du chargement des détails'));
            }

            /* ══════════════════════════════════════════════════════
               ÉDITION
            ══════════════════════════════════════════════════════ */
            function loadOffreForEdit(id) {
                fetch(`{{ url('offres') }}/${id}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(r => r.json())
                    .then(offre => {
                        document.getElementById('title').value = offre.title;
                        const radioEl = document.querySelector(
                            `input[name="contract_type"][value="${offre.contract_type}"]`);
                        if (radioEl) radioEl.checked = true;
                        if (offre.start_date) form.querySelector('input[name="start_date"]').value = offre
                            .start_date;
                        if (offre.salary) form.querySelector('input[name="salary"]').value = offre.salary;
                        form.querySelector('select[name="education_level"]').value = offre.education_level ||
                            '';

                        const knownDepts = ['Informatique', 'Marketing', 'Finance', 'Ressources Humaines',
                            'Design', 'Stratégie', 'Ventes'
                        ];
                        if (offre.departement && !knownDepts.includes(offre.departement)) {
                            departementSelect.value = 'Autre';
                            departementCustom.value = offre.departement;
                            departementCustomField.classList.remove('hidden');
                        } else {
                            departementSelect.value = offre.departement || '';
                        }

                        form.querySelector('select[name="ville"]').value = offre.ville || '';
                        if (offre.duration) {
                            form.querySelector('input[name="duration"]').value = offre.duration;
                            setAsStage(true);
                        }
                        document.getElementById('description').value = offre.description || '';

                        missionsContainer.innerHTML = '';
                        (offre.missions?.length ? offre.missions : ['']).forEach(m => {
                            missionsContainer.appendChild(createMissionRow(m));
                        });

                        skillsContainer.innerHTML = '';
                        offre.skills?.forEach(s => skillsContainer.appendChild(createSkillTag(s, true)));

                        isEditMode = true;
                        editId = id;
                        methodInput.value = 'PUT';
                        offerIdInput.value = id;

                        openModal('Modifier l\'offre', true);
                        currentStep = 0;
                        showStep(0);
                    })
                    .catch(() => alert('Erreur lors du chargement pour édition'));
            }

            /* ══════════════════════════════════════════════════════
               SUPPRESSION
            ══════════════════════════════════════════════════════ */
            function deleteOffre(id) {
                fetch(`{{ url('offres') }}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(result => {
                        if (result.success) {
                            showToast(result.message, 'bg-green-600');
                            // Supprimer de allOffres et réafficher
                            allOffres = allOffres.filter(o => o.id != id);
                            afficherOffres();
                        } else {
                            alert('Erreur lors de la suppression');
                        }
                    })
                    .catch(() => alert('Une erreur est survenue'));
            }

            /* ══════════════════════════════════════════════════════
               SOUMISSION FORMULAIRE
            ══════════════════════════════════════════════════════ */
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const title = document.getElementById('title').value.trim();
                const desc = document.getElementById('description').value.trim();
                if (!title || !desc) {
                    alert('Veuillez remplir l\'intitulé et la description.');
                    currentStep = !title ? 0 : 1;
                    showStep(currentStep);
                    return;
                }

                const url = isEditMode ? `{{ url('offres') }}/${editId}` :
                    "{{ route('offres.store') }}";
                const method = isEditMode ? 'PUT' : 'POST';

                try {
                    const response = await fetch(url, {
                        method,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')
                                .value,
                            'Accept': 'application/json'
                        },
                        body: new FormData(form)
                    });
                    const result = await response.json();
                    if (result.success) {
                        showToast(result.message, 'bg-green-600');
                        closeModalFn();
                        loadOffres();
                    } else {
                        alert('Erreur: ' + (result.message || 'Vérifiez les données'));
                    }
                } catch (error) {
                    console.error(error);
                    alert('Une erreur est survenue');
                }
            });

            /* ══════════════════════════════════════════════════════
               HELPERS
            ══════════════════════════════════════════════════════ */
            function showToast(message, bgClass = 'bg-green-600') {
                const toast = document.getElementById('toast');
                toast.textContent = message;
                toast.className = `fixed top-5 right-5 ${bgClass} text-white px-4 py-2 rounded shadow`;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3000);
            }

            function escapeHtml(text) {
                if (!text) return '';
                return String(text).replace(/[&<>"']/g, m => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [m]));
            }

            /* ══════════════════════════════════════════════════════
               INIT
            ══════════════════════════════════════════════════════ */
            updateUI();
            loadOffres();



        });
    </script>

    <script id="filtres-offres">
        // ── Filtres offres ────────────────────────────────────────────
        let triActif = 'date_desc';

        // Boutons filtre statut
        document.querySelectorAll('.filtre-offre').forEach(btn => {
            btn.addEventListener('click', function() {
                // Style actif — border-radius préservé via rounded-md fixe
                document.querySelectorAll('.filtre-offre').forEach(b => {
                    b.classList.remove('bg-blue-600', 'text-white');
                    b.classList.add('text-gray-600');
                });
                this.classList.remove('text-gray-600');
                this.classList.add('bg-blue-600', 'text-white');

                filtreActif = this.dataset.filter;
                afficherOffres();
            });
        });

        // Bouton tri date
        document.getElementById('sortDateBtn')?.addEventListener('click', function() {
            triActif = triActif === 'date_desc' ? 'date_asc' : 'date_desc';
            document.getElementById('sortLabel').textContent =
                triActif === 'date_desc' ? 'Trier par Date ↓' : 'Trier par Date ↑';

            // Style actif sur le bouton tri
            this.classList.toggle('bg-blue-50', true);
            this.classList.toggle('border-blue-300', true);
            this.classList.toggle('text-blue-600', true);

            afficherOffres();
        });
    </script>
@endsection
