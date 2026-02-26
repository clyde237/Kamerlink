@extends('candidat.layouts.app')

@section('title', 'Dashboard Candidat')

@section('content')
    <main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-8">

        <div class="grid grid-cols-5 gap-4 mb-5">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Candidatures</p>
                    <div class="bg-blue-50 p-2 rounded-lg text-blue-500 text-xs">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $stats['total'] }}</p>
                <p class="text-green-500 text-[10px] font-bold mt-1">
                    ↑ +{{ $candidaturesSemaine }} cette semaine</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Recommandations</p>
                    <div class="bg-purple-50 p-2 rounded-lg text-purple-500 text-xs">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $totalRecommandations }}</p>
                <p class="text-gray-400 text-[10px] mt-1">{{ $nouvellesAujourdhui }} nouvelles aujourd'hui</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Matching</p>
                    <div class="text-blue-600 text-2xl">
                        <i class="fa-solid fa-circle-notch"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $matching }}%</p>
                <p class="text-gray-400 text-[10px] mt-1">
                    {{ $matching >= 80 ? 'Profil très attractif' : ($matching >= 50 ? 'Bon potentiel' : 'À améliorer') }}
                </p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Messages</p>
                    <div class="bg-orange-50 p-2 rounded-lg text-orange-500 text-xs relative">
                        <i class="fa-solid fa-comment"></i>
                        <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $messagesNonLus }}</p>
                <a href="{{ route('candidat.chatbox') }}" class="text-blue-600 text-[10px] font-bold mt-1">Voir les discussions</a>
                {{-- <a href="#" class="text-blue-600 text-[10px] font-bold mt-1">Voir les discussions</a> --}}
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Alertes</p>
                    <div class="bg-gray-50 p-2 rounded-lg text-gray-400 text-xs">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">{{ $alertes }}</p>
                {{-- <p class="text-green-500 text-[10px] flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Actives
                </p> --}}

                <p class="{{ $alertes > 0 ? 'text-green-500' : 'text-gray-400' }} text-[10px] flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 {{ $alertes > 0 ? 'bg-green-500' : 'bg-gray-300' }} rounded-full"></span>
                    {{ $alertes > 0 ? 'Actives' : 'Aucune alerte' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-9 space-y-8">



                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold text-gray-800">Offres recommandées pour vous</h2>
                        <div class="flex gap-2">
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600"><i
                                    class="fa-solid fa-chevron-left text-xs"></i></button>
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600"><i
                                    class="fa-solid fa-chevron-right text-xs"></i></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        @forelse ($offresRecommandees as $offre)
                            <div class="bg-white p-5 rounded-2xl border border-gray-50 shadow-sm relative">
                                <i class="fa-regular fa-heart absolute top-5 right-5 text-gray-300"></i>
                                <div class="flex gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 font-bold text-xl">
                                        {{ strtoupper(substr($offre->entreprise?->nom_entreprise ?? 'N', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-sm">{{ $offre->title }}</h3>
                                        <p class="text-xs text-gray-400"> {{ $offre->entreprise?->nom_entreprise ?? '—' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-2 mb-4">
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">{{ $offre->contrat_type ?? '—' }}</span>
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">{{ $offre->ville ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between items-center mt-6">
                                    <p class="text-green-500 text-[10px] flex items-center gap-1 font-medium">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Nouveau
                                    </p>
                                    <button
                                        onclick="openCandidatureModal({{ $offre->id }}, '{{ addslashes($offre->title) }}')"
                                        class="px-6 py-2 bg-blue-50 text-blue-600 text-xs font-bold rounded-lg border border-blue-100">
                                        Postuler
                                    </button>
                                </div>
                            </div>

                        @empty

                            <div class="col-span-2 py-12 text-center text-gray-500 italic">
                                Aucune offre recommandée pour le moment...
                            </div>
                        @endforelse
                        <a href="{{ route('candidat.offres') }}"
                            class="bg-white p-5 rounded-2xl border-2 border-dashed border-gray-100 flex flex-col items-center justify-center text-center">
                            <div
                                class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mb-2">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-800">Voir plus d'offres</p>
                            <p class="text-[10px] text-gray-400 mb-2">Basées sur votre profil</p>
                            <button class="text-blue-600 text-xs font-bold underline">Explorer tout</button>
                        </a>
                    </div>

                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Statut de mes candidatures</h2>
                        <a href="{{ route('candidat.candidatures') }}" class="text-blue-600 text-xs font-bold">Voir
                            tout</a>
                    </div>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase border-b">
                                <th class="pb-4">Entreprise / Poste</th>
                                <th class="pb-4">Date</th>
                                <th class="pb-4">Statut</th>
                                <th class="pb-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">

                            @forelse ($dernieresCandidatures as $candidature)
                                @php
                                    $badge = match ($candidature->statut) {
                                        'nouveau' => [
                                            'bg' => 'bg-blue-50',
                                            'text' => 'text-blue-600',
                                            'dot' => 'bg-blue-600',
                                            'label' => 'En attente',
                                        ],
                                        'en-cours' => [
                                            'bg' => 'bg-purple-50',
                                            'text' => 'text-purple-600',
                                            'dot' => 'bg-purple-600',
                                            'label' => 'En cours',
                                        ],
                                        'accepte' => [
                                            'bg' => 'bg-green-50',
                                            'text' => 'text-green-600',
                                            'dot' => 'bg-green-600',
                                            'label' => 'Accepté',
                                        ],
                                        'refuse' => [
                                            'bg' => 'bg-red-50',
                                            'text' => 'text-red-500',
                                            'dot' => 'bg-red-500',
                                            'label' => 'Refusé',
                                        ],
                                        default => [
                                            'bg' => 'bg-gray-100',
                                            'text' => 'text-gray-600',
                                            'dot' => 'bg-gray-600',
                                            'label' => ucfirst($candidature->statut),
                                        ],
                                    };

                                    $initiale = strtoupper(
                                        substr($candidature->offre?->entreprise?->nom_entreprise ?? '?', 0, 1),
                                    );
                                @endphp

                                <tr class="border-b last:border-0">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 bg-gray-50 rounded flex items-center justify-center text-[10px] font-bold">
                                                {{ $initiale }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-xs">
                                                    {{ $candidature->offre?->entreprise?->nom_entreprise ?? '—' }}
                                                </p>
                                                <p class="text-[10px] text-gray-400">
                                                    {{ $candidature->offre?->title ?? '—' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 text-[10px] text-gray-500">
                                        {{ $candidature->created_at->translatedFormat('d M Y') }}
                                    </td>

                                    <td class="py-4">
                                        <span
                                            class="px-2 py-1 {{ $badge['bg'] }} {{ $badge['text'] }} text-[10px] rounded-full flex items-center gap-1 w-fit">
                                            <span class="w-1 h-1 {{ $badge['dot'] }} rounded-full"></span>
                                            {{ $badge['label'] }}
                                        </span>
                                    </td>

                                    <td class="py-4 text-right">
                                        <a href="{{ route('candidat.candidatures') }}">
                                            <i class="fa-solid fa-chevron-right text-gray-300"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400 italic text-xs">
                                        Aucune candidature pour le moment
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-span-3 space-y-8">

                {{-- <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">Favoris récents</h2>
                        <a href="#" class="text-blue-600 text-[10px] font-bold">Voir tout</a>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=DM&background=random" class="w-8 h-8 rounded-lg"
                                alt="Company">
                            <div class="flex-1">
                                <p class="text-[11px] font-bold">Marketing Manager</p>
                                <p class="text-[9px] text-gray-400">Dangote Cement • Douala</p>
                            </div>
                            <button
                                class="text-[9px] font-bold text-blue-600 px-2 py-1 border border-blue-100 rounded bg-blue-50">Postuler</button>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-xs font-bold">
                                T</div>
                            <div class="flex-1">
                                <p class="text-[11px] font-bold">Tech Lead Java</p>
                                <p class="text-[9px] text-gray-400">TotalEnergies • Yaoundé</p>
                            </div>
                            <button
                                class="text-[9px] font-bold text-blue-600 px-2 py-1 border border-blue-100 rounded bg-blue-50">Postuler</button>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-xs font-bold">
                                S</div>
                            <div class="flex-1">
                                <p class="text-[11px] font-bold">Software Engineer</p>
                                <p class="text-[9px] text-gray-400">Société Générale • Paris</p>
                            </div>
                            <button
                                class="text-[9px] font-bold text-blue-600 px-2 py-1 border border-blue-100 rounded bg-blue-50">Postuler</button>
                        </div>
                    </div>
                </div> --}}

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">

                    {{-- En-tête --}}
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-sm font-bold text-gray-800">Prochaines étapes</h2>
                        <span class="text-[10px] text-gray-400">
                            {{ $taches->where('completee', false)->count() }}
                            restante(s)
                        </span>
                    </div>

                    {{-- Barre de progression globale --}}
                    @php
                        $totalTaches = $taches->count();
                        $tachesFaites = $taches->where('completee', true)->count();
                        $pourcentage = $totalTaches > 0 ? round(($tachesFaites / $totalTaches) * 100) : 0;
                    @endphp

                    <div class="mb-5">
                        <div class="flex justify-between text-[9px] text-gray-400 mb-1">
                            <span>{{ $tachesFaites }}/{{ $totalTaches }} étapes complétées</span>
                            <span class="font-bold text-blue-600">{{ $pourcentage }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-500"
                                style="width: {{ $pourcentage }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Liste des tâches --}}
                    <div class="space-y-3">
                        @forelse ($taches as $tache)
                            <div
                                class="p-3 border rounded-xl flex items-center gap-3
                                {{ $tache['completee'] ? 'bg-green-50/40 border-green-100' : 'bg-blue-50/20 border-blue-100' }}">

                                {{-- Icône statut --}}
                                <div
                                    class="flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center
                                    {{ $tache['completee'] ? 'bg-green-500' : 'bg-blue-100' }}">
                                    @if ($tache['completee'])
                                        <i class="fa-solid fa-check text-white" style="font-size:9px"></i>
                                    @else
                                        <i class="fa-solid {{ $tache['icone'] }} text-blue-500"
                                            style="font-size:9px"></i>
                                    @endif
                                </div>

                                {{-- Texte --}}
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-[11px] font-bold truncate
                                        {{ $tache['completee'] ? 'text-gray-400 line-through' : 'text-gray-800' }}">
                                        {{ $tache['titre'] }}
                                    </p>
                                    <p class="text-[9px] text-gray-400 mt-0.5">
                                        {{ $tache['detail'] }}
                                    </p>
                                </div>

                                {{-- Bouton action --}}
                                @if (!$tache['completee'] && $tache['lien'])
                                    <a href="{{ $tache['lien'] }}"
                                        class="flex-shrink-0 text-[9px] font-bold text-blue-600
                                        px-2 py-1 bg-white border border-blue-200
                                        rounded-lg hover:bg-blue-50 transition whitespace-nowrap">
                                        Faire →
                                    </a>
                                @endif

                            </div>

                        @empty
                            <div class="text-center py-6">
                                <div
                                    class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fa-solid fa-trophy text-green-500 text-sm"></i>
                                </div>
                                <p class="text-[11px] font-bold text-gray-700">Profil 100% complet !</p>
                                <p class="text-[9px] text-gray-400 mt-1">
                                    Toutes les étapes sont complétées
                                </p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </main>

    @include('candidat.partials.candidature-modal')

    @push('scripts')
        <script>
            // ===== MODAL CANDIDATURE =====
            const CANDIDATURE_STORE_URL = "{{ route('candidat.candidatures.store') }}";

            function openCandidatureModal(offreId, offreTitle) {
                document.getElementById('modalOffreId').value = offreId;
                document.getElementById('modalOffreTitre').textContent = offreTitle;

                // Reset du formulaire
                document.getElementById('candidatureForm').reset();
                document.getElementById('modalSuccess').classList.add('hidden');
                document.getElementById('modalError').classList.add('hidden');
                document.getElementById('modalBody').classList.remove('hidden');

                // Ouvrir le modal
                document.getElementById('candidatureModal').classList.remove('hidden');
            }

            function closeCandidatureModal() {
                document.getElementById('candidatureModal').classList.add('hidden');
            }

            // Fermer en cliquant en dehors
            document.getElementById('candidatureModal')?.addEventListener('click', function(e) {
                if (e.target === this) closeCandidatureModal();
            });

            // Soumission du formulaire
            document.getElementById('candidatureForm')?.addEventListener('submit', async function(e) {
                e.preventDefault();

                const submitBtn = document.getElementById('submitCandidatureBtn');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Envoi en cours...';

                const formData = new FormData(this);
                formData.append('offre_id', document.getElementById('modalOffreId').value);

                try {
                    const response = await fetch(CANDIDATURE_STORE_URL, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData,
                        credentials: 'same-origin'
                    });

                    const data = await response.json();

                    if (data.success) {
                        document.getElementById('modalBody').classList.add('hidden');
                        document.getElementById('modalSuccess').classList.remove('hidden');

                        // Fermer automatiquement après 2 secondes
                        setTimeout(() => closeCandidatureModal(), 2000);
                    } else {
                        document.getElementById('modalError').textContent = data.message ||
                            'Une erreur est survenue.';
                        document.getElementById('modalError').classList.remove('hidden');
                    }
                } catch (error) {
                    document.getElementById('modalError').textContent = 'Erreur réseau. Veuillez réessayer.';
                    document.getElementById('modalError').classList.remove('hidden');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Envoyer ma candidature';
                }
            });
        </script>
    @endpush
@endsection
