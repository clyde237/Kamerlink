@extends('candidat.layouts.app')

@section('title', 'Notifications')

@section('content')

    <!-- Header de la page -->
    <div class="bg-white shadow-sm border-b border-gray-200 px-8 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                <p class="text-gray-600 mt-1">Gérez vos alertes et messages importants</p>
            </div>
            <button class="bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors flex items-center rounded-button whitespace-nowrap" id="markAllRead">
                <div class="w-4 h-4 flex items-center justify-center mr-2">
                    <i class="ri-check-double-line"></i>
                </div>
                Tout marquer comme lu
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="mx-8 mt-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-gray-700">Type :</span>
                        <div class="flex bg-gray-100 rounded-lg p-1">
                            <button class="px-3 py-1 text-sm font-medium rounded-lg filter-btn active bg-primary text-white" data-filter="all">Tous</button>
                            <button class="px-3 py-1 text-sm font-medium rounded-lg filter-btn" data-filter="candidatures">Candidatures</button>
                            <button class="px-3 py-1 text-sm font-medium rounded-lg filter-btn" data-filter="messages">Messages</button>
                            <button class="px-3 py-1 text-sm font-medium rounded-lg filter-btn" data-filter="profil">Profil</button>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-gray-700">Période :</span>
                        <div class="flex bg-gray-100 rounded-lg p-1">
                            <button class="px-3 py-1 text-sm font-medium rounded-lg date-filter-btn active bg-primary text-white" data-date="today">Aujourd'hui</button>
                            <button class="px-3 py-1 text-sm font-medium rounded-lg date-filter-btn" data-date="week">Cette semaine</button>
                            <button class="px-3 py-1 text-sm font-medium rounded-lg date-filter-btn" data-date="month">Ce mois</button>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="ri-search-line text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" placeholder="Rechercher..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm w-64" id="searchNotifications">
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des notifications -->
    <div class="mx-8 mt-6 mb-12">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 divide-y divide-gray-200" id="notificationsList">

            <!-- Notification non lue - exemple -->
            <div class="notification-item hover:bg-gray-50 transition-colors" data-type="candidatures" data-date="today" data-read="false">
                <div class="flex items-start p-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="ri-file-user-line text-blue-600 text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 mb-1">Nouvelle candidature reçue</h3>
                                <p class="text-gray-700 mb-2">Sophie Martin a postulé pour le poste de Designer UX/UI Senior...</p>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="ri-time-line mr-1"></i>
                                    <span>Il y a 15 minutes</span>
                                    <span class="mx-2">•</span>
                                    <span class="text-blue-600">Candidatures</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 ml-4">
                                <div class="w-2 h-2 bg-primary rounded-full"></div>
                                <div class="relative">
                                    <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 rounded-lg notification-menu-btn">
                                        <i class="ri-more-line"></i>
                                    </button>
                                    <div class="notification-menu absolute right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg py-1 z-20 w-48 hidden">
                                        <button class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 mark-read-btn">Marquer comme lu</button>
                                        <button class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50 delete-btn">Supprimer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notification lue - autre exemple -->
            <div class="notification-item hover:bg-gray-50 transition-colors opacity-75" data-type="profil" data-date="week" data-read="true">
                <div class="flex items-start p-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="ri-user-settings-line text-purple-600 text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 mb-1">Mise à jour de profil</h3>
                                <p class="text-gray-700 mb-2">Pierre Kamga a mis à jour ses compétences et ajouté de nouvelles certifications...</p>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="ri-time-line mr-1"></i>
                                    <span>Il y a 4 heures</span>
                                    <span class="mx-2">•</span>
                                    <span class="text-purple-600">Profil</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 ml-4">
                                <div class="relative">
                                    <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 rounded-lg notification-menu-btn">
                                        <i class="ri-more-line"></i>
                                    </button>
                                    <div class="notification-menu absolute right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg py-1 z-20 w-48 hidden">
                                        <button class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 mark-unread-btn">Marquer comme non lu</button>
                                        <button class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50 delete-btn">Supprimer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ajoute ici les autres notifications de la même façon -->

        </div>

        <!-- État vide -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center hidden" id="emptyState">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ri-notification-off-line text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune notification</h3>
            <p class="text-gray-600">Vous n'avez aucune notification correspondant aux filtres sélectionnés.</p>
        </div>
    </div>

    <!-- Modal de confirmation suppression -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden" id="deleteModal">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                    <i class="ri-delete-bin-line text-red-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Supprimer la notification</h3>
            </div>
            <p class="text-gray-600 mb-6">Êtes-vous sûr de vouloir supprimer cette notification ? Cette action est irréversible.</p>
            <div class="flex justify-end space-x-3">
                <button class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 rounded-button whitespace-nowrap" id="cancelDelete">Annuler</button>
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 rounded-button whitespace-nowrap" id="confirmDelete">Supprimer</button>
            </div>
        </div>
    </div>

@endsection


@section('scripts')
    <script>
        // Ton script de filtrage (copie-colle celui que tu avais)
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const dateFilterBtns = document.querySelectorAll('.date-filter-btn');
            const notificationItems = document.querySelectorAll('.notification-item');
            const emptyState = document.getElementById('emptyState');
            const notificationsList = document.getElementById('notificationsList');
            const searchInput = document.getElementById('searchNotifications');

            let activeTypeFilter = 'all';
            let activeDateFilter = 'today';

            function updateFilters() {
                let visibleCount = 0;
                const searchTerm = searchInput.value.toLowerCase();

                notificationItems.forEach(item => {
                    const itemType = item.dataset.type;
                    const itemDate = item.dataset.date;
                    const itemText = item.textContent.toLowerCase();

                    const typeMatch = activeTypeFilter === 'all' || itemType === activeTypeFilter;
                    const dateMatch = activeDateFilter === 'today' ? itemDate === 'today' :
                                      activeDateFilter === 'week' ? ['today', 'week'].includes(itemDate) : true;
                    const searchMatch = searchTerm === '' || itemText.includes(searchTerm);

                    if (typeMatch && dateMatch && searchMatch) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                notificationsList.style.display = visibleCount === 0 ? 'none' : 'block';
                emptyState.style.display = visibleCount === 0 ? 'block' : 'hidden';
            }

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterBtns.forEach(b => b.classList.remove('active', 'bg-primary', 'text-white'));
                    this.classList.add('active', 'bg-primary', 'text-white');
                    activeTypeFilter = this.dataset.filter;
                    updateFilters();
                });
            });

            dateFilterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    dateFilterBtns.forEach(b => b.classList.remove('active', 'bg-primary', 'text-white'));
                    this.classList.add('active', 'bg-primary', 'text-white');
                    activeDateFilter = this.dataset.date;
                    updateFilters();
                });
            });

            searchInput.addEventListener('input', updateFilters);

            // État initial
            updateFilters();
        });
    </script>

    <!-- Script des actions sur notifications (marquer lu / supprimer) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ... ton code pour les menus contextuels, markAllRead, modal suppression ...
            // (copie le script notification-actions que tu avais)
        });
    </script>

@endsection