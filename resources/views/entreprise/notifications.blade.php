@extends('entreprise.layouts.app')

@section('title', 'Dashboard Entreprise')

@section('content')

    <!-- Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 tracking-tight">Notifications</h1>
                    <p class="mt-1.5 text-slate-600 text-sm sm:text-base">Suivez vos alertes et mises à jour importantes</p>
                </div>

                <button id="markAllRead"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-sky-600 text-white font-medium rounded-xl hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-400/40 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
                    {{ $notifications->where('read_at', null)->count() === 0 ? 'disabled' : '' }}>
                    <i class="ri-check-double-line text-lg"></i>
                    Tout marquer comme lu
                </button>
            </div>
        </div>
    </header>

    <!-- Filtres -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex flex-wrap items-center gap-6">
                    <!-- Type -->
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-slate-700 whitespace-nowrap">Type</span>
                        <div class="inline-flex bg-slate-100 rounded-xl p-1">
                            <button
                                class="filter-type px-4 py-2 text-sm font-medium rounded-lg transition-all active bg-sky-600 text-white shadow-sm"
                                data-type="all">Tous</button>
                            <button
                                class="filter-type px-4 py-2 text-sm font-medium rounded-lg transition-all hover:bg-slate-200"
                                data-type="candidature">Candidatures</button>
                            <button
                                class="filter-type px-4 py-2 text-sm font-medium rounded-lg transition-all hover:bg-slate-200"
                                data-type="message">Messages</button>
                            <button
                                class="filter-type px-4 py-2 text-sm font-medium rounded-lg transition-all hover:bg-slate-200"
                                data-type="profil">Profil</button>
                        </div>
                    </div>

                    <!-- Période -->
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-slate-700 whitespace-nowrap">Période</span>
                        <div class="inline-flex bg-slate-100 rounded-xl p-1">
                            <button
                                class="filter-date px-4 py-2 text-sm font-medium rounded-lg transition-all active bg-sky-600 text-white shadow-sm"
                                data-period="today">Aujourd'hui</button>
                            <button
                                class="filter-date px-4 py-2 text-sm font-medium rounded-lg transition-all hover:bg-slate-200"
                                data-period="week">Semaine</button>
                            <button
                                class="filter-date px-4 py-2 text-sm font-medium rounded-lg transition-all hover:bg-slate-200"
                                data-period="month">Mois</button>
                        </div>
                    </div>
                </div>

                <!-- Recherche -->
                <div class="relative w-full lg:w-80">
                    <i class="ri-search-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input id="searchInput" type="text" placeholder="Rechercher une notification..."
                        class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-300/40 outline-none transition">
                </div>
            </div>
        </div>
    </section>

    <!-- Liste des notifications -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div id="notificationsContainer"
            class="bg-white rounded-2xl shadow-sm border border-slate-200 divide-y divide-slate-100">

            @forelse ($notifications as $notification)
                <div class="notification-item group relative px-6 py-5 hover:bg-sky-50/60 transition-colors duration-200"
                    data-id="{{ $notification->id }}" data-read="{{ $notification->read_at ? '1' : '0' }}"
                    data-type="{{ $notification->data['type'] ?? 'autre' }}"
                    data-date="{{ $notification->created_at->isToday() ? 'today' : ($notification->created_at->greaterThan(now()->subDays(7)) ? 'week' : 'older') }}"
                    data-text="{{ strtolower($notification->data['message'] ?? '') }}">

                    <div class="flex items-start gap-5">
                        <div class="flex-shrink-0 mt-1">
                            <div
                                class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center ring-1 ring-sky-100/70">
                                <i class="ri-notification-3-line text-sky-600 text-xl"></i>
                            </div>
                        </div>

                        <div class="flex-1 min-w-0 space-x-1">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <p class="text-slate-800 font-medium leading-relaxed line-clamp-2">
                                        {{ $notification->data['message'] ?? 'Notification sans contenu' }}
                                    </p>
                                    <div class="mt-2.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                                        <span class="flex items-center gap-1.5">
                                            <i class="ri-time-line"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if (isset($notification->data['type']))
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-50 text-sky-700">
                                                {{ ucfirst($notification->data['type']) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div
                                    class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    @if (!$notification->read_at)
                                        <span class="w-2.5 h-2.5 bg-sky-500 rounded-full flex-shrink-0"></span>
                                    @endif

                                    <button class="context-menu-btn p-2 rounded-lg hover:bg-slate-100 transition"
                                        data-id="{{ $notification->id }}">
                                        <i class="ri-more-2-fill text-slate-500 text-lg"></i>
                                    </button>

                                    <div
                                        class="context-menu absolute right-0 top-10 w-52 bg-white rounded-xl shadow-lg border border-slate-200 py-2 z-30 hidden origin-top-right transition-all duration-150 scale-95">
                                        <button
                                            class="mark-read-btn w-full text-left px-5 py-2.5 text-sm text-slate-700 hover:bg-slate-50 flex items-center gap-3"
                                            data-action="toggle-read" data-id="{{ $notification->id }}">
                                            <i class="ri-check-line text-lg"></i>
                                            <span
                                                class="read-text">{{ $notification->read_at ? 'Marquer non lu' : 'Marquer lu' }}</span>
                                        </button>
                                        <button
                                            class="delete-btn w-full text-left px-5 py-2.5 text-sm text-rose-600 hover:bg-rose-50 flex items-center gap-3"
                                            data-action="delete" data-id="{{ $notification->id }}">
                                            <i class="ri-delete-bin-line text-lg"></i>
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
                    <i class="ri-notification-off-line text-6xl text-slate-300 mb-6 block"></i>
                    <p class="text-lg font-medium text-slate-700">Aucune notification pour le moment</p>
                    <p class="mt-2">Vous serez averti dès qu'il y aura du nouveau.</p>
                </div>
            @endforelse
        </div>

        <div id="emptyFilteredState"
            class="hidden bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center mt-6">
            <i class="ri-filter-3-line text-6xl text-slate-300 mb-6 block"></i>
            <h3 class="text-xl font-semibold text-slate-700 mb-3">Aucun résultat</h3>
            <p class="text-slate-600">Ajustez les filtres ou la recherche pour voir d'autres notifications.</p>
        </div>
    </main>

    <!-- Modal suppression -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-slate-900/60 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-5 shadow-xl">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center">
                    <i class="ri-delete-bin-6-line text-rose-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800">Confirmer la suppression</h3>
            </div>
            <p class="text-slate-600 mb-8">Cette action est irréversible. La notification sera supprimée définitivement.</p>
            <div class="flex justify-end gap-4">
                <button id="cancelDelete"
                    class="px-6 py-2.5 text-slate-700 font-medium hover:bg-slate-100 rounded-xl transition">Annuler</button>
                <button id="confirmDelete"
                    class="px-6 py-2.5 bg-rose-600 text-white font-medium rounded-xl hover:bg-rose-700 transition flex items-center gap-2">
                    <i class="ri-delete-bin-line"></i>
                    Supprimer
                </button>
            </div>
        </div>
    </div>


@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // ──────────────────────────────────────────────
            // Sélecteurs
            // ──────────────────────────────────────────────
            const typeBtns = document.querySelectorAll('.filter-type');
            const periodBtns = document.querySelectorAll('.filter-date');
            const searchInput = document.getElementById('searchInput');
            const items = document.querySelectorAll('.notification-item');
            const container = document.getElementById('notificationsContainer');
            const emptyFiltered = document.getElementById('emptyFilteredState');
            const markAllBtn = document.getElementById('markAllRead');
            const modal = document.getElementById('deleteConfirmModal');
            const confirmDelete = document.getElementById('confirmDelete');
            const cancelDelete = document.getElementById('cancelDelete');

            let toDeleteId = null;

            // ──────────────────────────────────────────────
            // Filtrage
            // ──────────────────────────────────────────────
            function applyFilters() {
                const term = searchInput.value.toLowerCase().trim();
                const activeType = document.querySelector('.filter-type.active')?.dataset.type || 'all';
                const activePeriod = document.querySelector('.filter-date.active')?.dataset.period || 'today';

                let visible = 0;

                items.forEach(item => {
                    const matchType = activeType === 'all' || item.dataset.type === activeType;
                    const matchPeriod = activePeriod === 'today' ? item.dataset.date === 'today' :
                        activePeriod === 'week' ? ['today', 'week'].includes(item.dataset.date) : true;
                    const matchSearch = term === '' || item.dataset.text.includes(term);

                    const show = matchType && matchPeriod && matchSearch;
                    item.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                container.style.display = visible > 0 ? '' : 'none';
                emptyFiltered.classList.toggle('hidden', visible > 0);
            }

            typeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    typeBtns.forEach(b => b.classList.remove('active', 'bg-indigo-600',
                        'text-white', 'shadow-sm'));
                    btn.classList.add('active', 'bg-indigo-600', 'text-white', 'shadow-sm');
                    applyFilters();
                });
            });

            periodBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    periodBtns.forEach(b => b.classList.remove('active', 'bg-indigo-600',
                        'text-white', 'shadow-sm'));
                    btn.classList.add('active', 'bg-indigo-600', 'text-white', 'shadow-sm');
                    applyFilters();
                });
            });

            searchInput.addEventListener('input', applyFilters);

            // ──────────────────────────────────────────────
            // Menu contextuel
            // ──────────────────────────────────────────────
            document.addEventListener('click', e => {
                // Fermer tous les menus si clic ailleurs
                if (!e.target.closest('.context-menu') && !e.target.closest('.context-menu-btn')) {
                    document.querySelectorAll('.context-menu').forEach(m => m.classList.add('hidden'));
                }
            });

            document.querySelectorAll('.context-menu-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.stopPropagation();
                    const menu = btn.nextElementSibling;
                    const isOpen = !menu.classList.contains('hidden');

                    // Fermer tous les autres
                    document.querySelectorAll('.context-menu').forEach(m => m.classList.add(
                        'hidden'));

                    if (!isOpen) {
                        menu.classList.remove('hidden');
                        menu.classList.remove('scale-95');
                        menu.classList.add('scale-100');
                    }
                });
            });

            // ──────────────────────────────────────────────
            // Actions (toggle read / delete)
            // ──────────────────────────────────────────────
            document.querySelectorAll('.mark-read-btn, .delete-btn').forEach(btn => {
                btn.addEventListener('click', async function(e) {
                    e.stopPropagation();
                    const id = this.dataset.id;
                    const action = this.dataset.action;
                    const item = document.querySelector(`.notification-item[data-id="${id}"]`);

                    if (action === 'toggle-read') {
                        const currentlyRead = item.dataset.read === '1';
                        const endpoint = currentlyRead ? '/notifications/unread' :
                            '/notifications/read';

                        try {
                            const res = await fetch(endpoint, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    id
                                })
                            });

                            if (res.ok) {
                                item.dataset.read = currentlyRead ? '0' : '1';
                                const dot = item.querySelector('.bg-indigo-500');
                                if (dot) dot.classList.toggle('hidden', !currentlyRead);

                                const text = item.querySelector('.read-text');
                                if (text) text.textContent = currentlyRead ? 'Marquer lu' :
                                    'Marquer non lu';

                                // Optionnel : refresh markAllRead disabled state
                                const unreadCount = document.querySelectorAll(
                                    '.notification-item[data-read="0"]').length;
                                markAllBtn.disabled = unreadCount === 0;
                            }
                        } catch (err) {
                            console.error('Erreur mark read/unread', err);
                        }

                    } else if (action === 'delete') {
                        toDeleteId = id;
                        modal.classList.remove('hidden');
                    }

                    // Fermer menu
                    this.closest('.context-menu').classList.add('hidden');
                });
            });

            // Confirmation suppression
            confirmDelete.addEventListener('click', async () => {
                if (!toDeleteId) return;
                const item = document.querySelector(`.notification-item[data-id="${toDeleteId}"]`);

                try {
                    const res = await fetch(`/notifications/${toDeleteId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'Accept': 'application/json'
                        }
                    });

                    if (res.ok) {
                        item.remove();
                        applyFilters();

                        // Vérifier s'il reste des notifications non lues
                        const unread = document.querySelectorAll('.notification-item[data-read="0"]')
                            .length;
                        markAllBtn.disabled = unread === 0;

                        modal.classList.add('hidden');
                        toDeleteId = null;
                    }
                } catch (err) {
                    console.error('Erreur suppression', err);
                }
            });

            cancelDelete.addEventListener('click', () => {
                modal.classList.add('hidden');
                toDeleteId = null;
            });

            // Tout marquer lu
            markAllBtn.addEventListener('click', async () => {
                if (markAllBtn.disabled) return;

                if (!confirm('Marquer toutes les notifications comme lues ?')) return;

                try {
                    const res = await fetch('/notifications/mark-all-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });

                    if (res.ok) {
                        document.querySelectorAll('.notification-item[data-read="0"]').forEach(item => {
                            item.dataset.read = '1';
                            const dot = item.querySelector('.bg-indigo-500');
                            if (dot) dot.classList.add('hidden');
                            const text = item.querySelector('.read-text');
                            if (text) text.textContent = 'Marquer non lu';
                        });
                        markAllBtn.disabled = true;
                    }
                } catch (err) {
                    console.error('Erreur mark all read', err);
                }
            });

            // Init
            applyFilters();
        });
    </script>
@endsection
