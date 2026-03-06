@extends('layouts.app')

@section('title', 'Offres d\'emploi - FKBF KamerLink')

@section('content')

    {{-- ══════════════════════════════════════════════════════════════
     HERO — Barre de recherche
     Design original conservé à l'identique
══════════════════════════════════════════════════════════════ --}}
    <section class="bg-white border-b border-gray-200 py-12">
        <div class="container mx-auto px-4 text-center max-w-4xl">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 text-dark">Trouvez Votre Opportunité Idéale</h1>
            <p class="text-gray-500 mb-8 text-lg">Parcourez des centaines d'offres d'emploi, stages, missions freelance et
                formations au Cameroun et en Afrique.</p>

            <form method="GET" action="{{ route('offres-accueil') }}" id="searchForm">
                <div class="bg-white p-2 rounded-xl shadow-lg border border-gray-100 flex flex-col md:flex-row gap-2">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Métier, mot-clé..."
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-none focus:ring-2 focus:ring-primary outline-none bg-gray-50">
                    </div>
                    <div class="flex-1 relative">
                        <i
                            class="fas fa-map-marker-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="location" value="{{ request('location') }}"
                            placeholder="Ville, Région..."
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-none focus:ring-2 focus:ring-primary outline-none bg-gray-50">
                    </div>
                    <button type="submit"
                        class="bg-secondary hover:bg-emerald-600 text-white px-8 py-3 rounded-lg font-bold transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </section>


    <main class="container mx-auto px-4 py-8">

        {{-- ══════════════════════════════════════════════════════════════
         SECTION FILTRES + RÉSULTATS
    ══════════════════════════════════════════════════════════════ --}}
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ── COLONNE GAUCHE : Filtres ────────────────────────────────── --}}
            <aside class="w-full lg:w-1/4 flex-shrink-0">
                <form method="GET" action="{{ route('offres-accueil') }}" id="filterForm">
                    {{-- Conserver les paramètres de recherche --}}
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if (request('location'))
                        <input type="hidden" name="location" value="{{ request('location') }}">
                    @endif

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-24">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold text-dark">Filtrer</h2>
                            <a href="{{ route('offres-accueil') }}"
                                class="text-sm text-primary hover:underline">Réinitialiser</a>
                        </div>

                        {{-- Filtre Type d'offre --}}
                        <div class="mb-6">
                            <h3 class="font-semibold mb-3 text-gray-700">Type d'offre</h3>
                            <div class="space-y-2">
                                @php
                                    $types = ['CDI', 'CDD', 'Stage', 'Freelance'];
                                    $selectedTypes = request()->input('types', []);
                                @endphp
                                @foreach ($types as $type)
                                    <label class="flex items-center space-x-2 cursor-pointer">
                                        <input type="checkbox" name="types[]" value="{{ $type }}"
                                            {{ in_array($type, $selectedTypes) ? 'checked' : '' }}
                                            class="rounded text-primary focus:ring-primary"
                                            onchange="document.getElementById('filterForm').submit()">
                                        <span class="text-gray-600">{{ $type }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Filtre Localisation --}}
                        <div class="mb-6">
                            <h3 class="font-semibold mb-3 text-gray-700">Localisation</h3>
                            <select name="ville"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none bg-white"
                                onchange="document.getElementById('filterForm').submit()">
                                <option value="toutes">Toutes les villes</option>
                                @foreach ($villes as $ville)
                                    <option value="{{ $ville }}"
                                        {{ request('ville') === $ville ? 'selected' : '' }}>
                                        {{ $ville }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre Tri --}}
                        <div class="mb-6">
                            <h3 class="font-semibold mb-3 text-gray-700">Trier par</h3>
                            <div class="space-y-2">
                                @foreach (['recent' => 'Plus récent', 'salary' => 'Salaire'] as $val => $label)
                                    <label class="flex items-center space-x-2 cursor-pointer">
                                        <input type="radio" name="sort" value="{{ $val }}"
                                            {{ request('sort', 'recent') === $val ? 'checked' : '' }}
                                            class="text-primary focus:ring-primary"
                                            onchange="document.getElementById('filterForm').submit()">
                                        <span class="text-gray-600">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-dark text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                            Appliquer les filtres
                        </button>
                    </div>
                </form>
            </aside>

            {{-- ── COLONNE DROITE : Résultats ──────────────────────────────── --}}
            <section class="w-full lg:w-3/4">

                {{-- En-tête résultats --}}
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <p class="text-gray-600 font-medium">
                        <span class="font-bold text-dark">{{ $offres->total() }}</span>
                        {{ Str::plural('offre', $offres->total()) }} disponible{{ $offres->total() > 1 ? 's' : '' }}
                        @if (request('q'))
                            pour <span class="text-primary font-semibold">« {{ request('q') }} »</span>
                        @endif
                    </p>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <form method="GET" action="{{ route('offres-accueil') }}" class="flex items-center gap-3">
                            @foreach (request()->except('sort') as $key => $val)
                                @if (is_array($val))
                                    @foreach ($val as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endif
                            @endforeach

                            <select name="sort" onchange="this.form.submit()"
                                class="p-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-primary outline-none">
                                <option value="recent" {{ request('sort', 'recent') === 'recent' ? 'selected' : '' }}>
                                    Trier par : Plus récent
                                </option>
                                <option value="salary" {{ request('sort') === 'salary' ? 'selected' : '' }}>
                                    Salaire (Croissant)
                                </option>
                            </select>
                        </form>

                        {{-- Boutons vue grille / liste (décoratifs, conservés du design original) --}}
                        <div class="flex bg-white border border-gray-300 rounded-lg overflow-hidden">
                            <button class="p-2 text-primary bg-blue-50"><i class="fas fa-th-large"></i></button>
                            <button class="p-2 text-gray-400 hover:text-gray-600"><i class="fas fa-list"></i></button>
                        </div>
                    </div>
                </div>

                {{-- ── GRILLE DE CARTES ────────────────────────────────────────── --}}
                @if ($offres->isEmpty())
                    {{-- État vide — même style de carte --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center col-span-3">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-2xl text-gray-400"></i>
                        </div>
                        <h3 class="font-bold text-gray-700 text-lg mb-2">Aucune offre trouvée</h3>
                        <p class="text-gray-500 text-sm mb-4">Essayez de modifier vos filtres ou votre recherche.</p>
                        <a href="{{ route('offres-accueil') }}"
                            class="text-primary font-semibold text-sm hover:underline">
                            Voir toutes les offres
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($offres as $offre)
                            @php
                                // Style dynamique selon le type de contrat — même logique visuelle que le design original
                                $styleMap = [
                                    'CDI' => [
                                        'bg' => 'bg-blue-100',
                                        'text' => 'text-blue-600',
                                        'icon' => 'fa-briefcase',
                                    ],
                                    'CDD' => [
                                        'bg' => 'bg-green-100',
                                        'text' => 'text-green-600',
                                        'icon' => 'fa-file-contract',
                                    ],
                                    'Stage' => [
                                        'bg' => 'bg-purple-100',
                                        'text' => 'text-purple-600',
                                        'icon' => 'fa-user-graduate',
                                    ],
                                    'Freelance' => [
                                        'bg' => 'bg-pink-100',
                                        'text' => 'text-pink-600',
                                        'icon' => 'fa-laptop-code',
                                    ],
                                ];
                                $style = $styleMap[$offre->contract_type] ?? [
                                    'bg' => 'bg-orange-100',
                                    'text' => 'text-orange-600',
                                    'icon' => 'fa-briefcase',
                                ];

                                // Nom de l'entreprise
                                $nomEntreprise = $offre->entreprise?->user?->name ?? 'Entreprise';
                                // Initiale pour l'avatar
                                $initiale = strtoupper(mb_substr($nomEntreprise, 0, 1));

                                // Logo entreprise
                                $logo = $offre->entreprise?->logo;

                                // Badge : NOUVEAU si < 2 jours, URGENT si publié aujourd'hui avec "urgent" dans le titre
                                $isNew = $offre->created_at->diffInDays(now()) < 2;
                                $isUrgent =
                                    $offre->created_at->isToday() && str_contains(strtolower($offre->title), 'urgent');

                                // Date affichée
                                $dateDiff = $offre->created_at->diffForHumans(null, true);
                                $dateLabel = $offre->created_at->isToday()
                                    ? "Publié aujourd'hui"
                                    : "Publié il y a {$dateDiff}";

                                // Skills (json)
                                $skills = is_array($offre->skills)
                                    ? $offre->skills
                                    : json_decode($offre->skills ?? '[]', true) ?? [];

                                // Salaire
                                $salaire = $offre->salary ?: null;
                            @endphp

                            <article
                                class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">

                                {{-- Bouton favori (UX — connecté si auth) --}}
                                @auth
                                    <button
                                        class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors"
                                        title="Sauvegarder">
                                        <i class="far fa-heart text-xl"></i>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors"
                                        title="Connectez-vous pour sauvegarder">
                                        <i class="far fa-heart text-xl"></i>
                                    </a>
                                @endauth

                                {{-- Badge NOUVEAU ou URGENT --}}
                                @if ($isUrgent)
                                    <div
                                        class="absolute top-4 left-4 bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                                        URGENT</div>
                                @elseif ($isNew)
                                    <div
                                        class="absolute top-4 left-4 bg-blue-100 text-primary text-xs font-bold px-2 py-1 rounded">
                                        NOUVEAU</div>
                                @endif

                                {{-- En-tête carte : logo/avatar + titre --}}
                                <div class="flex items-start gap-4 mb-4 {{ $isNew || $isUrgent ? 'mt-4' : '' }}">
                                    @if ($logo)
                                        <img src="{{ Storage::url($logo) }}" alt="{{ $nomEntreprise }}"
                                            class="w-12 h-12 rounded-lg object-cover border border-gray-100 flex-shrink-0">
                                    @else
                                        <div
                                            class="w-12 h-12 {{ $style['bg'] }} rounded-lg flex items-center justify-center {{ $style['text'] }} text-xl font-bold flex-shrink-0">
                                            {{ $initiale }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3
                                            class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">
                                            {{ $offre->title }}
                                        </h3>
                                        <p class="text-sm text-gray-500">{{ $nomEntreprise }}</p>
                                    </div>
                                </div>

                                {{-- Infos principales --}}
                                <div class="space-y-2 mb-4 flex-grow">
                                    {{-- Localisation --}}
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt w-5 text-gray-400"></i>
                                        {{ $offre->ville ?: ($offre->departement ?: 'Cameroun') }}
                                    </div>

                                    {{-- Type de contrat --}}
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas {{ $style['icon'] }} w-5 text-gray-400"></i>
                                        {{ $offre->contract_type }}
                                        @if ($offre->contract_type === 'Stage' && $offre->duration)
                                            - {{ $offre->duration }}
                                        @endif
                                    </div>

                                    {{-- Salaire --}}
                                    @if ($salaire)
                                        <div class="flex items-center text-sm text-green-600 font-semibold">
                                            <i class="fas fa-money-bill-wave w-5 text-green-400"></i>
                                            {{ $salaire }}
                                        </div>
                                    @else
                                        <div class="flex items-center text-sm text-gray-500">
                                            <i class="fas fa-money-bill-wave w-5 text-gray-400"></i>
                                            À négocier
                                        </div>
                                    @endif
                                </div>

                                {{-- Tags / Skills --}}
                                @if (!empty($skills))
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach (array_slice($skills, 0, 3) as $skill)
                                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">
                                                {{ $skill }}
                                            </span>
                                        @endforeach
                                        @if (count($skills) > 3)
                                            <span class="px-2 py-1 bg-gray-100 text-gray-400 text-xs rounded-md">
                                                +{{ count($skills) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <div class="mb-4"></div>
                                @endif

                                {{-- Pied de carte --}}
                                <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                                    <span class="text-xs text-gray-400">{{ $dateLabel }}</span>
                                    <a href="{{ route('offres.show', $offre->id) }}"
                                        class="text-primary font-semibold text-sm hover:underline">
                                        Voir l'offre
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- ── PAGINATION — même style que le design original ─────────── --}}
                    @if ($offres->hasPages())
                        <div class="mt-12 flex justify-center">
                            <nav class="flex items-center gap-2">

                                {{-- Précédent --}}
                                @if ($offres->onFirstPage())
                                    <span
                                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-300 cursor-not-allowed">
                                        <i class="fas fa-chevron-left"></i> Précédent
                                    </span>
                                @else
                                    <a href="{{ $offres->previousPageUrl() }}"
                                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50">
                                        <i class="fas fa-chevron-left"></i> Précédent
                                    </a>
                                @endif

                                {{-- Numéros de page --}}
                                @foreach ($offres->getUrlRange(1, $offres->lastPage()) as $page => $url)
                                    @if ($page == $offres->currentPage())
                                        <span
                                            class="px-4 py-2 bg-primary text-white rounded-lg font-medium">{{ $page }}</span>
                                    @elseif (abs($page - $offres->currentPage()) <= 2 || $page == 1 || $page == $offres->lastPage())
                                        <a href="{{ $url }}"
                                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                                            {{ $page }}
                                        </a>
                                    @elseif (abs($page - $offres->currentPage()) == 3)
                                        <span class="text-gray-400">...</span>
                                    @endif
                                @endforeach

                                {{-- Suivant --}}
                                @if ($offres->hasMorePages())
                                    <a href="{{ $offres->nextPageUrl() }}"
                                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                                        Suivant <i class="fas fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span
                                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-300 cursor-not-allowed">
                                        Suivant <i class="fas fa-chevron-right"></i>
                                    </span>
                                @endif

                            </nav>
                        </div>
                    @endif
                @endif

            </section>
        </div>

        {{-- ══════════════════════════════════════════════════════════════
         SECTION CATÉGORIES — compteurs dynamiques, design identique
    ══════════════════════════════════════════════════════════════ --}}
        <section class="mt-16 py-10 border-t border-gray-200">
            <h2 class="text-2xl font-bold text-center mb-8">Explorez par Catégorie</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <a href="{{ route('offres-accueil', ['types[]' => 'CDI', 'types[]' => 'CDD']) }}"
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div
                        class="w-12 h-12 bg-blue-50 text-primary rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-primary group-hover:text-white transition-colors">
                        <i class="fas fa-briefcase text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Emplois</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $countEmplois }}+ Offres</p>
                </a>

                <a href="{{ route('offres-accueil', ['types[]' => 'Stage']) }}"
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div
                        class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Stages</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $countStages }}+ Offres</p>
                </a>

                <a href="{{ route('offres-accueil', ['types[]' => 'Freelance']) }}"
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div
                        class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-laptop-code text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Freelance</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $countFreelance }}+ Missions</p>
                </a>

                <a href="{{ route('offres-accueil') }}"
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div
                        class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Toutes</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $countTotal }}+ Offres</p>
                </a>

            </div>
        </section>

        {{-- ══════════════════════════════════════════════════════════════
         CALL TO ACTION — design identique
    ══════════════════════════════════════════════════════════════ --}}
        <section
            class="mt-12 bg-gradient-to-r from-primary to-blue-600 rounded-2xl p-8 md:p-12 text-center text-white shadow-lg">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Vous recrutez ?</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">Publiez votre offre sur FKBF KamerLink et touchez des milliers
                de candidats qualifiés au Cameroun et en Afrique.</p>
            @auth
                <a href="{{ route('entreprise.offres') }}"
                    class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md inline-block">
                    Publier une offre
                </a>
            @else
                <a href="{{ route('register.entreprise.create') }}"
                    class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md inline-block">
                    Publier une offre gratuitement
                </a>
            @endauth
        </section>

    </main>

@endsection

@push('scripts')
    <script>
        // Conserver les paramètres de tri dans la barre de recherche du hero
        document.getElementById('searchForm')?.addEventListener('submit', function(e) {
            const sort = '{{ request('sort', 'recent') }}';
            const types = @json(request()->input('types', []));
            const ville = '{{ request('ville', '') }}';

            if (sort) {
                const i = document.createElement('input');
                i.type = 'hidden';
                i.name = 'sort';
                i.value = sort;
                this.append(i);
            }
            if (ville) {
                const i = document.createElement('input');
                i.type = 'hidden';
                i.name = 'ville';
                i.value = ville;
                this.append(i);
            }
            types.forEach(t => {
                const i = document.createElement('input');
                i.type = 'hidden';
                i.name = 'types[]';
                i.value = t;
                this.append(i);
            });
        });
    </script>
@endpush
