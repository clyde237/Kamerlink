@extends('entreprise.layouts.app')

@section('title', 'Candidatures Entreprise')

@section('content')

    <main class="p-3">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Candidatures</h1>
                <p class="text-gray-600 mt-1">Gérez toutes les candidatures reçues pour vos offres d'emploi</p>
            </div>
            <button
                class="bg-[#00bcd4] text-white px-4 py-2 rounded-[10px] font-medium hover:bg-[#00bcd4]/90 transition-colors flex items-center \!rounded-[8px] whitespace-nowrap">
                <div class="w-5 h-5 flex items-center justify-center mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#ffffff">
                        <path
                            d="M480-320 280-520l56-58 104 104v-326h80v326l104-104 56 58-200 200ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z" />
                    </svg>
                </div>
                Exporter les données
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-[10px] shadow-[4px] border border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Total Candidatures</div>
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</div>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-[10px] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#2563eb">
                            <path
                                d="M440-280h320v-22q0-45-44-71.5T600-400q-72 0-116 26.5T440-302v22Zm160-160q33 0 56.5-23.5T680-520q0-33-23.5-56.5T600-600q-33 0-56.5 23.5T520-520q0 33 23.5 56.5T600-440ZM160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Nouvelles</div>
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['nouveau'] }}</div>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#ca8a04">
                            <path
                                d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm320-280L160-640v400h640v-400L480-440Zm0-80 320-200H160l320 200ZM160-640v-80 480-400Z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">En cours</div>
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['en_cours'] }}</div>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#ea580c">
                            <path
                                d="m612-292 56-56-148-148v-184h-80v216l172 172ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-400Zm0 320q133 0 226.5-93.5T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 133 93.5 226.5T480-160Z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 mb-1">Acceptées</div>
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['accepte'] }}</div>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#16a34a">
                            <path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-[10px] shadow-[4px] border border-gray-200 p-4 mb-6">
            <div class="flex items-center justify-between flex-shrink">
                <div class="flex items-center space-x-4">
                    {{-- <div class="flex bg-gray-100 rounded-lg p-1">
                        <button
                            class="px-4 py-2 text-sm font-medium text-white bg-[#00bcd4] rounded-[12px] transition-colors \!rounded-[8px] whitespace-nowrap"
                            data-status-filter="all">Tous</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-status-filter="nouveau">Nouveau</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-status-filter="en-cours">En cours</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-status-filter="accepte">Accepté</button>
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors !rounded-button whitespace-nowrap"
                            data-status-filter="refuse">Refusé</button>
                    </div> --}}

                    <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
    <button
        class="filtre-cand px-4 py-2 text-sm font-medium rounded-md transition-all
               bg-[#00bcd4] text-white"
        data-status-filter="all">Tous</button>
    <button
        class="filtre-cand px-4 py-2 text-sm font-medium rounded-md transition-all
               text-gray-600 hover:text-gray-800"
        data-status-filter="nouveau">Nouveau</button>
    <button
        class="filtre-cand px-4 py-2 text-sm font-medium rounded-md transition-all
               text-gray-600 hover:text-gray-800"
        data-status-filter="en-cours">En cours</button>
    <button
        class="filtre-cand px-4 py-2 text-sm font-medium rounded-md transition-all
               text-gray-600 hover:text-gray-800"
        data-status-filter="accepte">Accepté</button>
    <button
        class="filtre-cand px-4 py-2 text-sm font-medium rounded-md transition-all
               text-gray-600 hover:text-gray-800"
        data-status-filter="refuse">Refusé</button>
</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Candidat</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poste
                                Candidaté</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                                Candidature</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CV
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($candidatures as $candidature)
                            <tr class="hover:bg-gray-50" data-status="{{ $candidature->statut }}"
                                data-position="{{ $candidature->offre->title }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="ri-user-fill text-blue-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $candidature->candidat->user->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">{{ $candidature->candidat->user->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $candidature->offre->title }}</div>
                                    <div class="text-sm text-gray-500">{{ $candidature->offre->contract_type }} •
                                        {{ $candidature->offre->ville }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $candidature->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'nouveau' => 'bg-yellow-100 text-yellow-800',
                                            'en-cours' => 'bg-orange-100 text-orange-800',
                                            'accepte' => 'bg-green-100 text-green-800',
                                            'refuse' => 'bg-red-100 text-red-800',
                                        ];
                                        $statusLabels = [
                                            'nouveau' => 'Nouveau',
                                            'en-cours' => 'En cours',
                                            'accepte' => 'Accepté',
                                            'refuse' => 'Refusé',
                                        ];
                                    @endphp
                                    <span
                                        class="{{ $statusColors[$candidature->statut] }} text-xs font-medium px-3 py-1 rounded-full">
                                        {{ $statusLabels[$candidature->statut] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($candidature->cv_path)
                                        <a href="{{ Storage::url($candidature->cv_path) }}" target="_blank"
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center !rounded-button whitespace-nowrap">
                                            <div class="w-4 h-4 flex items-center justify-center mr-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="24px"
                                                    viewBox="0 -960 960 960" width="24px" fill="#2563eb">
                                                    <path
                                                        d="M160-120v-80h640v80H160Zm320-160L280-480l56-56 104 104v-408h80v408l104-104 56 56-200 200Z" />
                                                </svg>
                                            </div>
                                            Télécharger
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-sm">Aucun CV</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="viewDetails({{ $candidature->id }})"
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium !rounded-button whitespace-nowrap">
                                            Détails
                                        </button>
                                        @if ($candidature->statut === 'nouveau' || $candidature->statut === 'en-cours')
                                            <button onclick="updateStatus({{ $candidature->id }}, 'accepte')"
                                                class="text-green-600 hover:text-green-800 text-sm font-medium !rounded-button whitespace-nowrap">
                                                Accepter
                                            </button>
                                            <button onclick="updateStatus({{ $candidature->id }}, 'refuse')"
                                                class="text-red-600 hover:text-red-800 text-sm font-medium !rounded-button whitespace-nowrap">
                                                Refuser
                                            </button>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Candidature {{ $statusLabels[$candidature->statut] }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Aucune candidature pour le moment
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-500">
                    Affichage de {{ $candidatures->firstItem() ?? 0 }} à {{ $candidatures->lastItem() ?? 0 }} sur
                    {{ $candidatures->total() }} candidatures
                </div>
                <div class="flex items-center space-x-2">
                    {{ $candidatures->links() }}
                </div>
            </div>
        </div>
    </main>


    {{-- @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                /* ══════════════════════════════════════════════════════
                   FILTRES STATUT (côté client — instantané)
                ══════════════════════════════════════════════════════ */
                const filterBtns = document.querySelectorAll('[data-status-filter]');
                const rows = document.querySelectorAll('tbody tr[data-status]');

                filterBtns.forEach(btn => {
                    btn.addEventListener('click', function() {

                        // ── Style actif ──
                        filterBtns.forEach(b => {
                            b.classList.remove('text-white', 'bg-[#00bcd4]');
                            b.classList.add('text-gray-600');
                        });
                        this.classList.remove('text-gray-600');
                        this.classList.add('text-white', 'bg-[#00bcd4]');

                        const filtre = this.dataset.statusFilter;

                        // ── Filtrer les lignes ──
                        let visible = 0;
                        rows.forEach(row => {
                            const statut = row.dataset.status;
                            const show = filtre === 'all' || statut === filtre;
                            row.style.display = show ? '' : 'none';
                            if (show) visible++;
                        });

                        // ── Message vide si aucun résultat ──
                        const tbody = document.querySelector('tbody');
                        const emptyEl = document.getElementById('emptyFilterMsg');

                        if (visible === 0) {
                            if (!emptyEl) {
                                const tr = document.createElement('tr');
                                tr.id = 'emptyFilterMsg';
                                tr.innerHTML = `
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-4xl text-gray-200">
                                    search_off
                                </span>
                                <p class="text-sm">Aucune candidature avec ce statut</p>
                            </div>
                        </td>`;
                                tbody.appendChild(tr);
                            }
                        } else {
                            emptyEl?.remove();
                        }

                        // ── Mettre à jour le compteur affiché ──
                        mettreAJourCompteur(visible, filtre);
                    });
                });

                function mettreAJourCompteur(visible, filtre) {
                    const total = rows.length;
                    const compteur = document.querySelector('.px-6.py-4.border-t .text-sm.text-gray-500');
                    if (!compteur) return;

                    if (filtre === 'all') {
                        // Laisser la pagination gérer
                    } else {
                        compteur.textContent = `${visible} candidature(s) avec le statut "${getLabelStatut(filtre)}"`;
                    }
                }

                function getLabelStatut(statut) {
                    const labels = {
                        'nouveau': 'Nouveau',
                        'en-cours': 'En cours',
                        'accepte': 'Accepté',
                        'refuse': 'Refusé',
                    };
                    return labels[statut] || statut;
                }

                /* ══════════════════════════════════════════════════════
                   MISE À JOUR STATUT (Accepter / Refuser)
                ══════════════════════════════════════════════════════ */
                window.updateStatus = async function(id, statut) {
                    const labels = {
                        'accepte': 'accepter',
                        'refuse': 'refuser',
                        'en-cours': 'mettre en cours'
                    };
                    if (!confirm(`Voulez-vous ${labels[statut] || statut} cette candidature ?`)) return;

                    try {
                        const res = await fetch(`/entreprise/candidatures/${id}/statut`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                statut
                            }),
                            credentials: 'same-origin',
                        });

                        const data = await res.json();

                        if (data.success) {
                            // ── Mettre à jour la ligne sans recharger ──
                            const row = document.querySelector(`tr[data-status]`);
                            mettreAJourLigne(id, statut);
                            showToast('Statut mis à jour avec succès', 'bg-green-600');
                        } else {
                            showToast(data.message || 'Erreur', 'bg-red-600');
                        }
                    } catch (err) {
                        console.error(err);
                        showToast('Erreur réseau', 'bg-red-600');
                    }
                };

                function mettreAJourLigne(id, nouveauStatut) {
                    // Trouver la ligne via le bouton cliqué
                    const btn = document.querySelector(`button[onclick="updateStatus(${id}, '${nouveauStatut}')"]`);
                    if (!btn) {
                        location.reload();
                        return;
                    }

                    const row = btn.closest('tr');
                    if (!row) return;

                    // Mettre à jour data-status
                    row.dataset.status = nouveauStatut;

                    // Mettre à jour le badge statut
                    const badgeColors = {
                        'nouveau': 'bg-yellow-100 text-yellow-800',
                        'en-cours': 'bg-orange-100 text-orange-800',
                        'accepte': 'bg-green-100 text-green-800',
                        'refuse': 'bg-red-100 text-red-800',
                    };
                    const badgeLabels = {
                        'nouveau': 'Nouveau',
                        'en-cours': 'En cours',
                        'accepte': 'Accepté',
                        'refuse': 'Refusé',
                    };

                    const badge = row.querySelector('td:nth-child(4) span');
                    if (badge) {
                        badge.className = `${badgeColors[nouveauStatut]} text-xs font-medium px-3 py-1 rounded-full`;
                        badge.textContent = badgeLabels[nouveauStatut];
                    }

                    // Mettre à jour les boutons d'action
                    const actionsTd = row.querySelector('td:last-child div');
                    if (actionsTd) {
                        if (nouveauStatut === 'accepte' || nouveauStatut === 'refuse') {
                            actionsTd.innerHTML = `
                    <button onclick="viewDetails(${id})"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Détails
                    </button>
                    <span class="text-gray-400 text-sm ml-2">
                        Candidature ${badgeLabels[nouveauStatut]}
                    </span>`;
                        }
                    }
                }

                /* ══════════════════════════════════════════════════════
                   MODAL DÉTAILS CANDIDATURE
                ══════════════════════════════════════════════════════ */
                window.viewDetails = async function(id) {
                    try {
                        const res = await fetch(`/entreprise/candidatures/${id}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                            },
                            credentials: 'same-origin',
                        });
                        const data = await res.json();

                        // Remplir le modal de détails (supposant qu'il existe dans le partial)
                        const modal = document.getElementById('candidatureDetailsModal');
                        if (modal) {
                            // Remplir les champs du modal
                            document.getElementById('detailNom')?.setText(data.candidat?.user?.name || '—');
                            document.getElementById('detailOffre')?.setText(data.offre?.title || '—');
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        }
                    } catch (err) {
                        console.error('Erreur chargement détails:', err);
                    }
                };

                /* ══════════════════════════════════════════════════════
                   TOAST
                ══════════════════════════════════════════════════════ */
                function showToast(message, bgClass = 'bg-green-600') {
                    let toast = document.getElementById('candidatureToast');
                    if (!toast) {
                        toast = document.createElement('div');
                        toast.id = 'candidatureToast';
                        document.body.appendChild(toast);
                    }
                    toast.textContent = message;
                    toast.className = `fixed top-5 right-5 ${bgClass} text-white px-4 py-3
                           rounded-xl shadow-lg text-sm font-medium z-50 transition-all`;
                    toast.classList.remove('hidden');
                    setTimeout(() => toast.classList.add('hidden'), 3000);
                }
            });
        </script>
    @endpush --}}


    <script id="filtres-candidatures">
document.addEventListener('DOMContentLoaded', function () {

    // ── Filtres statut ────────────────────────────────────────
    document.querySelectorAll('.filtre-cand').forEach(btn => {
        btn.addEventListener('click', function () {

            // Style actif
            document.querySelectorAll('.filtre-cand').forEach(b => {
                b.classList.remove('bg-[#00bcd4]', 'text-white');
                b.classList.add('text-gray-600');
            });
            this.classList.remove('text-gray-600');
            this.classList.add('bg-[#00bcd4]', 'text-white');

            const filtre = this.dataset.statusFilter;
            const rows   = document.querySelectorAll('tbody tr[data-status]');
            let visible  = 0;

            rows.forEach(row => {
                const show = filtre === 'all' || row.dataset.status === filtre;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            // Message si aucun résultat
            const tbody   = document.querySelector('tbody');
            const emptyEl = document.getElementById('emptyFilterMsg');

            if (visible === 0) {
                if (!emptyEl) {
                    const tr = document.createElement('tr');
                    tr.id    = 'emptyFilterMsg';
                    tr.innerHTML = `
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-4xl text-gray-200">
                                    search_off
                                </span>
                                <p class="text-sm">Aucune candidature avec ce statut</p>
                            </div>
                        </td>`;
                    tbody.appendChild(tr);
                }
            } else {
                document.getElementById('emptyFilterMsg')?.remove();
            }
        });
    });

    // ── Accepter / Refuser ────────────────────────────────────
    window.updateStatus = async function (id, statut) {
        const labels = { accepte: 'accepter', refuse: 'refuser', 'en-cours': 'mettre en cours' };
        if (!confirm(`Voulez-vous ${labels[statut]} cette candidature ?`)) return;

        try {
            const res  = await fetch(`/entreprise/candidatures/${id}/statut`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ statut }),
                credentials: 'same-origin',
            });
            const data = await res.json();

            if (data.success) {
                mettreAJourLigne(id, statut);
                showToast('Statut mis à jour avec succès');
            } else {
                showToast(data.message || 'Erreur', 'bg-red-600');
            }
        } catch (err) {
            console.error(err);
            showToast('Erreur réseau', 'bg-red-600');
        }
    };

    function mettreAJourLigne(id, nouveauStatut) {
        // Trouver la ligne via n'importe quel bouton qui contient l'id
        let row = null;
        document.querySelectorAll('tbody tr[data-status]').forEach(tr => {
            if (tr.innerHTML.includes(`updateStatus(${id},`)) row = tr;
        });
        if (!row) { location.reload(); return; }

        const badgeColors = {
            'nouveau'  : 'bg-yellow-100 text-yellow-800',
            'en-cours' : 'bg-orange-100 text-orange-800',
            'accepte'  : 'bg-green-100 text-green-800',
            'refuse'   : 'bg-red-100 text-red-800',
        };
        const badgeLabels = {
            'nouveau'  : 'Nouveau',
            'en-cours' : 'En cours',
            'accepte'  : 'Accepté',
            'refuse'   : 'Refusé',
        };

        // Mise à jour data-status
        row.dataset.status = nouveauStatut;

        // Badge statut (4ème colonne)
        const badge = row.querySelector('td:nth-child(4) span');
        if (badge) {
            badge.className = `${badgeColors[nouveauStatut]} text-xs font-medium px-3 py-1 rounded-full`;
            badge.textContent = badgeLabels[nouveauStatut];
        }

        // Boutons action (dernière colonne)
        const actionsTd = row.querySelector('td:last-child div');
        if (actionsTd && (nouveauStatut === 'accepte' || nouveauStatut === 'refuse')) {
            actionsTd.innerHTML = `
                <button onclick="viewDetails(${id})"
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Détails
                </button>
                <span class="text-gray-400 text-sm ml-2">
                    Candidature ${badgeLabels[nouveauStatut]}
                </span>`;
        }
    }

    // ── Toast ─────────────────────────────────────────────────
    function showToast(message, bgClass = 'bg-green-600') {
        let toast = document.getElementById('candToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'candToast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.className   = `fixed top-5 right-5 ${bgClass} text-white px-4 py-3
                             rounded-xl shadow-lg text-sm font-medium z-50`;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 3000);
    }
});
</script>

    @include('entreprise.partials.candidature-details-modal')
@endsection
