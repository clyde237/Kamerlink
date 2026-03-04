@extends('entreprise.layouts.app')

@section('title', 'Dashboard Entreprise')

@section('content')
    <main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-8">

        {{-- ════ CARTES STATS ════ --}}
        <div class="grid grid-cols-5 gap-4 mb-5">

            {{-- Offres actives --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Offres actives</p>
                    <div class="bg-blue-50 p-2 rounded-lg text-blue-500 text-xs">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ str_pad($offresActives, 2, '0', STR_PAD_LEFT) }}</p>
                <p class="text-green-500 text-[10px] font-bold mt-1">
                    ↑ +{{ $nouvellesOffres }} cette semaine
                </p>
            </div>

            {{-- Candidatures --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Candidatures</p>
                    <div class="bg-purple-50 p-2 rounded-lg text-purple-500 text-xs">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $totalCandidatures }}</p>
                <p class="text-gray-400 text-[10px] mt-1">
                    {{ $candidaturesToday }} nouvelles aujourd'hui
                </p>
            </div>

            {{-- Entretiens (= candidatures acceptées) --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Entretiens</p>
                    <div class="text-blue-600 text-2xl">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $entretiens }}</p>
                <p class="text-gray-400 text-[10px] mt-1">
                    {{ $entretiensSeamine > 0 ? '+' . $entretiensSeamine . ' cette semaine' : 'Candidatures acceptées' }}
                </p>
            </div>

            {{-- Messages non lus --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Messages</p>
                    <div class="bg-orange-50 p-2 rounded-lg text-orange-500 text-xs relative">
                        <i class="fa-solid fa-comment"></i>
                        @if ($messagesNonLus > 0)
                            <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                        @endif
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $messagesNonLus }}</p>
                <a href="{{ route('entreprise.chatbox') }}"
                    class="text-blue-600 text-[10px] font-bold mt-1 block">Répondre</a>
            </div>

            {{-- Score RH --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Score RH</p>
                    <div class="bg-gray-50 p-2 rounded-lg text-gray-400 text-xs">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $scoreRH }}%</p>
                <p class="text-green-500 text-[10px] flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                    {{ $scoreRH >= 80 ? 'Excellent' : ($scoreRH >= 60 ? 'Bon' : 'À améliorer') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-9 space-y-8">

                {{-- ════ ANNONCES POPULAIRES ════ --}}
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold text-gray-800">Vos annonces les plus populaires</h2>
                        <div class="flex gap-2">
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </button>
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        @forelse ($offresPopulaires as $offre)
                            @php
                                $colors = ['blue', 'orange', 'red', 'purple', 'green'];
                                $color = $colors[$loop->index % count($colors)];
                                $initiale = strtoupper(substr($offre->title, 0, 1));

                                $publieeIl = $offre->created_at->diffForHumans();

                                // Badge candidatures nouvelles (< 7j)
                                $nouvellesCand = $offre
                                    ->candidatures()
                                    ->where('created_at', '>=', now()->subDays(7))
                                    ->count();
                            @endphp

                            <div class="bg-white p-5 rounded-2xl border border-gray-50 shadow-sm relative">
                                <i class="fa-solid fa-ellipsis-vertical absolute top-5 right-5 text-gray-300"></i>
                                <div class="flex gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 bg-{{ $color }}-50 rounded-xl flex items-center
                                                justify-center text-{{ $color }}-600 font-bold text-xl">
                                        {{ $initiale }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-sm">{{ $offre->title }}</h3>
                                        <p class="text-xs text-gray-400">
                                            {{ $offre->candidatures_count }} candidat(s) inscrits
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-2 mb-4">
                                    @if ($nouvellesCand > 0)
                                        <span class="px-3 py-1 bg-blue-50 text-[10px] rounded text-blue-600 font-bold">
                                            {{ $nouvellesCand }} nouveaux
                                        </span>
                                    @endif
                                    <span class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">
                                        {{ $offre->ville ?? '—' }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center mt-6">
                                    <p class="text-green-500 text-[10px] font-bold">
                                        {{ $publieeIl }}
                                    </p>
                                    <a href="{{ route('entreprise.offres') }}"
                                        class="px-6 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg">
                                        Gérer
                                    </a>
                                </div>
                            </div>

                        @empty
                            <div class="col-span-2 py-12 text-center text-gray-400 italic text-sm">
                                Aucune offre publiée pour le moment
                            </div>
                        @endforelse

                        {{-- Carte "Publier une offre" --}}
                        <a href="{{ route('entreprise.offres') }}"
                            class="bg-white p-5 rounded-2xl border-2 border-dashed border-gray-100
                                   flex flex-col items-center justify-center text-center">
                            <div
                                class="w-10 h-10 bg-blue-50 rounded-full flex items-center
                                        justify-center text-blue-600 mb-2">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-800">Publier une offre</p>
                            <p class="text-[10px] text-gray-400 mb-2">Trouvez le profil idéal rapidement</p>
                            <span class="text-blue-600 text-xs font-bold underline">Créer maintenant</span>
                        </a>
                    </div>
                </div>

                {{-- ════ CANDIDATURES RÉCENTES ════ --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Candidatures récentes</h2>
                        <a href="{{ route('entreprise.candidatures') }}" class="text-blue-600 text-xs font-bold">Voir tous
                            les profils</a>
                    </div>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase border-b pb-4">
                                <th class="pb-4">Candidat / Poste</th>
                                <th class="pb-4">Reçu le</th>
                                <th class="pb-4">Évaluation</th>
                                <th class="pb-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">

                            @forelse ($candidaturesRecentes as $candidature)
                                @php
                                    $badge = match ($candidature->statut) {
                                        'nouveau' => [
                                            'bg' => 'bg-blue-50',
                                            'text' => 'text-blue-600',
                                            'dot' => 'bg-blue-600',
                                            'label' => 'À examiner',
                                        ],
                                        'en-cours' => [
                                            'bg' => 'bg-purple-50',
                                            'text' => 'text-purple-600',
                                            'dot' => 'bg-purple-600',
                                            'label' => 'Entretien programmé',
                                        ],
                                        'accepte' => [
                                            'bg' => 'bg-green-50',
                                            'text' => 'text-green-600',
                                            'dot' => 'bg-green-600',
                                            'label' => 'Accepté',
                                        ],
                                        'refuse' => [
                                            'bg' => 'bg-red-50',
                                            'text' => 'text-red-600',
                                            'dot' => 'bg-red-600',
                                            'label' => 'Refusé',
                                        ],
                                        default => [
                                            'bg' => 'bg-gray-100',
                                            'text' => 'text-gray-600',
                                            'dot' => 'bg-gray-600',
                                            'label' => ucfirst($candidature->statut),
                                        ],
                                    };

                                    $photo = $candidature->candidat?->photo;
                                    $nom = $candidature->candidat?->user?->name ?? '—';
                                    $initiale = strtoupper(substr($nom, 0, 1));

                                    $dateLabel = $candidature->created_at->isToday()
                                        ? "Aujourd'hui"
                                        : ($candidature->created_at->isYesterday()
                                            ? 'Hier'
                                            : $candidature->created_at->translatedFormat('d M Y'));
                                @endphp

                                <tr class="border-b last:border-0">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($photo)
                                                <img src="{{ asset('storage/' . $photo) }}"
                                                    class="w-8 h-8 rounded-full object-cover" alt="">
                                            @else
                                                <div
                                                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center
                                                            justify-center text-[10px] font-bold text-gray-500">
                                                    {{ $initiale }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-bold text-xs">{{ $nom }}</p>
                                                <p class="text-[10px] text-gray-400">
                                                    {{ $candidature->offre?->title ?? '—' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-[10px] text-gray-500">{{ $dateLabel }}</td>
                                    <td class="py-4">
                                        <span
                                            class="px-2 py-1 {{ $badge['bg'] }} {{ $badge['text'] }}
                                                     text-[10px] rounded-full flex items-center gap-1 w-fit">
                                            <span class="w-1 h-1 {{ $badge['dot'] }} rounded-full"></span>
                                            {{ $badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="{{ route('entreprise.candidatures') }}">
                                            <i class="fa-solid fa-chevron-right text-gray-300"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400 italic text-xs">
                                        Aucune candidature reçue pour le moment
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ════ COLONNE DROITE ════ --}}
            <div class="col-span-3 space-y-8">

                {{-- À faire aujourd'hui (statique — fonctionnalité future) --}}
                {{-- <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">À faire aujourd'hui</h2>
                        <span class="text-[10px] text-gray-400">{{ $entretiens }} accepté(s)</span>
                    </div>
                    <div class="space-y-4">
                        @if ($entretiens > 0)
                            <div class="p-3 border rounded-xl flex items-start gap-3 bg-blue-50/30 border-blue-100">
                                <input type="checkbox" class="mt-1 accent-blue-600">
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800">
                                        Contacter les candidats acceptés
                                    </p>
                                    <div class="w-full bg-gray-200 h-1 rounded-full mt-1 overflow-hidden">
                                        <div class="bg-blue-600 h-1 rounded-full"
                                             style="width: {{ min(100, ($entretiens * 10)) }}%"></div>
                                    </div>
                                    <p class="text-[9px] text-gray-400 mt-1">
                                        {{ $entretiens }} candidat(s) en attente de contact
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if ($messagesNonLus > 0)
                            <div class="p-3 border rounded-xl flex items-start gap-3 border-gray-50">
                                <input type="checkbox" class="mt-1">
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800">
                                        Répondre aux messages
                                    </p>
                                    <p class="text-[9px] text-gray-400 mt-1">
                                        {{ $messagesNonLus }} message(s) non lu(s)
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if ($offresActives === 0)
                            <div class="p-3 border rounded-xl flex items-start gap-3 border-gray-50">
                                <input type="checkbox" class="mt-1">
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800">Publier une offre</p>
                                    <p class="text-[9px] text-gray-400 mt-1">Aucune offre active</p>
                                </div>
                            </div>
                        @endif

                        @if ($entretiens === 0 && $messagesNonLus === 0 && $offresActives > 0)
                            <div class="text-center py-4">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fa-solid fa-check text-green-500 text-sm"></i>
                                </div>
                                <p class="text-[11px] font-bold text-gray-700">Tout est à jour !</p>
                                <p class="text-[9px] text-gray-400 mt-1">Aucune tâche en attente</p>
                            </div>
                        @endif

                        <button class="w-full py-2 flex items-center justify-center gap-2
                                       text-blue-600 text-[11px] font-bold">
                            <i class="fa-solid fa-plus"></i> Rappel
                        </button>
                    </div>
                </div> --}}

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">À faire aujourd'hui</h2>
                        <span class="text-[10px] text-gray-400" id="rappelCount">
                            {{ $rappels->where('completee', false)->count() }} tâche(s)
                        </span>
                    </div>

                    <div class="space-y-3" id="rappelList">

                        {{-- Tâches dynamiques basées sur l'activité --}}
                        @if ($entretiens > 0)
                            <div class="p-3 border rounded-xl flex items-start gap-3 bg-blue-50/30 border-blue-100">
                                <input type="checkbox" class="mt-1 accent-blue-600" disabled>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-gray-800">
                                        Contacter les candidats acceptés
                                    </p>
                                    <div class="w-full bg-gray-200 h-1 rounded-full mt-1 overflow-hidden">
                                        <div class="bg-blue-600 h-1 rounded-full"
                                            style="width: {{ min(100, $entretiens * 10) }}%"></div>
                                    </div>
                                    <p class="text-[9px] text-gray-400 mt-1">
                                        {{ $entretiens }} candidat(s) en attente de contact
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if ($messagesNonLus > 0)
                            <div class="p-3 border rounded-xl flex items-start gap-3 border-gray-50">
                                <input type="checkbox" class="mt-1" disabled>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-gray-800">Répondre aux messages</p>
                                    <p class="text-[9px] text-gray-400 mt-1">
                                        {{ $messagesNonLus }} message(s) non lu(s)
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Rappels depuis la BDD --}}
                        @forelse ($rappels as $rappel)
                            <div class="rappel-item p-3 border rounded-xl flex items-start gap-3
                        {{ $rappel->completee ? 'bg-gray-50 border-gray-100 opacity-60' : 'border-gray-100' }}"
                                data-id="{{ $rappel->id }}">

                                <input type="checkbox" class="mt-1 accent-blue-600 cursor-pointer rappel-checkbox"
                                    data-id="{{ $rappel->id }}" {{ $rappel->completee ? 'checked' : '' }}>

                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-[11px] font-bold truncate
                              {{ $rappel->completee ? 'text-gray-400 line-through' : 'text-gray-800' }}">
                                        {{ $rappel->titre }}
                                    </p>
                                    @if ($rappel->description)
                                        <p class="text-[9px] text-gray-400 mt-0.5">{{ $rappel->description }}</p>
                                    @endif
                                    @if ($rappel->date_rappel)
                                        <p class="text-[9px] text-blue-500 mt-0.5 flex items-center gap-1">
                                            <i class="fa-solid fa-calendar text-[8px]"></i>
                                            {{ $rappel->date_rappel->translatedFormat('d M Y') }}
                                        </p>
                                    @endif
                                </div>

                                <button onclick="supprimerRappel({{ $rappel->id }})"
                                    class="text-gray-300 hover:text-red-400 transition flex-shrink-0">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        @empty
                            @if ($entretiens === 0 && $messagesNonLus === 0)
                                <div class="text-center py-4" id="emptyRappels">
                                    <div
                                        class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <i class="fa-solid fa-check text-green-500 text-sm"></i>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-700">Tout est à jour !</p>
                                    <p class="text-[9px] text-gray-400 mt-1">Aucune tâche en attente</p>
                                </div>
                            @endif
                        @endforelse
                    </div>

                    {{-- Bouton + Rappel --}}
                    <button onclick="ouvrirModalRappel()"
                        class="w-full py-2 flex items-center justify-center gap-2
                   text-blue-600 text-[11px] font-bold mt-3
                   border border-dashed border-blue-200 rounded-xl
                   hover:bg-blue-50 transition">
                        <i class="fa-solid fa-plus"></i> Rappel
                    </button>
                </div>

                {{-- ════ MODAL RAPPEL ════ --}}
                <div id="rappelModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">

                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-bold text-gray-800">Nouveau rappel</h3>
                            <button onclick="fermerModalRappel()" class="text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        {{-- Titre --}}
                        <div class="mb-4">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1">
                                Titre <span class="text-red-400">*</span>
                            </label>
                            <input type="text" id="rappelTitre" placeholder="Ex: Appeler Marc Fotso à 15h..."
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1">
                                Description (optionnel)
                            </label>
                            <textarea id="rappelDescription" rows="2" placeholder="Détails supplémentaires..."
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                             resize-none focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
            </textarea>
                        </div>

                        {{-- Date --}}
                        <div class="mb-6">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1">
                                Date du rappel (optionnel)
                            </label>
                            <input type="date" id="rappelDate" min="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                        </div>

                        {{-- Message erreur --}}
                        <div id="rappelError"
                            class="hidden mb-4 px-4 py-2 bg-red-50 border border-red-200
                    rounded-xl text-xs text-red-600">
                        </div>

                        {{-- Boutons --}}
                        <div class="flex gap-3">
                            <button onclick="fermerModalRappel()"
                                class="flex-1 py-2.5 border border-gray-200 rounded-xl
                           text-sm text-gray-600 hover:bg-gray-50 transition">
                                Annuler
                            </button>
                            <button onclick="sauvegarderRappel()" id="rappelSubmitBtn"
                                class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white
                           rounded-xl text-sm font-bold transition disabled:opacity-50">
                                Créer le rappel
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Shortlist Talents (statique — fonctionnalité future) --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">Shortlist Talents</h2>
                        <a href="{{ route('entreprise.candidatures') }}"
                            class="text-blue-600 text-[10px] font-bold">Voir</a>
                    </div>
                    <div class="space-y-4">
                        @forelse ($candidaturesRecentes->where('statut', 'accepte')->take(2) as $c)
                            @php
                                $nom = $c->candidat?->user?->name ?? '—';
                                $photo = $c->candidat?->photo;
                                $ville = $c->candidat?->ville ?? '—';
                                $domaine = $c->candidat?->domaine_activite ?? ($c->offre?->title ?? '—');
                            @endphp
                            <div class="flex items-center gap-3">
                                @if ($photo)
                                    <img src="{{ asset('storage/' . $photo) }}" class="w-8 h-8 rounded-lg object-cover"
                                        alt="">
                                @else
                                    <div
                                        class="w-8 h-8 bg-gray-100 rounded-lg flex items-center
                                                justify-center text-xs font-bold text-gray-500">
                                        {{ strtoupper(substr($nom, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold">{{ $nom }}</p>
                                    <p class="text-[9px] text-gray-400">{{ $domaine }} • {{ $ville }}</p>
                                </div>
                                <a href="{{ route('entreprise.candidatures') }}"
                                    class="text-[9px] font-bold text-blue-600 px-2 py-1
                                          border border-blue-100 rounded bg-blue-50">CV</a>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic text-center py-4">
                                Aucun talent accepté pour le moment
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- Bannière Pro --}}
                <div
                    class="bg-gradient-to-br from-blue-600 to-blue-500 p-6 rounded-2xl
                            text-white shadow-lg relative overflow-hidden">
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                    <h2 class="text-sm font-bold mb-2">Passez à la vitesse supérieure !</h2>
                    <p class="text-[10px] text-blue-100 mb-4 leading-relaxed">
                        Boostez vos annonces pour atteindre 5x plus de candidats qualifiés.
                    </p>
                    <button class="w-full py-2.5 bg-white text-blue-600 text-[11px] font-bold rounded-lg shadow-sm">
                        Découvrir les offres Pro
                    </button>
                </div>
            </div>
        </div>
    </main>


    <script>
        var CSRF = document.querySelector('meta[name="csrf-token"]').content;

        function formaterDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('fr-FR', {
            day:   '2-digit',
            month: 'short',
            year:  'numeric'
        });
    // Résultat : "05 mars 2026"
}

        // ── Ouvrir / fermer modal ──────────────────────────────
        function ouvrirModalRappel() {
            document.getElementById('rappelModal').classList.remove('hidden');
            document.getElementById('rappelTitre').focus();
            document.getElementById('rappelError').classList.add('hidden');
            document.getElementById('rappelTitre').value = '';
            document.getElementById('rappelDescription').value = '';
            document.getElementById('rappelDate').value = '';
        }

        function fermerModalRappel() {
            document.getElementById('rappelModal').classList.add('hidden');
        }

        // Fermer en cliquant en dehors
        document.getElementById('rappelModal').addEventListener('click', function(e) {
            if (e.target === this) fermerModalRappel();
        });

        // ── Sauvegarder un rappel ─────────────────────────────
        async function sauvegarderRappel() {
            const titre = document.getElementById('rappelTitre').value.trim();
            const description = document.getElementById('rappelDescription').value.trim();
            const date = document.getElementById('rappelDate').value;
            const errorEl = document.getElementById('rappelError');
            const submitBtn = document.getElementById('rappelSubmitBtn');

            if (!titre) {
                errorEl.textContent = 'Le titre est obligatoire.';
                errorEl.classList.remove('hidden');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Création...';

            try {
                const res = await fetch('/entreprise/rappels', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        titre,
                        description,
                        date_rappel: date
                    }),
                    credentials: 'same-origin',
                });

                const data = await res.json();

                if (data.success) {
                    fermerModalRappel();
                    ajouterRappelDansListe(data.rappel);
                    mettreAJourCompteur(1);

                    // Supprimer le message "Tout est à jour" si présent
                    const empty = document.getElementById('emptyRappels');
                    if (empty) empty.remove();
                } else {
                    errorEl.textContent = 'Erreur lors de la création.';
                    errorEl.classList.remove('hidden');
                }
            } catch (err) {
                errorEl.textContent = 'Erreur réseau. Réessayez.';
                errorEl.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Créer le rappel';
            }
        }

        // ── Ajouter dans la liste sans recharger ──────────────
        function ajouterRappelDansListe(rappel) {
            const list = document.getElementById('rappelList');

            const dateHtml = rappel.date_rappel
                ? `<p class="text-[9px] text-blue-500 mt-0.5 flex items-center gap-1">
                        <i class="fa-solid fa-calendar text-[8px]"></i>
                        ${formaterDate(rappel.date_rappel)}
                    </p>`
                : '';

            const descHtml = rappel.description ?
                `<p class="text-[9px] text-gray-400 mt-0.5">${rappel.description}</p>` :
                '';

            const div = document.createElement('div');
            div.className = 'rappel-item p-3 border rounded-xl flex items-start gap-3 border-gray-100';
            div.dataset.id = rappel.id;
            div.innerHTML = `
        <input type="checkbox" class="mt-1 accent-blue-600 cursor-pointer rappel-checkbox"
               data-id="${rappel.id}">
        <div class="flex-1 min-w-0">
            <p class="text-[11px] font-bold text-gray-800 truncate">${rappel.titre}</p>
            ${descHtml}
            ${dateHtml}
        </div>
        <button onclick="supprimerRappel(${rappel.id})"
                class="text-gray-300 hover:text-red-400 transition flex-shrink-0">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    `;

            // Ajouter avant le bouton "+ Rappel"
            const btnRappel = list.nextElementSibling;
            list.appendChild(div);

            // Attacher l'événement checkbox
            div.querySelector('.rappel-checkbox').addEventListener('change', function() {
                toggleRappel(rappel.id, div);
            });
        }

        // ── Toggle complété ───────────────────────────────────
        async function toggleRappel(id, itemEl) {
            try {
                const res = await fetch(`/entreprise/rappels/${id}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                });
                const data = await res.json();

                if (data.success) {
                    const titre = itemEl.querySelector('p');
                    if (data.completee) {
                        itemEl.classList.add('opacity-60', 'bg-gray-50');
                        titre.classList.add('line-through', 'text-gray-400');
                        titre.classList.remove('text-gray-800');
                        mettreAJourCompteur(-1);
                    } else {
                        itemEl.classList.remove('opacity-60', 'bg-gray-50');
                        titre.classList.remove('line-through', 'text-gray-400');
                        titre.classList.add('text-gray-800');
                        mettreAJourCompteur(1);
                    }
                }
            } catch (err) {
                console.error('Erreur toggle:', err);
            }
        }

        // ── Supprimer un rappel ───────────────────────────────
        async function supprimerRappel(id) {
            if (!confirm('Supprimer ce rappel ?')) return;

            try {
                const res = await fetch(`/entreprise/rappels/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                });
                const data = await res.json();

                if (data.success) {
                    const item = document.querySelector(`.rappel-item[data-id="${id}"]`);
                    const wasIncomplete = !item.querySelector('input[type="checkbox"]').checked;
                    item.remove();
                    if (wasIncomplete) mettreAJourCompteur(-1);
                }
            } catch (err) {
                console.error('Erreur suppression:', err);
            }
        }

        // ── Mettre à jour le compteur ─────────────────────────
        function mettreAJourCompteur(delta) {
            const el = document.getElementById('rappelCount');
            const current = parseInt(el.textContent) || 0;
            const nouveau = Math.max(0, current + delta);
            el.textContent = `${nouveau} tâche(s)`;
        }

        // ── Attacher événements aux checkboxes existantes ─────
        document.querySelectorAll('.rappel-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const id = this.dataset.id;
                const item = this.closest('.rappel-item');
                toggleRappel(id, item);
            });
        });
    </script>
@endsection
