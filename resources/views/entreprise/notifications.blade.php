@extends('entreprise.layouts.app')

@section('title', 'Notifications')

@section('content')

    {{-- ── Header ── --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 tracking-tight">
                        Notifications
                    </h1>
                    <p class="mt-1.5 text-slate-600 text-sm">
                        Suivez vos alertes et mises à jour importantes
                        @if ($notifications->where('read_at', null)->count() > 0)
                            —
                            <span class="font-semibold text-blue-600">
                                {{ $notifications->where('read_at', null)->count() }} non lue(s)
                            </span>
                        @endif
                    </p>
                </div>

                <button id="markAllRead"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5
                           bg-sky-600 text-white font-medium rounded-xl hover:bg-sky-700
                           focus:outline-none focus:ring-2 focus:ring-sky-400/40
                           transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed
                           whitespace-nowrap"
                    {{ $notifications->where('read_at', null)->count() === 0 ? 'disabled' : '' }}>
                    <span class="material-symbols-outlined text-base">done_all</span>
                    Tout marquer comme lu
                </button>
            </div>
        </div>
    </header>

    {{-- ── Filtres ── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex flex-wrap items-center gap-6">
                    {{-- Filtre type --}}
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-slate-700 whitespace-nowrap">Type</span>
                        <div class="inline-flex bg-slate-100 rounded-xl p-1 gap-1">
                            <button class="filter-type px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all bg-sky-600 text-white shadow-sm"
                                data-type="all">Tous</button>
                            <button class="filter-type px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-type="candidature">Candidatures</button>
                            <button class="filter-type px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-type="message">Messages</button>
                            <button class="filter-type px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-type="profil">Profil</button>
                        </div>
                    </div>

                    {{-- Filtre période --}}
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-slate-700 whitespace-nowrap">Période</span>
                        <div class="inline-flex bg-slate-100 rounded-xl p-1 gap-1">
                            <button class="filter-date px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all bg-sky-600 text-white shadow-sm"
                                data-period="all">Tout</button>
                            <button class="filter-date px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-period="today">Aujourd'hui</button>
                            <button class="filter-date px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-period="week">Semaine</button>
                            <button class="filter-date px-4 py-2 text-sm font-medium rounded-lg
                                           transition-all text-slate-600 hover:bg-slate-200"
                                data-period="month">Mois</button>
                        </div>
                    </div>
                </div>

                {{-- Recherche --}}
                <div class="relative w-full lg:w-80">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2
                                 text-slate-400 text-sm">search</span>
                    <input id="searchInput" type="text"
                           placeholder="Rechercher une notification..."
                           class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200
                                  rounded-xl text-sm focus:border-sky-400
                                  focus:ring-2 focus:ring-sky-300/40 outline-none transition">
                </div>
            </div>
        </div>
    </section>

    {{-- ── Liste des notifications ── --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">

        <div id="notificationsContainer"
             class="bg-white rounded-2xl shadow-sm border border-slate-200 divide-y divide-slate-100">

            @forelse ($notifications as $notification)
                @php
                    $isRead   = !is_null($notification->read_at);
                    $typeKey  = $notification->data['type'] ?? 'autre';
                    $message  = $notification->data['message'] ?? 'Notification';

                    $dateKey  = $notification->created_at->isToday() ? 'today'
                        : ($notification->created_at->greaterThan(now()->subDays(7)) ? 'week'
                        : ($notification->created_at->greaterThan(now()->subDays(30)) ? 'month'
                        : 'older'));

                    $iconMap  = [
                        'candidature' => 'description',
                        'message'     => 'chat',
                        'profil'      => 'person',
                    ];
                    $icon     = $iconMap[$typeKey] ?? 'notifications';
                @endphp

                <div class="notification-item group relative px-6 py-5
                            hover:bg-sky-50/60 transition-colors duration-200
                            {{ $isRead ? '' : 'bg-blue-50/30' }}"
                     data-id="{{ $notification->id }}"
                     data-read="{{ $isRead ? '1' : '0' }}"
                     data-type="{{ $typeKey }}"
                     data-date="{{ $dateKey }}"
                     data-text="{{ strtolower($message) }}">

                    <div class="flex items-start gap-5">

                        {{-- Icône --}}
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center
                                        ring-1
                                        {{ $isRead
                                            ? 'bg-slate-50 ring-slate-100'
                                            : 'bg-sky-50 ring-sky-100' }}">
                                <span class="material-symbols-outlined
                                             {{ $isRead ? 'text-slate-400' : 'text-sky-600' }}">
                                    {{ $icon }}
                                </span>
                            </div>
                        </div>

                        {{-- Contenu --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <p class="text-slate-800 font-medium leading-relaxed line-clamp-2
                                              {{ $isRead ? 'opacity-70' : '' }}">
                                        {{ $message }}
                                    </p>
                                    <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-xs">schedule</span>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if ($typeKey !== 'autre')
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                                         bg-sky-50 text-sky-700">
                                                {{ ucfirst($typeKey) }}
                                            </span>
                                        @endif
                                        @if (!$isRead)
                                            <span class="w-2 h-2 bg-sky-500 rounded-full inline-block
                                                         notif-dot"></span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Menu contextuel --}}
                                <div class="relative flex-shrink-0">
                                    <button class="context-menu-btn p-2 rounded-lg
                                                   hover:bg-slate-100 transition
                                                   opacity-0 group-hover:opacity-100"
                                            data-id="{{ $notification->id }}">
                                        <span class="material-symbols-outlined text-slate-500 text-base">
                                            more_horiz
                                        </span>
                                    </button>

                                    <div class="context-menu absolute right-0 top-10 w-52 bg-white
                                                rounded-xl shadow-lg border border-slate-200
                                                py-2 z-30 hidden">
                                        <button class="mark-read-btn w-full text-left px-5 py-2.5
                                                       text-sm text-slate-700 hover:bg-slate-50
                                                       flex items-center gap-3"
                                                data-action="toggle-read"
                                                data-id="{{ $notification->id }}">
                                            <span class="material-symbols-outlined text-base">
                                                {{ $isRead ? 'mark_email_unread' : 'mark_email_read' }}
                                            </span>
                                            <span class="read-text">
                                                {{ $isRead ? 'Marquer non lu' : 'Marquer lu' }}
                                            </span>
                                        </button>
                                        <button class="delete-btn w-full text-left px-5 py-2.5
                                                       text-sm text-rose-600 hover:bg-rose-50
                                                       flex items-center gap-3"
                                                data-action="delete"
                                                data-id="{{ $notification->id }}">
                                            <span class="material-symbols-outlined text-base">
                                                delete
                                            </span>
                                            Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="py-24 text-center text-slate-500">
                    <span class="material-symbols-outlined text-6xl text-slate-300 mb-6 block">
                        notifications_off
                    </span>
                    <p class="text-lg font-medium text-slate-700">Aucune notification pour le moment</p>
                    <p class="mt-2 text-sm">Vous serez averti dès qu'il y aura du nouveau.</p>
                </div>
            @endforelse
        </div>

        {{-- État vide après filtrage --}}
        <div id="emptyFilteredState"
             class="hidden bg-white rounded-2xl shadow-sm border border-slate-200
                    p-12 text-center mt-6">
            <span class="material-symbols-outlined text-6xl text-slate-300 mb-6 block">
                filter_list_off
            </span>
            <h3 class="text-xl font-semibold text-slate-700 mb-3">Aucun résultat</h3>
            <p class="text-slate-600 text-sm">
                Ajustez les filtres ou la recherche pour voir d'autres notifications.
            </p>
        </div>
    </main>

    {{-- ── Modal suppression ── --}}
    <div id="deleteConfirmModal"
         class="fixed inset-0 bg-slate-900/60 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-5 shadow-xl">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-rose-600 text-2xl">delete</span>
                </div>
                <h3 class="text-xl font-semibold text-slate-800">Confirmer la suppression</h3>
            </div>
            <p class="text-slate-600 mb-8 text-sm">
                Cette action est irréversible. La notification sera supprimée définitivement.
            </p>
            <div class="flex justify-end gap-4">
                <button id="cancelDelete"
                    class="px-6 py-2.5 text-slate-700 font-medium hover:bg-slate-100
                           rounded-xl transition text-sm">
                    Annuler
                </button>
                <button id="confirmDelete"
                    class="px-6 py-2.5 bg-rose-600 text-white font-medium rounded-xl
                           hover:bg-rose-700 transition flex items-center gap-2 text-sm">
                    <span class="material-symbols-outlined text-base">delete</span>
                    Supprimer
                </button>
            </div>
        </div>
    </div>

    {{-- ── Toast feedback ── --}}
    <div id="notifToast"
         class="hidden fixed bottom-6 right-6 bg-slate-800 text-white text-sm
                font-medium px-5 py-3 rounded-xl shadow-lg z-50 flex items-center gap-2">
        <span class="material-symbols-outlined text-base text-green-400">check_circle</span>
        <span id="notifToastMsg"></span>
    </div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    var CSRF       = document.querySelector('meta[name="csrf-token"]').content;
    var toDeleteId = null;

    // ── Sélecteurs ──────────────────────────────────────────
    var typeBtns       = document.querySelectorAll('.filter-type');
    var periodBtns     = document.querySelectorAll('.filter-date');
    var searchInput    = document.getElementById('searchInput');
    var items          = document.querySelectorAll('.notification-item');
    var container      = document.getElementById('notificationsContainer');
    var emptyFiltered  = document.getElementById('emptyFilteredState');
    var markAllBtn     = document.getElementById('markAllRead');
    var modal          = document.getElementById('deleteConfirmModal');
    var confirmDeleteBtn = document.getElementById('confirmDelete');
    var cancelDeleteBtn  = document.getElementById('cancelDelete');

    // ── Filtrage ─────────────────────────────────────────────
    function applyFilters() {
        var term        = searchInput.value.toLowerCase().trim();
        var activeType  = document.querySelector('.filter-type.active-filter')?.dataset.type || 'all';
        var activePeriod = document.querySelector('.filter-date.active-filter')?.dataset.period || 'all';

        var visible = 0;

        items.forEach(function (item) {
            var matchType   = activeType === 'all' || item.dataset.type === activeType;
            var matchPeriod = activePeriod === 'all'   ? true
                : activePeriod === 'today' ? item.dataset.date === 'today'
                : activePeriod === 'week'  ? ['today', 'week'].includes(item.dataset.date)
                : activePeriod === 'month' ? ['today', 'week', 'month'].includes(item.dataset.date)
                : true;
            var matchSearch = term === '' || item.dataset.text.includes(term);

            var show = matchType && matchPeriod && matchSearch;
            item.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        container.style.display   = visible > 0 ? '' : 'none';
        emptyFiltered.classList.toggle('hidden', visible > 0);
    }

    // Boutons filtre type
    typeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            typeBtns.forEach(function (b) {
                b.classList.remove('active-filter', 'bg-sky-600', 'text-white', 'shadow-sm');
                b.classList.add('text-slate-600');
            });
            this.classList.add('active-filter', 'bg-sky-600', 'text-white', 'shadow-sm');
            this.classList.remove('text-slate-600');
            applyFilters();
        });
    });

    // Boutons filtre période
    periodBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            periodBtns.forEach(function (b) {
                b.classList.remove('active-filter', 'bg-sky-600', 'text-white', 'shadow-sm');
                b.classList.add('text-slate-600');
            });
            this.classList.add('active-filter', 'bg-sky-600', 'text-white', 'shadow-sm');
            this.classList.remove('text-slate-600');
            applyFilters();
        });
    });

    // Initialiser les boutons actifs par défaut
    document.querySelector('.filter-type')?.classList.add('active-filter');
    document.querySelector('.filter-date')?.classList.add('active-filter');

    searchInput.addEventListener('input', applyFilters);

    // ── Menu contextuel ───────────────────────────────────────
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.context-menu') && !e.target.closest('.context-menu-btn')) {
            document.querySelectorAll('.context-menu').forEach(function (m) {
                m.classList.add('hidden');
            });
        }
    });

    document.querySelectorAll('.context-menu-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var menu   = this.nextElementSibling;
            var isOpen = !menu.classList.contains('hidden');

            document.querySelectorAll('.context-menu').forEach(function (m) {
                m.classList.add('hidden');
            });

            if (!isOpen) menu.classList.remove('hidden');
        });
    });

    // ── Toggle lu / non lu ────────────────────────────────────
    document.querySelectorAll('.mark-read-btn').forEach(function (btn) {
        btn.addEventListener('click', async function (e) {
            e.stopPropagation();
            var id   = this.dataset.id;
            var item = document.querySelector('.notification-item[data-id="' + id + '"]');
            var isRead = item.dataset.read === '1';
            var endpoint = isRead
                ? '/entreprise/notifications/unread'
                : '/entreprise/notifications/read';

            try {
                var res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ id }),
                    credentials: 'same-origin',
                });

                if (res.ok) {
                    item.dataset.read = isRead ? '0' : '1';

                    // Style fond
                    item.classList.toggle('bg-blue-50/30', !isRead);

                    // Point bleu
                    var dot = item.querySelector('.notif-dot');
                    if (isRead) {
                        // Devenu non lu — ajouter point
                        if (!dot) {
                            var newDot = document.createElement('span');
                            newDot.className = 'w-2 h-2 bg-sky-500 rounded-full inline-block notif-dot';
                            item.querySelector('.flex.flex-wrap').appendChild(newDot);
                        }
                    } else {
                        // Devenu lu — supprimer point
                        dot?.remove();
                    }

                    // Texte bouton
                    var readText = this.querySelector('.read-text');
                    if (readText) {
                        readText.textContent = isRead ? 'Marquer lu' : 'Marquer non lu';
                    }

                    // État bouton "Tout marquer lu"
                    var unreadCount = document.querySelectorAll(
                        '.notification-item[data-read="0"]'
                    ).length;
                    markAllBtn.disabled = unreadCount === 0;

                    showToast(isRead ? 'Marquée comme non lue' : 'Marquée comme lue');
                }
            } catch (err) {
                console.error('Erreur toggle read:', err);
            }

            this.closest('.context-menu').classList.add('hidden');
        });
    });

    // ── Suppression ───────────────────────────────────────────
    document.querySelectorAll('.delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            toDeleteId = this.dataset.id;
            modal.classList.remove('hidden');
            this.closest('.context-menu').classList.add('hidden');
        });
    });

    confirmDeleteBtn.addEventListener('click', async function () {
        if (!toDeleteId) return;

        try {
            var res = await fetch('/entreprise/notifications/' + toDeleteId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });

            if (res.ok) {
                var item = document.querySelector(
                    '.notification-item[data-id="' + toDeleteId + '"]'
                );

                // Animation suppression
                item.style.transition = 'all 0.2s ease';
                item.style.opacity    = '0';
                item.style.height     = item.offsetHeight + 'px';
                setTimeout(function () {
                    item.style.height  = '0';
                    item.style.padding = '0';
                    setTimeout(function () { item.remove(); applyFilters(); }, 200);
                }, 200);

                // MAJ bouton "tout marquer lu"
                var unread = document.querySelectorAll(
                    '.notification-item[data-read="0"]'
                ).length;
                markAllBtn.disabled = unread === 0;

                modal.classList.add('hidden');
                toDeleteId = null;
                showToast('Notification supprimée');
            }
        } catch (err) {
            console.error('Erreur suppression:', err);
        }
    });

    cancelDeleteBtn.addEventListener('click', function () {
        modal.classList.add('hidden');
        toDeleteId = null;
    });

    // ── Tout marquer comme lu ─────────────────────────────────
    markAllBtn.addEventListener('click', async function () {
        if (this.disabled) return;

        try {
            var res = await fetch('/entreprise/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });

            if (res.ok) {
                document.querySelectorAll('.notification-item[data-read="0"]').forEach(function (item) {
                    item.dataset.read = '1';
                    item.classList.remove('bg-blue-50/30');
                    item.querySelector('.notif-dot')?.remove();

                    var readText = item.querySelector('.read-text');
                    if (readText) readText.textContent = 'Marquer non lu';
                });

                markAllBtn.disabled = true;
                showToast('Toutes les notifications marquées comme lues');
            }
        } catch (err) {
            console.error('Erreur mark all read:', err);
        }
    });

    // ── Toast ─────────────────────────────────────────────────
    function showToast(message) {
        var toast   = document.getElementById('notifToast');
        var msgEl   = document.getElementById('notifToastMsg');
        msgEl.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        setTimeout(function () {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 3000);
    }

    // Init filtres
    applyFilters();
});
</script>
@endsection