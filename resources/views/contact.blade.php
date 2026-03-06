@extends('layouts.app')

@section('title', 'Contactez-nous - FKBF KamerLink')

@section('content')

    {{-- ══════════════════════════════════════════════════════════════
     HERO — Design original conservé à l'identique
══════════════════════════════════════════════════════════════ --}}
    <section class="bg-white border-b border-gray-200 py-12 md:py-16">
        <div class="container mx-auto px-4 text-center max-w-3xl">
            <div class="inline-block p-3 bg-blue-50 rounded-full text-primary mb-4">
                <i class="fas fa-headset text-3xl"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold mb-4 text-dark">Contactez-Nous</h1>
            <p class="text-gray-500 text-lg leading-relaxed">
                Une question ? Un besoin ? Notre équipe est là pour vous aider.
                Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.
            </p>
        </div>
    </section>

    <main class="flex-grow container mx-auto px-4 py-12">

        <div class="flex flex-col lg:flex-row gap-12">

            {{-- ── COLONNE GAUCHE : Formulaire (60%) ──────────────────────────── --}}
            <section class="w-full lg:w-3/5">
                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-lg border border-gray-100">
                    <h2 class="text-2xl font-bold mb-6 text-dark flex items-center gap-2">
                        <i class="far fa-envelope text-primary"></i> Envoyez-nous un message
                    </h2>

                    {{-- Flash succès (redirect classique) --}}
                    @if (session('success'))
                        <div class="bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 text-center mb-6">
                            <i class="fas fa-check-circle text-2xl mb-2"></i>
                            <p class="font-bold">{{ session('success') }}</p>
                            <p class="text-sm">Nous vous répondrons sous 24-48h.</p>
                        </div>
                    @endif

                    {{-- Flash erreur --}}
                    @if (session('error'))
                        <div class="bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 mb-6">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    {{-- Erreurs de validation --}}
                    @if ($errors->any())
                        <div class="bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 mb-6">
                            <ul class="list-disc pl-5 space-y-1 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{--
                    FORMULAIRE — action vers la route contact.send (POST)
                    Soumission AJAX pour conserver le comportement UX original
                    (état de chargement + message succès inline sans rechargement)
                --}}
                    <form id="contactForm" action="{{ route('contact.send') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-5" novalidate>
                        @csrf

                        {{-- Ligne 1 : Nom & Email --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nom complet <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name"
                                        value="{{ old('name', auth()->user()?->name ?? '') }}" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3 @error('name') border-red-400 @enderror"
                                        placeholder="Votre nom">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', auth()->user()?->email ?? '') }}" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3 @error('email') border-red-400 @enderror"
                                        placeholder="exemple@email.com">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Ligne 2 : Téléphone & Sujet --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                    Téléphone (Optionnel)
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3"
                                        placeholder="+237 ...">
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">
                                    Sujet <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-tag text-gray-400"></i>
                                    </div>
                                    <select id="subject" name="subject" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3 appearance-none @error('subject') border-red-400 @enderror">
                                        <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Sélectionnez
                                            un sujet</option>
                                        @foreach ([
            'emploi' => "Question sur les offres d'emploi",
            'stage' => 'Question sur les stages',
            'freelance' => 'Question sur le freelance',
            'formation' => 'Question sur les formations',
            'technique' => 'Problème technique',
            'partenariat' => 'Partenariat',
            'autre' => 'Autre',
        ] as $val => $label)
                                            <option value="{{ $val }}"
                                                {{ old('subject') === $val ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                                @error('subject')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Type d'utilisateur --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vous êtes :</label>
                            <div class="flex flex-wrap gap-4">
                                @foreach (['candidat' => 'Candidat', 'employeur' => 'Employeur', 'organisme' => 'Organisme de formation'] as $val => $label)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="user_type" value="{{ $val }}"
                                            {{ old('user_type', 'candidat') === $val ? 'checked' : '' }}
                                            class="text-primary focus:ring-primary">
                                        <span class="ml-2 text-gray-600">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('user_type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <textarea id="message" name="message" rows="5" required minlength="10"
                                    class="block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all p-4 @error('message') border-red-400 @enderror"
                                    placeholder="Décrivez votre demande en détail...">{{ old('message') }}</textarea>
                            </div>
                            <p class="text-xs text-gray-400 mt-1 text-right">Minimum 10 caractères</p>
                            @error('message')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pièce jointe --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Pièce jointe (CV, Document)
                            </label>
                            <div
                                class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary transition-colors cursor-pointer bg-gray-50">
                                <div class="space-y-1 text-center">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="attachment"
                                            class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-blue-500 focus-within:outline-none">
                                            <span id="fileLabel">Télécharger un fichier</span>
                                            <input id="attachment" name="attachment" type="file"
                                                accept=".jpg,.jpeg,.png,.pdf" class="sr-only">
                                        </label>
                                        <p class="pl-1">ou glisser-déposer</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, PDF jusqu'à 5MB</p>
                                </div>
                            </div>
                            @error('attachment')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Checkbox confidentialité --}}
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="privacy" name="privacy" type="checkbox"
                                    {{ old('privacy') ? 'checked' : '' }} required
                                    class="focus:ring-primary h-4 w-4 text-primary border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="privacy" class="font-medium text-gray-700">
                                    J'accepte la <a href="#" class="text-primary hover:underline">politique de
                                        confidentialité</a>
                                    <span class="text-red-500">*</span>
                                </label>
                            </div>
                        </div>
                        @error('privacy')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        {{-- Bouton Submit — identique au design original --}}
                        <button type="submit" id="submitBtn"
                            class="w-full bg-secondary hover:bg-emerald-600 text-white font-bold py-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <span id="btnText">Envoyer le message</span>
                            <i class="fas fa-paper-plane" id="btnIcon"></i>
                            {{-- Spinner (caché par défaut) --}}
                            <svg id="btnSpinner" class="hidden animate-spin h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>

                        {{-- Message de succès AJAX (caché par défaut) — design identique à l'original --}}
                        <div id="successMessage"
                            class="hidden bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 text-center">
                            <i class="fas fa-check-circle text-2xl mb-2"></i>
                            <p class="font-bold">Message envoyé avec succès !</p>
                            <p class="text-sm">Nous vous répondrons sous 24-48h.</p>
                        </div>

                        {{-- Message d'erreur AJAX (caché par défaut) --}}
                        <div id="errorMessage"
                            class="hidden bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 text-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span id="errorText">Une erreur est survenue. Veuillez réessayer.</span>
                        </div>

                    </form>
                </div>
            </section>

            {{-- ── COLONNE DROITE : Infos contact (40%) ───────────────────────── --}}
            <aside class="w-full lg:w-2/5 space-y-6">

                {{-- Carte temps de réponse --}}
                <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl flex items-center gap-4">
                    <div class="bg-white p-3 rounded-full text-primary shadow-sm">
                        <i class="far fa-clock text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-dark">Temps de réponse</h3>
                        <p class="text-sm text-gray-600">Moyenne : 24-48 heures ouvrées</p>
                    </div>
                </div>

                {{-- Coordonnées --}}
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <h3 class="text-xl font-bold mb-6 text-dark">Nos Coordonnées</h3>

                    <div class="space-y-6">
                        {{-- Adresse --}}
                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Notre Bureau</h4>
                                <p class="text-gray-600 text-sm mb-1">Petit-Bonanjo, Douala, Cameroun</p>
                                <a href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.568263655718!2d9.645684976312701!3d4.107875046508748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x106111d0a37ebeff%3A0x627761aa4ef57a60!2sKEM&#39;S%20WELL%20INTERNATIONAL!5e0!3m2!1sfr!2scm!4v1772816563678!5m2!1sfr!2scm"
                                    class="text-primary text-sm font-medium hover:underline">
                                    Voir sur Google Maps &rarr;
                                </a>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Email</h4>
                                <a href="mailto:{{ config('mail.contact_address', 'contact@fkbfkamerlink.cm') }}"
                                    class="text-gray-600 text-sm hover:text-primary transition-colors break-all">
                                    {{ config('mail.contact_address', 'contact@fkbfkamerlink.cm') }}
                                </a>
                            </div>
                        </div>

                        {{-- Téléphone --}}
                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Téléphone</h4>
                                <a href="tel:+237670494508"
                                    class="text-gray-600 text-sm hover:text-primary transition-colors block">
                                    +237 670 494 508
                                </a>
                                <p class="text-xs text-gray-400 mt-1">24/24 heures, 7/7 jours</p>
                            </div>
                        </div>
                    </div>

                    {{-- Réseaux sociaux --}}
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-dark mb-4">Suivez-nous</h4>
                        <div class="flex gap-3">
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors shadow-md">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-blue-400 text-white flex items-center justify-center hover:bg-blue-500 transition-colors shadow-md">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center hover:bg-blue-800 transition-colors shadow-md">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-pink-600 text-white flex items-center justify-center hover:bg-pink-700 transition-colors shadow-md">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Support alternatif --}}
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <h3 class="text-lg font-bold mb-4 text-dark">Besoin d'aide immédiate ?</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button
                            class="flex flex-col items-center justify-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-comments text-primary text-xl mb-2"></i>
                            <span class="text-xs font-medium text-gray-700">Chat en direct</span>
                        </button>
                        <button
                            class="flex flex-col items-center justify-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-book text-primary text-xl mb-2"></i>
                            <span class="text-xs font-medium text-gray-700">Centre d'aide</span>
                        </button>
                    </div>
                </div>

            </aside>
        </div>

        {{-- CARTE DE GEOLOCALISATION--}}
        <section class="mt-16">
            <h2 class="text-2xl font-bold text-center mb-6">Où Nous Trouver</h2>
            <div class="w-full h-96 rounded-2xl overflow-hidden shadow-lg border border-gray-200 relative">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.568263655718!2d9.645684976312701!3d4.107875046508748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x106111d0a37ebeff%3A0x627761aa4ef57a60!2sKEM&#39;S%20WELL%20INTERNATIONAL!5e0!3m2!1sfr!2scm!4v1772816563678!5m2!1sfr!2scm" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    title="Carte de localisation FKBF KamerLink">
                </iframe>
                <div class="absolute bottom-4 left-4 bg-white px-4 py-2 rounded-lg shadow-md text-sm font-bold text-dark">
                    <i class="fas fa-map-pin text-primary mr-2"></i>Douala, Cameroun
                </div>
            </div>
        </section>

        <section class="mt-20 max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-center mb-8">Questions Fréquentes</h2>

            <div class="space-y-4">
                @php
                    $faqs = [
                        [
                            'q' => 'Comment créer un compte sur FKBF KamerLink ?',
                            'a' =>
                                'Cliquez sur le bouton "S\'inscrire" en haut à droite de la page d\'accueil. Remplissez le formulaire avec vos informations personnelles, confirmez votre adresse email, et votre profil sera créé instantanément.',
                            'link' => '#',
                        ],
                        [
                            'q' => 'La plateforme est-elle gratuite ?',
                            'a' =>
                                'Oui, FKBF KamerLink est entièrement gratuit pour les candidats qui cherchent un emploi ou un stage. Les employeurs bénéficient également d\'un nombre limité d\'offres gratuites.',
                            'link' => null,
                        ],
                        [
                            'q' => 'Comment postuler à une offre ?',
                            'a' =>
                                'Une fois connecté, recherchez l\'offre qui vous intéresse. Sur la page de détail, cliquez sur le bouton "Postuler". Vous pourrez alors joindre votre CV et une lettre de motivation si nécessaire.',
                            'link' => null,
                        ],
                    ];
                @endphp

                @foreach ($faqs as $i => $faq)
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <button class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="font-semibold text-gray-800 flex items-center gap-3">
                                <i class="far fa-question-circle text-primary"></i>
                                {{ $faq['q'] }}
                            </span>
                            <i class="fas fa-plus text-gray-400 faq-icon"></i>
                        </button>
                        <div class="faq-answer bg-gray-50 px-6">
                            <div class="py-4 text-gray-600 text-sm leading-relaxed">
                                {{ $faq['a'] }}
                                @if ($faq['link'])
                                    <br>
                                    <a href="{{ $faq['link'] }}"
                                        class="text-primary font-medium text-xs mt-2 inline-block">
                                        En savoir plus &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section
            class="mt-20 bg-gradient-to-r from-primary to-blue-600 rounded-2xl p-8 md:p-12 text-center text-white shadow-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>

            <div class="relative z-10">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Rejoignez des milliers d'utilisateurs satisfaits</h2>
                <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                    Créez votre compte gratuitement et commencez dès aujourd'hui votre recherche d'opportunités au Cameroun.
                </p>
                @guest
                    <a href="{{ route('decision') }}"
                        class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md transform hover:-translate-y-1 duration-300 inline-block">
                        Créer un compte gratuit
                    </a>
                @else
                    <a href="{{ route('offres-accueil') }}"
                        class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md transform hover:-translate-y-1 duration-300 inline-block">
                        Voir les offres
                    </a>
                @endguest
            </div>
        </section>

    </main>

@endsection

@push('scripts')
    <style>
        /* Accordéon FAQ — même comportement que l'original */
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease, padding 0.35s ease;
            padding-top: 0;
            padding-bottom: 0;
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
        }

        .faq-icon {
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }
    </style>

    <script>
        // ── Accordéon FAQ — identique à l'original ─────────────────────────────────
        function toggleFaq(button) {
            const item = button.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        }

        // ── Affichage du nom de fichier sélectionné ───────────────────────────────
        document.getElementById('attachment')?.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                document.getElementById('fileLabel').textContent = this.files[0].name;
            }
        });

        // ── Soumission AJAX — conserve l'UX originale (pas de rechargement) ────────
        // Le formulaire est soumis en fetch() pour afficher le spinner + succès inline
        // exactement comme dans le design original avec la simulation setTimeout.
        document.getElementById('contactForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const btnSpinner = document.getElementById('btnSpinner');
            const successMsg = document.getElementById('successMessage');
            const errorMsg = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');

            // Validation HTML5 native
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // ── État chargement ──────────────────────────────────────────────────
            submitBtn.disabled = true;
            btnText.textContent = 'Envoi en cours...';
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            successMsg.classList.add('hidden');
            errorMsg.classList.add('hidden');

            try {
                const formData = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // ── Succès — identique au design original ────────────────────
                    successMsg.classList.remove('hidden');
                    form.reset();
                    document.getElementById('fileLabel').textContent = 'Télécharger un fichier';
                    successMsg.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    setTimeout(() => successMsg.classList.add('hidden'), 8000);
                } else {
                    // Erreurs de validation Laravel (422)
                    if (data.errors) {
                        const messages = Object.values(data.errors).flat().join(' — ');
                        errorText.textContent = messages;
                    } else {
                        errorText.textContent = data.message || 'Une erreur est survenue.';
                    }
                    errorMsg.classList.remove('hidden');
                }

            } catch (err) {
                errorText.textContent = 'Impossible de contacter le serveur. Vérifiez votre connexion.';
                errorMsg.classList.remove('hidden');
            } finally {
                // ── Réinitialisation du bouton ───────────────────────────────────
                submitBtn.disabled = false;
                btnText.textContent = 'Envoyer le message';
                btnIcon.classList.remove('hidden');
                btnSpinner.classList.add('hidden');
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        });
    </script>
@endpush
