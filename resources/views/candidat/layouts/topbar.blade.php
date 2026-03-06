{{-- <header class="fixed top-0 left-64 right-0 h-16 bg-white border-b flex items-center px-4 py-4 justify-between">
    <div class="flex-1 max-w-1[24px]">
        <form action="#" class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-[0px]">
                <span class="material-symbols-outlined text-gray-400">search</span>
            </div>
            <input type="search" placeholder="Rechercher..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-[16px] focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
        </form>
    </div>

    <div class="flex items-center space-x-4 ml-8">
        <button
            class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined">filter_alt</span>
        </button>
        <button
            class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg relative">
            <span class="material-symbols-outlined">notifications</span>
            <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></div>
        </button>
        <button
            class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined">settings</span>
        </button>
    </div>
</header> --}}


<header class="fixed top-0 left-64 right-0 h-16 bg-white border-b flex items-center px-4 py-4 justify-between z-40">

    {{-- ── Barre de recherche ── --}}
    <div class="flex-1 max-w-md relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <span class="material-symbols-outlined text-gray-400 text-sm">search</span>
        </div>
        <input
            type="search"
            id="globalSearch"
            placeholder="Rechercher une offre, une entreprise..."
            autocomplete="off"
            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-2xl
                   focus:ring-2 focus:ring-blue-400 focus:border-transparent
                   text-sm outline-none transition">

        {{-- Dropdown résultats --}}
        <div id="searchDropdown"
             class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl
                    shadow-xl border border-gray-100 z-50 overflow-hidden max-h-96 overflow-y-auto">

            <div id="searchLoader"
                 class="hidden px-4 py-6 text-center text-gray-400">
                <span class="material-symbols-outlined animate-spin text-2xl text-blue-400">
                    progress_activity
                </span>
            </div>

            {{-- Résultats offres --}}
            <div id="searchOffresSection" class="hidden">
                <div class="px-4 py-2 bg-gray-50 border-b border-gray-100">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Offres</p>
                </div>
                <div id="searchOffresResults"></div>
            </div>

            {{-- Résultats entreprises --}}
            <div id="searchEntreprisesSection" class="hidden">
                <div class="px-4 py-2 bg-gray-50 border-b border-gray-100">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Entreprises</p>
                </div>
                <div id="searchEntreprisesResults"></div>
            </div>

            {{-- Aucun résultat --}}
            <div id="searchEmpty" class="hidden px-4 py-8 text-center text-gray-400">
                <span class="material-symbols-outlined text-3xl text-gray-200 block mb-2">search_off</span>
                <p class="text-sm">Aucun résultat trouvé</p>
            </div>

            {{-- Footer --}}
            <div id="searchFooter" class="hidden border-t border-gray-100 px-4 py-3">
                <a id="searchAllLink" href="#"
                   class="text-sm text-blue-600 font-semibold hover:underline flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                    Voir toutes les offres
                </a>
            </div>
        </div>
    </div>

    {{-- ── Boutons droite ── --}}
    <div class="flex items-center space-x-2 ml-6">

        {{-- Filtre --}}
        <button id="filterBtn"
            class="w-10 h-10 flex items-center justify-center text-gray-500
                   hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
            title="Filtres">
            <span class="material-symbols-outlined text-[20px]">filter_alt</span>
        </button>

        {{-- Notifications --}}
        <button id="notifBtn"
            class="w-10 h-10 flex items-center justify-center text-gray-500
                   hover:text-blue-600 hover:bg-blue-50 rounded-lg transition relative"
            title="Notifications">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
            @php
                $notifCount = Auth::user()->unreadNotifications()->count();
            @endphp
            @if ($notifCount > 0)
                <span id="notifBadge"
                      class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1
                             bg-red-500 text-white text-[9px] font-bold rounded-full
                             flex items-center justify-center">
                    {{ $notifCount > 9 ? '9+' : $notifCount }}
                </span>
            @endif
        </button>

        {{-- Paramètres → profil candidat --}}
        <a href="{{ route('candidat.profil') }}"
            class="w-10 h-10 flex items-center justify-center text-gray-500
                   hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
            title="Mon profil">
            <span class="material-symbols-outlined text-[20px]">settings</span>
        </a>
    </div>
</header>

{{-- ══════════════════════════════════════════════════════════════
     DROPDOWN NOTIFICATIONS CANDIDAT
══════════════════════════════════════════════════════════════ --}}
<div id="notifDropdown"
     class="hidden fixed top-16 right-4 w-80 bg-white rounded-2xl shadow-xl
            border border-gray-100 z-50 overflow-hidden">

    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-gray-800 text-sm">Notifications</h3>
        <button id="markAllReadBtn"
                class="text-[10px] text-blue-600 font-semibold hover:underline">
            Tout marquer comme lu
        </button>
    </div>

    <div id="notifList" class="max-h-72 overflow-y-auto divide-y divide-gray-50">
        <div class="px-4 py-6 text-center text-gray-400 text-sm">
            Chargement...
        </div>
    </div>

    <div class="px-4 py-3 border-t border-gray-100 text-center">
        <a href="{{ route('candidat.notifications') }}"
           class="text-sm text-blue-600 font-semibold hover:underline">
            Voir toutes les notifications
        </a>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════
     PANNEAU FILTRES OFFRES
══════════════════════════════════════════════════════════════ --}}
<div id="filterPanel"
     class="hidden fixed top-16 right-0 bottom-0 w-72 bg-white border-l border-gray-200
            shadow-xl z-40 flex flex-col">

    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-gray-800 text-sm">Filtrer les offres</h3>
        <button id="closeFilterPanel" class="text-gray-400 hover:text-gray-600">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto p-5 space-y-6">

        {{-- Type de contrat --}}
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                Type de contrat
            </p>
            <div class="space-y-2">
                @foreach (['Tous' => '', 'CDI' => 'CDI', 'CDD' => 'CDD', 'Stage' => 'Stage', 'Indépendant' => 'Indépendant'] as $label => $val)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="filterContrat"
                               value="{{ $val }}"
                               class="accent-blue-600"
                               {{ $val === '' ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Ville --}}
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                Ville
            </p>
            <select id="filterVille"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option value="">Toutes les villes</option>
                <option>Douala</option>
                <option>Yaoundé</option>
                <option>Bafoussam</option>
                <option>Garoua</option>
                <option>Bamenda</option>
                <option>Buea</option>
                <option>Limbé</option>
            </select>
        </div>

        {{-- Niveau d'études --}}
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                Niveau d'études
            </p>
            <div class="space-y-2">
                @foreach (['Tous' => '', 'Bac +3' => 'Bac +3 (Licence)', 'Bac +5' => 'Bac +5 (Master/Ingénieur)', 'Doctorat' => 'Doctorat', 'Sans diplôme' => 'Sans diplôme'] as $label => $val)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="filterNiveau"
                               value="{{ $val }}"
                               class="accent-blue-600"
                               {{ $val === '' ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Période --}}
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                Date de publication
            </p>
            <div class="space-y-2">
                @foreach (['Toutes' => '', 'Aujourd\'hui' => 'today', 'Cette semaine' => 'week', 'Ce mois' => 'month'] as $label => $val)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="filterPeriode"
                               value="{{ $val }}"
                               class="accent-blue-600"
                               {{ $val === '' ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Boutons action --}}
    <div class="p-4 border-t border-gray-100 flex gap-2">
        <button id="resetFilters"
            class="flex-1 py-2 border border-gray-200 rounded-xl text-sm
                   text-gray-600 hover:bg-gray-50 transition">
            Réinitialiser
        </button>
        <button id="applyFilters"
            class="flex-1 py-2 bg-blue-600 hover:bg-blue-700 text-white
                   rounded-xl text-sm font-bold transition">
            Appliquer
        </button>
    </div>
</div>

{{-- Overlay --}}
<div id="topbarOverlay" class="hidden fixed inset-0 z-30 bg-transparent"></div>

{{-- ══════════════════════════════════════════════════════════════
     JAVASCRIPT TOPBAR CANDIDAT
══════════════════════════════════════════════════════════════ --}}
<script>
(function () {
    var CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    /* ════════════════════════════════════════════════════
       RECHERCHE GLOBALE
    ════════════════════════════════════════════════════ */
    var searchInput    = document.getElementById('globalSearch');
    var searchDropdown = document.getElementById('searchDropdown');
    var searchLoader   = document.getElementById('searchLoader');
    var searchEmpty    = document.getElementById('searchEmpty');
    var searchFooter   = document.getElementById('searchFooter');
    var searchAllLink  = document.getElementById('searchAllLink');
    var searchTimer    = null;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        var query = this.value.trim();

        if (query.length < 2) {
            searchDropdown.classList.add('hidden');
            return;
        }

        searchDropdown.classList.remove('hidden');
        searchLoader.classList.remove('hidden');
        searchEmpty.classList.add('hidden');
        searchFooter.classList.add('hidden');
        document.getElementById('searchOffresSection').classList.add('hidden');
        document.getElementById('searchEntreprisesSection').classList.add('hidden');

        searchTimer = setTimeout(function () {
            lancerRecherche(query);
        }, 350);
    });

    async function lancerRecherche(query) {
        try {
            var res  = await fetch(
                '/candidat/search?q=' + encodeURIComponent(query),
                { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }
            );
            var data = await res.json();

            searchLoader.classList.add('hidden');

            var hasOffres      = data.offres?.length > 0;
            var hasEntreprises = data.entreprises?.length > 0;

            if (!hasOffres && !hasEntreprises) {
                searchEmpty.classList.remove('hidden');
                return;
            }

            // ── Offres ──
            if (hasOffres) {
                var offresSection  = document.getElementById('searchOffresSection');
                var offresResults  = document.getElementById('searchOffresResults');
                offresResults.innerHTML = data.offres.slice(0, 4).map(function (o) {
                    var contrat = escHtml(o.contract_type || '');
                    var ville   = escHtml(o.ville || '—');
                    return `
                        <a href="{{ route('candidat.offres') }}"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center
                                        text-blue-600 font-bold text-xs flex-shrink-0">
                                ${escHtml(o.title.substring(0, 1).toUpperCase())}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">
                                    ${escHtml(o.title)}
                                </p>
                                <p class="text-[10px] text-gray-400">
                                    ${contrat} • ${ville}
                                </p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-full flex-shrink-0
                                bg-green-100 text-green-700">
                                Postuler
                            </span>
                        </a>`;
                }).join('');
                offresSection.classList.remove('hidden');
            }

            // ── Entreprises ──
            if (hasEntreprises) {
                var entSection  = document.getElementById('searchEntreprisesSection');
                var entResults  = document.getElementById('searchEntreprisesResults');
                entResults.innerHTML = data.entreprises.slice(0, 3).map(function (e) {
                    return `
                        <a href="{{ route('candidat.offres') }}"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center
                                        text-gray-600 font-bold text-xs flex-shrink-0">
                                ${escHtml((e.nom_entreprise || '?').substring(0, 2).toUpperCase())}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">
                                    ${escHtml(e.nom_entreprise || '—')}
                                </p>
                                <p class="text-[10px] text-gray-400">
                                    ${e.offres_count || 0} offre(s) active(s)
                                </p>
                            </div>
                        </a>`;
                }).join('');
                entSection.classList.remove('hidden');
            }

            searchAllLink.href = '/candidat/offres?q=' + encodeURIComponent(query);
            searchFooter.classList.remove('hidden');

        } catch (err) {
            console.error('Erreur recherche:', err);
            searchLoader.classList.add('hidden');
            searchEmpty.classList.remove('hidden');
        }
    }

    // Fermer en cliquant ailleurs
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
            searchDropdown.classList.add('hidden');
        }
    });

    // Entrée → page offres avec filtre
    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var q = this.value.trim();
            if (q.length >= 2) {
                window.location.href = '/candidat/offres?q=' + encodeURIComponent(q);
            }
        }
    });

    /* ════════════════════════════════════════════════════
       NOTIFICATIONS
    ════════════════════════════════════════════════════ */
    var notifBtn      = document.getElementById('notifBtn');
    var notifDropdown = document.getElementById('notifDropdown');
    var notifLoaded   = false;

    notifBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = !notifDropdown.classList.contains('hidden');
        fermerTout();
        if (!isOpen) {
            notifDropdown.classList.remove('hidden');
            if (!notifLoaded) chargerNotifications();
        }
    });

    async function chargerNotifications() {
        try {
            var res  = await fetch('/candidat/notifications?format=json', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
            });
            var data = await res.json();
            notifLoaded = true;

            var list = document.getElementById('notifList');

            if (!data.notifications?.length) {
                list.innerHTML = `
                    <div class="px-4 py-8 text-center text-gray-400">
                        <span class="material-symbols-outlined text-3xl text-gray-200 block mb-2">
                            notifications_off
                        </span>
                        <p class="text-sm">Aucune notification</p>
                    </div>`;
                return;
            }

            var iconMap = {
                'candidature': 'description',
                'message'    : 'chat',
                'profil'     : 'person',
            };

            list.innerHTML = data.notifications.slice(0, 6).map(function (n) {
                var icon    = iconMap[n.data?.type] || 'notifications';
                var isRead  = !!n.read_at;
                var message = n.data?.message || 'Nouvelle notification';
                return `
                    <div class="px-4 py-3 hover:bg-gray-50 transition
                                ${isRead ? '' : 'bg-blue-50/40'}">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center
                                        flex-shrink-0 mt-0.5
                                        ${isRead ? 'bg-gray-100' : 'bg-blue-100'}">
                                <span class="material-symbols-outlined text-sm
                                             ${isRead ? 'text-gray-400' : 'text-blue-500'}">
                                    ${icon}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-gray-800 leading-snug">
                                    ${escHtml(message)}
                                </p>
                                <p class="text-[10px] text-gray-400 mt-0.5">
                                    ${n.created_at_diff || ''}
                                </p>
                            </div>
                            ${!isRead
                                ? '<div class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1"></div>'
                                : ''}
                        </div>
                    </div>`;
            }).join('');

        } catch (err) {
            console.error('Erreur notifs:', err);
        }
    }

    // Marquer tout comme lu
    document.getElementById('markAllReadBtn').addEventListener('click', async function () {
        try {
            await fetch('/candidat/notifications/mark-all-read', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            var badge = document.getElementById('notifBadge');
            if (badge) badge.remove();
            notifLoaded = false;
            chargerNotifications();
        } catch (err) {
            console.error(err);
        }
    });

    /* ════════════════════════════════════════════════════
       PANNEAU FILTRES
    ════════════════════════════════════════════════════ */
    var filterBtn   = document.getElementById('filterBtn');
    var filterPanel = document.getElementById('filterPanel');
    var overlay     = document.getElementById('topbarOverlay');

    filterBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = !filterPanel.classList.contains('hidden');
        fermerTout();
        if (!isOpen) {
            filterPanel.classList.remove('hidden');
            overlay.classList.remove('hidden');
        }
    });

    document.getElementById('closeFilterPanel').addEventListener('click', fermerTout);

    // Appliquer filtres → redirection vers offres avec paramètres
    document.getElementById('applyFilters').addEventListener('click', function () {
        var contrat = document.querySelector('input[name="filterContrat"]:checked')?.value ?? '';
        var ville   = document.getElementById('filterVille').value;
        var niveau  = document.querySelector('input[name="filterNiveau"]:checked')?.value ?? '';
        var periode = document.querySelector('input[name="filterPeriode"]:checked')?.value ?? '';

        var params = new URLSearchParams();
        if (contrat) params.set('contract_type', contrat);
        if (ville)   params.set('ville', ville);
        if (niveau)  params.set('education_level', niveau);
        if (periode) params.set('periode', periode);

        window.location.href = '/candidat/offres?' + params.toString();
    });

    // Réinitialiser
    document.getElementById('resetFilters').addEventListener('click', function () {
        document.querySelectorAll('input[name="filterContrat"]')[0].checked = true;
        document.querySelectorAll('input[name="filterNiveau"]')[0].checked  = true;
        document.querySelectorAll('input[name="filterPeriode"]')[0].checked  = true;
        document.getElementById('filterVille').value = '';
    });

    /* ════════════════════════════════════════════════════
       FERMER TOUT
    ════════════════════════════════════════════════════ */
    function fermerTout() {
        notifDropdown.classList.add('hidden');
        filterPanel.classList.add('hidden');
        overlay.classList.add('hidden');
        searchDropdown.classList.add('hidden');
    }

    overlay.addEventListener('click', fermerTout);
    document.addEventListener('click', function (e) {
        if (!notifBtn.contains(e.target)  && !notifDropdown.contains(e.target) &&
            !filterBtn.contains(e.target) && !filterPanel.contains(e.target)) {
            fermerTout();
        }
    });

    /* ════════════════════════════════════════════════════
       HELPER
    ════════════════════════════════════════════════════ */
    function escHtml(text) {
        if (!text) return '';
        return String(text).replace(/[&<>"']/g, function (m) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m];
        });
    }
})();
</script>