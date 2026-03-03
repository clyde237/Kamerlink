@extends('layouts.app')

@section('title', 'Contactez-nous - FKBF KamerLink')

@section('content')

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

    <!-- MAIN CONTENT -->
    <main class="flex-grow container mx-auto px-4 py-12">

        <div class="flex flex-col lg:flex-row gap-12">

            <!-- A. COLONNE GAUCHE (Formulaire - 60%) -->
            <section class="w-full lg:w-3/5">
                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-lg border border-gray-100">
                    <h2 class="text-2xl font-bold mb-6 text-dark flex items-center gap-2">
                        <i class="far fa-envelope text-primary"></i> Envoyez-nous un message
                    </h2>

                    <form id="contactForm" action="#" method="POST" class="space-y-5">

                        <!-- Ligne 1: Nom & Email -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3"
                                        placeholder="Votre nom">
                                </div>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" id="email" name="email" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3"
                                        placeholder="exemple@email.com">
                                </div>
                            </div>
                        </div>

                        <!-- Ligne 2: Téléphone & Sujet -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone (Optionnel)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="tel" id="phone" name="phone"
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3"
                                        placeholder="+237 ...">
                                </div>
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Sujet <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-tag text-gray-400"></i>
                                    </div>
                                    <select id="subject" name="subject" required
                                        class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all py-3 appearance-none">
                                        <option value="" disabled selected>Sélectionnez un sujet</option>
                                        <option value="emploi">Question sur les offres d'emploi</option>
                                        <option value="stage">Question sur les stages</option>
                                        <option value="freelance">Question sur le freelance</option>
                                        <option value="formation">Question sur les formations</option>
                                        <option value="technique">Problème technique</option>
                                        <option value="partenariat">Partenariat</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Type d'utilisateur -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vous êtes :</label>
                            <div class="flex flex-wrap gap-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="user_type" value="candidat" checked class="text-primary focus:ring-primary">
                                    <span class="ml-2 text-gray-600">Candidat</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="user_type" value="employeur" class="text-primary focus:ring-primary">
                                    <span class="ml-2 text-gray-600">Employeur</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="user_type" value="organisme" class="text-primary focus:ring-primary">
                                    <span class="ml-2 text-gray-600">Organisme de formation</span>
                                </label>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <textarea id="message" name="message" rows="5" required minlength="10"
                                    class="block w-full rounded-lg border-gray-300 bg-gray-50 border focus:border-primary focus:ring-2 focus:ring-primary focus:bg-white transition-all p-4"
                                    placeholder="Décrivez votre demande en détail..."></textarea>
                            </div>
                            <p class="text-xs text-gray-400 mt-1 text-right">Minimum 10 caractères</p>
                        </div>

                        <!-- Pièce jointe -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pièce jointe (CV, Document)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary transition-colors cursor-pointer bg-gray-50">
                                <div class="space-y-1 text-center">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-blue-500 focus-within:outline-none">
                                            <span>Télécharger un fichier</span>
                                            <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                        </label>
                                        <p class="pl-1">ou glisser-déposer</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, PDF jusqu'à 5MB</p>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox Confidentialité -->
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="privacy" name="privacy" type="checkbox" required class="focus:ring-primary h-4 w-4 text-primary border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="privacy" class="font-medium text-gray-700">J'accepte la <a href="#" class="text-primary hover:underline">politique de confidentialité</a> <span class="text-red-500">*</span></label>
                            </div>
                        </div>

                        <!-- Bouton Submit -->
                        <button type="submit" id="submitBtn" class="w-full bg-secondary hover:bg-emerald-600 text-white font-bold py-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <span>Envoyer le message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>

                        <!-- Message de succès (caché par défaut) -->
                        <div id="successMessage" class="hidden bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 text-center">
                            <i class="fas fa-check-circle text-2xl mb-2"></i>
                            <p class="font-bold">Message envoyé avec succès !</p>
                            <p class="text-sm">Nous vous répondrons sous 24-48h.</p>
                        </div>

                    </form>
                </div>
            </section>

            <!-- B. COLONNE DROITE (Infos Contact - 40%) -->
            <aside class="w-full lg:w-2/5 space-y-6">

                <!-- Carte Temps de réponse -->
                <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl flex items-center gap-4">
                    <div class="bg-white p-3 rounded-full text-primary shadow-sm">
                        <i class="far fa-clock text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-dark">Temps de réponse</h3>
                        <p class="text-sm text-gray-600">Moyenne : 24-48 heures ouvrées</p>
                    </div>
                </div>

                <!-- Coordonnées -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <h3 class="text-xl font-bold mb-6 text-dark">Nos Coordonnées</h3>

                    <div class="space-y-6">
                        <!-- Adresse -->
                        <div class="flex items-start gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Notre Bureau</h4>
                                <p class="text-gray-600 text-sm mb-1">Bonanjo, Douala, Cameroun</p>
                                <a href="https://maps.google.com/?q=Douala,Cameroun" target="_blank" class="text-primary text-sm font-medium hover:underline">Voir sur Google Maps &rarr;</a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Email</h4>
                                <a href="mailto:contact@fkbfkamerlink.cm" class="text-gray-600 text-sm hover:text-primary transition-colors break-all">contact@fkbfkamerlink.cm</a>
                            </div>
                        </div>

                        <!-- Téléphone -->
                        <div class="flex items-start gap-4 group">
                            <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Téléphone</h4>
                                <a href="tel:+237600000000" class="text-gray-600 text-sm hover:text-primary transition-colors block">+237 6XX XXX XXX</a>
                                <p class="text-xs text-gray-400 mt-1">Lun-Ven, 8h00 - 17h00</p>
                            </div>
                        </div>
                    </div>

                    <!-- Réseaux Sociaux -->
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-dark mb-4">Suivez-nous</h4>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors shadow-md">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-blue-400 text-white flex items-center justify-center hover:bg-blue-500 transition-colors shadow-md">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center hover:bg-blue-800 transition-colors shadow-md">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-pink-600 text-white flex items-center justify-center hover:bg-pink-700 transition-colors shadow-md">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Support Alternatif -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <h3 class="text-lg font-bold mb-4 text-dark">Besoin d'aide immédiate ?</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button class="flex flex-col items-center justify-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-comments text-primary text-xl mb-2"></i>
                            <span class="text-xs font-medium text-gray-700">Chat en direct</span>
                        </button>
                        <button class="flex flex-col items-center justify-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-book text-primary text-xl mb-2"></i>
                            <span class="text-xs font-medium text-gray-700">Centre d'aide</span>
                        </button>
                    </div>
                </div>

            </aside>
        </div>

        <!-- 4. SECTION CARTE DE LOCALISATION -->
        <section class="mt-16">
            <h2 class="text-2xl font-bold text-center mb-6">Où Nous Trouver</h2>
            <div class="w-full h-96 rounded-2xl overflow-hidden shadow-lg border border-gray-200 relative">
                <!-- Iframe Google Maps centrée sur Douala -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63465.67893456789!2d9.65!3d4.05!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1061100000000001%3A0x123456789abcdef!2sDouala%2C%20Cameroun!5e0!3m2!1sfr!2scm!4v1620000000000!5m2!1sfr!2scm"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    title="Carte de localisation FKBF KamerLink">
                </iframe>
                <!-- Overlay optionnel pour le style -->
                <div class="absolute bottom-4 left-4 bg-white px-4 py-2 rounded-lg shadow-md text-sm font-bold text-dark">
                    <i class="fas fa-map-pin text-primary mr-2"></i>Douala, Cameroun
                </div>
            </div>
        </section>

        <!-- 5. SECTION FAQ RAPIDE -->
        <section class="mt-20 max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-center mb-8">Questions Fréquentes</h2>

            <div class="space-y-4">
                <!-- Question 1 -->
                <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800 flex items-center gap-3">
                            <i class="far fa-question-circle text-primary"></i>
                            Comment créer un compte sur FKBF KamerLink ?
                        </span>
                        <i class="fas fa-plus text-gray-400 faq-icon"></i>
                    </button>
                    <div class="faq-answer bg-gray-50 px-6">
                        <div class="py-4 text-gray-600 text-sm leading-relaxed">
                            Cliquez sur le bouton "S'inscrire" en haut à droite de la page d'accueil. Remplissez le formulaire avec vos informations personnelles, confirmez votre adresse email, et votre profil sera créé instantanément.
                            <br><a href="#" class="text-primary font-medium text-xs mt-2 inline-block">En savoir plus &rarr;</a>
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800 flex items-center gap-3">
                            <i class="far fa-question-circle text-primary"></i>
                            La plateforme est-elle gratuite ?
                        </span>
                        <i class="fas fa-plus text-gray-400 faq-icon"></i>
                    </button>
                    <div class="faq-answer bg-gray-50 px-6">
                        <div class="py-4 text-gray-600 text-sm leading-relaxed">
                            Oui, FKBF KamerLink est entièrement gratuit pour les candidats qui cherchent un emploi ou un stage. Les employeurs bénéficient également d'un nombre limité d'offres gratuites.
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800 flex items-center gap-3">
                            <i class="far fa-question-circle text-primary"></i>
                            Comment postuler à une offre ?
                        </span>
                        <i class="fas fa-plus text-gray-400 faq-icon"></i>
                    </button>
                    <div class="faq-answer bg-gray-50 px-6">
                        <div class="py-4 text-gray-600 text-sm leading-relaxed">
                            Une fois connecté, recherchez l'offre qui vous intéresse. Sur la page de détail, cliquez sur le bouton "Postuler". Vous pourrez alors joindre votre CV et une lettre de motivation si nécessaire.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. CALL-TO-ACTION FINAL -->
        <section class="mt-20 bg-gradient-to-r from-primary to-blue-600 rounded-2xl p-8 md:p-12 text-center text-white shadow-lg relative overflow-hidden">
            <!-- Décoration de fond -->
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>

            <div class="relative z-10">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Rejoignez des milliers d'utilisateurs satisfaits</h2>
                <p class="text-blue-100 mb-8 max-w-2xl mx-auto">Créez votre compte gratuitement et commencez dès aujourd'hui votre recherche d'opportunités au Cameroun.</p>
                <button class="bg-white text-primary font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors shadow-md transform hover:-translate-y-1 duration-300">
                    Créer un compte gratuit
                </button>
            </div>
        </section>

    </main>

@endsection

@push('scripts')
<script>
        // 1. Gestion de l'accordéon FAQ
        function toggleFaq(button) {
            const item = button.parentElement;
            const isActive = item.classList.contains('active');

            // Fermer tous les autres
            document.querySelectorAll('.faq-item').forEach(el => {
                el.classList.remove('active');
            });

            // Ouvrir celui cliqué s'il n'était pas actif
            if (!isActive) {
                item.classList.add('active');
            }
        }

        // 2. Simulation d'envoi de formulaire
        const form = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const successMessage = document.getElementById('successMessage');
        const btnContent = submitBtn.innerHTML;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Validation HTML5 native gérée par le navigateur grâce aux attributs 'required'
            if (form.checkValidity()) {
                // État de chargement
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<div class="loader"></div> Envoi en cours...';
                submitBtn.classList.add('opacity-75', 'cursor-not-allowed');

                // Simulation délai réseau (2 secondes)
                setTimeout(() => {
                    // Reset bouton
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = btnContent;
                    submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');

                    // Afficher message succès
                    successMessage.classList.remove('hidden');
                    form.reset();

                    // Scroll vers le message de succès
                    successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });

                    // Cacher le message après 5 secondes
                    setTimeout(() => {
                        successMessage.classList.add('hidden');
                    }, 8000);
                }, 2000);
            }
        });

        // 3. Gestion simple du fichier upload (affichage du nom)
        const fileInput = document.getElementById('file-upload');
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileName = this.files[0].name;
                const label = this.parentElement.querySelector('span');
                if(label) label.textContent = fileName;
            }
        });
    </script>
@endpush
