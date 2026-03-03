@extends('layouts.app')

@section('title', 'Offres d\'emploi - FKBF KamerLink')

@section('content')

    <section class="bg-white border-b border-gray-200 py-12">
        <div class="container mx-auto px-4 text-center max-w-4xl">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 text-dark">Trouvez Votre Opportunité Idéale</h1>
            <p class="text-gray-500 mb-8 text-lg">Parcourez des centaines d'offres d'emploi, stages, missions freelance et formations au Cameroun et en Afrique.</p>

            <!-- Barre de recherche -->
            <div class="bg-white p-2 rounded-xl shadow-lg border border-gray-100 flex flex-col md:flex-row gap-2">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Métier, mot-clé..." class="w-full pl-10 pr-4 py-3 rounded-lg border-none focus:ring-2 focus:ring-primary outline-none bg-gray-50">
                </div>
                <div class="flex-1 relative">
                    <i class="fas fa-map-marker-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Ville, Région..." class="w-full pl-10 pr-4 py-3 rounded-lg border-none focus:ring-2 focus:ring-primary outline-none bg-gray-50">
                </div>
                <button class="bg-secondary hover:bg-emerald-600 text-white px-8 py-3 rounded-lg font-bold transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </div>
        </div>
    </section>



     <main class="container mx-auto px-4 py-8">

        <!-- 3. SECTION FILTRES ET RESULTATS -->
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- A. COLONNE GAUCHE (Filtres) -->
            <aside class="w-full lg:w-1/4 flex-shrink-0">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-24">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-dark">Filtrer</h2>
                        <button class="text-sm text-primary hover:underline">Réinitialiser</button>
                    </div>

                    <!-- Filtre Type -->
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3 text-gray-700">Type d'offre</h3>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" checked class="rounded text-primary focus:ring-primary">
                                <span class="text-gray-600">CDI</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" class="rounded text-primary focus:ring-primary">
                                <span class="text-gray-600">CDD</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" class="rounded text-primary focus:ring-primary">
                                <span class="text-gray-600">Stage</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" class="rounded text-primary focus:ring-primary">
                                <span class="text-gray-600">Freelance</span>
                            </label>
                        </div>
                    </div>

                    <!-- Filtre Localisation -->
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3 text-gray-700">Localisation</h3>
                        <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none bg-white">
                            <option>Toutes les villes</option>
                            <option>Douala</option>
                            <option>Yaoundé</option>
                            <option>Bafoussam</option>
                            <option>Garoua</option>
                            <option>Remote</option>
                        </select>
                    </div>

                    <!-- Filtre Expérience -->
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3 text-gray-700">Expérience</h3>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" name="exp" class="text-primary focus:ring-primary">
                                <span class="text-gray-600">Débutant</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" name="exp" checked class="text-primary focus:ring-primary">
                                <span class="text-gray-600">Confirmé</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" name="exp" class="text-primary focus:ring-primary">
                                <span class="text-gray-600">Expert</span>
                            </label>
                        </div>
                    </div>

                    <button class="w-full bg-dark text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                        Appliquer les filtres
                    </button>
                </div>
            </aside>

            <!-- B. COLONNE DROITE (Résultats) -->
            <section class="w-full lg:w-3/4">

                <!-- En-tête Résultats -->
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <p class="text-gray-600 font-medium"><span class="font-bold text-dark">124</span> offres disponibles</p>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <select class="p-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-primary outline-none">
                            <option>Trier par : Pertinence</option>
                            <option>Date (Plus récent)</option>
                            <option>Salaire (Croissant)</option>
                        </select>

                        <div class="flex bg-white border border-gray-300 rounded-lg overflow-hidden">
                            <button class="p-2 text-primary bg-blue-50"><i class="fas fa-th-large"></i></button>
                            <button class="p-2 text-gray-400 hover:text-gray-600"><i class="fas fa-list"></i></button>
                        </div>
                    </div>
                </div>

                <!-- GRILLE DE CARTES -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    <!-- CARTE 1: Développeur Web -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary text-xl font-bold">
                                T
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Développeur Web Full Stack</h3>
                                <p class="text-sm text-gray-500">TechSolutions CMR</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-5 text-gray-400"></i> Yaoundé, Cameroun
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-briefcase w-5 text-gray-400"></i> CDI - Temps plein
                            </div>
                            <div class="flex items-center text-sm text-green-600 font-semibold">
                                <i class="fas fa-money-bill-wave w-5 text-green-400"></i> 300k - 500k FCFA
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">React</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Node.js</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Tailwind</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Publié il y a 2j</span>
                            <button class="text-primary font-semibold text-sm hover:underline">Voir l'offre</button>
                        </div>
                    </article>

                    <!-- CARTE 2: Stage Marketing -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>
                        <!-- Badge Nouveau -->
                        <div class="absolute top-4 left-4 bg-blue-100 text-primary text-xs font-bold px-2 py-1 rounded">NOUVEAU</div>

                        <div class="flex items-start gap-4 mb-4 mt-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 text-xl font-bold">
                                M
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Stage Marketing Digital</h3>
                                <p class="text-sm text-gray-500">Agence Creativ</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-5 text-gray-400"></i> Douala, Akwa
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-clock w-5 text-gray-400"></i> Stage - 3 mois
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-money-bill-wave w-5 text-gray-400"></i> Indemnité incluse
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Social Media</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Copywriting</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Publié aujourd'hui</span>
                            <button class="text-primary font-semibold text-sm hover:underline">Voir l'offre</button>
                        </div>
                    </article>

                    <!-- CARTE 3: Graphiste Freelance -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>

                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center text-pink-600 text-xl font-bold">
                                G
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Graphiste Freelance</h3>
                                <p class="text-sm text-gray-500">Startup Innovante</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-laptop-house w-5 text-gray-400"></i> Remote (Télétravail)
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-briefcase w-5 text-gray-400"></i> Mission ponctuelle
                            </div>
                            <div class="flex items-center text-sm text-green-600 font-semibold">
                                <i class="fas fa-money-bill-wave w-5 text-green-400"></i> À négocier
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Photoshop</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Illustrator</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Branding</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Publié il y a 5j</span>
                            <button class="text-primary font-semibold text-sm hover:underline">Voir l'offre</button>
                        </div>
                    </article>

                    <!-- CARTE 4: Comptable -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>
                        <!-- Badge Urgent -->
                        <div class="absolute top-4 left-4 bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">URGENT</div>

                        <div class="flex items-start gap-4 mb-4 mt-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-green-600 text-xl font-bold">
                                F
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Comptable Senior</h3>
                                <p class="text-sm text-gray-500">Groupe Finance Ouest</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-5 text-gray-400"></i> Bafoussam
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-file-contract w-5 text-gray-400"></i> CDD - 6 mois
                            </div>
                            <div class="flex items-center text-sm text-green-600 font-semibold">
                                <i class="fas fa-money-bill-wave w-5 text-green-400"></i> 400k FCFA
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Sage</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Excel</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Fiscalité</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Publié il y a 1j</span>
                            <button class="text-primary font-semibold text-sm hover:underline">Voir l'offre</button>
                        </div>
                    </article>

                    <!-- CARTE 5: Formation Data Science -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>

                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-xl font-bold">
                                D
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Formation Data Science</h3>
                                <p class="text-sm text-gray-500">Académie Numérique</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-globe w-5 text-gray-400"></i> En ligne (Zoom)
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-graduation-cap w-5 text-gray-400"></i> Formation Certifiante
                            </div>
                            <div class="flex items-center text-sm text-green-600 font-semibold">
                                <i class="fas fa-tag w-5 text-green-400"></i> 50k FCFA
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Python</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Machine Learning</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Début le 15 Oct</span>
                            <button class="text-primary font-semibold text-sm hover:underline">S'inscrire</button>
                        </div>
                    </article>

                    <!-- CARTE 6: Community Manager -->
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 card-hover transition-all flex flex-col h-full relative group">
                        <div class="absolute top-4 right-4 text-gray-300 hover:text-red-500 cursor-pointer transition-colors">
                            <i class="far fa-heart text-xl"></i>
                        </div>

                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center text-orange-600 text-xl font-bold">
                                E
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">Community Manager</h3>
                                <p class="text-sm text-gray-500">E-Shop Cameroun</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4 flex-grow">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-5 text-gray-400"></i> Douala, Bonanjo
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-clock w-5 text-gray-400"></i> Temps partiel
                            </div>
                            <div class="flex items-center text-sm text-green-600 font-semibold">
                                <i class="fas fa-money-bill-wave w-5 text-green-400"></i> 150k FCFA
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Facebook Ads</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Canva</span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-auto">
                            <span class="text-xs text-gray-400">Publié il y a 3j</span>
                            <button class="text-primary font-semibold text-sm hover:underline">Voir l'offre</button>
                        </div>
                    </article>

                </div>

                <!-- 5. PAGINATION -->
                <div class="mt-12 flex justify-center">
                    <nav class="flex items-center gap-2">
                        <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 disabled:opacity-50">
                            <i class="fas fa-chevron-left"></i> Précédent
                        </button>
                        <button class="px-4 py-2 bg-primary text-white rounded-lg font-medium">1</button>
                        <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">2</button>
                        <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">3</button>
                        <span class="text-gray-400">...</span>
                        <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                            Suivant <i class="fas fa-chevron-right"></i>
                        </button>
                    </nav>
                </div>
            </section>
        </div>

        <!-- 4. SECTION TYPES D'OFFRES (Optionnelle) -->
        <section class="mt-16 py-10 border-t border-gray-200">
            <h2 class="text-2xl font-bold text-center mb-8">Explorez par Catégorie</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div class="w-12 h-12 bg-blue-50 text-primary rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-primary group-hover:text-white transition-colors">
                        <i class="fas fa-briefcase text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Emplois</h3>
                    <p class="text-sm text-gray-500 mt-1">85+ Offres</p>
                </a>
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Stages</h3>
                    <p class="text-sm text-gray-500 mt-1">24+ Offres</p>
                </a>
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-laptop-code text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Freelance</h3>
                    <p class="text-sm text-gray-500 mt-1">15+ Missions</p>
                </a>
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:border-primary hover:shadow-md transition-all group">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Formations</h3>
                    <p class="text-sm text-gray-500 mt-1">10+ Cours</p>
                </a>
            </div>
        </section>

        <!-- 6. CALL TO ACTION FINAL -->
        <section class="mt-12 bg-gradient-to-r from-primary to-blue-600 rounded-2xl p-8 md:p-12 text-center text-white shadow-lg">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Vous recrutez ?</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">Publiez votre offre sur FKBF KamerLink et touchez des milliers de candidats qualifiés au Cameroun et en Afrique.</p>
            <button class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md">
                Publier une offre gratuitement
            </button>
        </section>

    </main>


@endsection


@push('scripts')
<script>
    {{-- vos scripts FAQ et formulaire --}}
</script>
@endpush
