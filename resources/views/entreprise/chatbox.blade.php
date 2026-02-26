{{-- @extends('entreprise.layouts.apptest')
@section('content')
    <div class="flex-1 h-screen flex">
        <!-- Conversations Sidebar -->
        <div class="w-80 bg-white border-r border-gray-200 flex flex-col">
            <!-- Header -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Conversations</h2>
                    <button
                        class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center hover:bg-primary/90 !rounded-button whitespace-nowrap">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <x-ri-add-line />
                        </div>
                    </button>
                </div>
                <!-- Search -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-gray-400 text-sm">search</span>
                    </div>
                    <input type="text" placeholder="Rechercher des contacts..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm"
                        id="contactSearch" />
                </div>
            </div>

            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto">
                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100 bg-primary/5"
                    data-contact="Alexandre Dubois">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Alexandre Dubois
                            </div>
                            <div class="text-xs text-gray-500">14:32</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Merci pour votre retour sur ma candidature...
                        </div>
                    </div>
                    <div class="w-2 h-2 bg-primary rounded-full ml-2"></div>
                </div>

                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                    data-contact="Sophie Martin">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-purple-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Sophie Martin
                            </div>
                            <div class="text-xs text-gray-500">13:45</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Pouvez-vous me donner plus de détails sur le poste ?
                        </div>
                    </div>
                </div>

                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                    data-contact="Pierre Kamga">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-green-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-gray-400 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Pierre Kamga
                            </div>
                            <div class="text-xs text-gray-500">12:20</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Parfait, j'accepte votre proposition !
                        </div>
                    </div>
                </div>

                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                    data-contact="Marie Nkomo">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-red-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-gray-400 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Marie Nkomo
                            </div>
                            <div class="text-xs text-gray-500">11:15</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Je comprends votre décision. Merci.
                        </div>
                    </div>
                </div>

                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                    data-contact="Jean-Baptiste Fouda">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-indigo-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Jean-Baptiste Fouda
                            </div>
                            <div class="text-xs text-gray-500">10:30</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Bonjour, j'aimerais avoir des nouvelles...
                        </div>
                    </div>
                </div>

                <div class="conversation-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                    data-contact="Aminata Diallo">
                    <div class="relative mr-3">
                        <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-teal-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-medium text-gray-900 truncate">
                                Aminata Diallo
                            </div>
                            <div class="text-xs text-gray-500">09:45</div>
                        </div>
                        <div class="text-sm text-gray-600 truncate">
                            Merci pour l'entretien d'hier
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="flex-1 flex flex-col">
            <!-- Chat Header -->
            <div class="bg-white border-b border-gray-200 p-6 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="relative mr-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900" id="currentContactName">
                            Alexandre Dubois
                        </div>
                        <div class="text-sm text-green-600">En ligne</div>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="flex-1 overflow-y-auto p-6 bg-gray-50" id="messagesContainer">
                <div class="space-y-4">
                    <!-- Received Message -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                        </div>
                        <div class="flex-1">
                            <div class="bg-white rounded-lg p-4 shadow-sm max-w-md">
                                <p class="text-gray-800">
                                    Bonjour Monsieur William, j'espère que vous allez bien. Je
                                    vous écris concernant ma candidature pour le poste de
                                    Développeur Full Stack Senior.
                                </p>
                            </div>
                            <div class="text-xs text-gray-500 mt-1 ml-1">
                                Aujourd'hui à 14:28
                            </div>
                        </div>
                    </div>

                    <!-- Sent Message -->
                    <div class="flex items-start justify-end">
                        <div class="flex-1 flex justify-end">
                            <div class="bg-primary text-white rounded-lg p-4 shadow-sm max-w-md">
                                <p class="text-gray-700">
                                    Bonjour Alexandre, merci pour votre message. Nous avons
                                    bien reçu votre candidature et nous l'étudions
                                    actuellement.
                                </p>
                            </div>
                        </div>
                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center ml-3 flex-shrink-0">
                            <span class="material-symbols-outlined text-gray-600">person</span>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <div class="text-xs text-gray-500 mt-1 mr-1">
                            Aujourd'hui à 14:30
                        </div>
                    </div>

                    <!-- Received Message -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                        </div>
                        <div class="flex-1">
                            <div class="bg-white rounded-lg p-4 shadow-sm max-w-md">
                                <p class="text-gray-800">
                                    Merci pour votre retour rapide ! Pourriez-vous me donner
                                    une estimation du délai pour la suite du processus ?
                                </p>
                            </div>
                            <div class="text-xs text-gray-500 mt-1 ml-1">
                                Aujourd'hui à 14:32
                            </div>
                        </div>
                    </div>

                    <!-- Typing Indicator -->
                    <div class="flex items-start" id="typingIndicator" style="display: none">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                    style="animation-delay: 0.1s"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                    style="animation-delay: 0.2s"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Input -->
            <div class="bg-white border-t border-gray-200 p-6">
                <div class="flex items-end space-x-4">
                    <button
                        class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button whitespace-nowrap">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <span class="material-symbols-outlined">attach_file</span>
                        </div>
                    </button>
                    <div class="flex-1 relative">
                        <textarea placeholder="Tapez votre message..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg resize-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm"
                            rows="1" id="messageInput"></textarea>
                    </div>
                    <button
                        class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button whitespace-nowrap">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <span class="material-symbols-outlined">sticker</span>
                        </div>
                    </button>
                    <button
                        class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button whitespace-nowrap"
                        id="sendButton">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <span class="material-symbols-outlined">send</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Contact Info Sidebar -->
        <div class="w-80 bg-white border-l border-gray-200 flex flex-col">
            <!-- Contact Details -->
            <div class="p-6 border-b border-gray-200 text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-blue-600 text-4xl">person</span>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1" id="contactDetailName">
                    Alexandre Dubois
                </h3>
                <p class="text-sm text-gray-600 mb-2">alexandre.dubois@email.com</p>
                <div class="flex items-center justify-center text-sm text-green-600">
                    <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                    En ligne
                </div>
            </div>

            <!-- Contact Actions -->
            <div class="p-6 border-b border-gray-200">
                <div class="grid grid-cols-2 gap-3">
                    <button
                        class="flex flex-col items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 !rounded-button whitespace-nowrap">
                        <div class="w-8 h-8 flex items-center justify-center mb-2">
                            <span class="material-symbols-outlined text-gray-600">mail</span>
                        </div>
                        <span class="text-xs text-gray-600">Email</span>
                    </button>
                    <button
                        class="flex flex-col items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 !rounded-button whitespace-nowrap">
                        <div class="w-8 h-8 flex items-center justify-center mb-2">
                            <span class="material-symbols-outlined text-gray-600">person</span>
                        </div>
                        <span class="text-xs text-gray-600">Profil</span>
                    </button>
                </div>
            </div>

            <!-- Shared Content -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6 border-b border-gray-200">
                    <h4 class="font-medium text-gray-900 mb-4">Médias partagés</h4>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-gray-400">image</span>
                        </div>
                        <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-red-500">picture_as_pdf</span>
                        </div>
                        <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-500">description</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-b border-gray-200">
                    <h4 class="font-medium text-gray-900 mb-4">Documents</h4>
                    <div class="space-y-3">
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="w-8 h-8 flex items-center justify-center mr-3">
                                <span class="material-symbols-outlined text-red-500">picture_as_pdf</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    CV_Alexandre_Dubois.pdf
                                </div>
                                <div class="text-xs text-gray-500">2.3 MB</div>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="w-8 h-8 flex items-center justify-center mr-3">
                                <span class="material-symbols-outlined text-blue-500">description</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    Lettre_Motivation.docx
                                </div>
                                <div class="text-xs text-gray-500">1.1 MB</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <h4 class="font-medium text-gray-900 mb-4">Options</h4>
                    <div class="space-y-2">
                        <button
                            class="w-full flex items-center p-3 text-left hover:bg-gray-50 rounded-lg !rounded-button whitespace-nowrap">
                            <div class="w-5 h-5 flex items-center justify-center mr-3">
                                <span class="material-symbols-outlined text-gray-500">notifications_off</span>
                            </div>
                            <span class="text-sm text-gray-700">Couper les notifications</span>
                        </button>
                        <button
                            class="w-full flex items-center p-3 text-left hover:bg-gray-50 rounded-lg !rounded-button whitespace-nowrap">
                            <div class="w-5 h-5 flex items-center justify-center mr-3">
                                <span class="material-symbols-outlined text-red-500">delete</span>
                            </div>
                            <span class="text-sm text-red-600">Supprimer la conversation</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script id="conversation-switching">
        document.addEventListener("DOMContentLoaded", function() {
            const conversationItems =
                document.querySelectorAll(".conversation-item");
            const currentContactName =
                document.getElementById("currentContactName");
            const contactDetailName = document.getElementById("contactDetailName");

            conversationItems.forEach((item) => {
                item.addEventListener("click", function() {
                    conversationItems.forEach((conv) =>
                        conv.classList.remove("bg-primary/5")
                    );
                    this.classList.add("bg-primary/5");

                    const contactName = this.dataset.contact;
                    currentContactName.textContent = contactName;
                    contactDetailName.textContent = contactName;
                });
            });
        });
    </script>

    <script id="message-functionality">
        document.addEventListener("DOMContentLoaded", function() {
            const messageInput = document.getElementById("messageInput");
            const sendButton = document.getElementById("sendButton");
            const messagesContainer = document.getElementById("messagesContainer");
            const typingIndicator = document.getElementById("typingIndicator");

            function sendMessage() {
                const messageText = messageInput.value.trim();
                if (messageText === "") return;

                const messageDiv = document.createElement("div");
                messageDiv.className = "flex items-start justify-end";
                messageDiv.innerHTML = `
                    <div class="flex-1 flex justify-end">
                        <div class="bg-primary text-white rounded-lg p-4 shadow-sm max-w-md">
                            <p>${messageText}</p>
                        </div>
                    </div>
                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center ml-3 flex-shrink-0">
                        <i class="ri-user-fill text-gray-600 text-sm"></i>
                    </div>
                `;

                const timeDiv = document.createElement("div");
                timeDiv.className = "flex justify-end";
                timeDiv.innerHTML = `<div class="text-xs text-gray-500 mt-1 mr-1">Maintenant</div>`;

                const messagesArea = messagesContainer.querySelector(".space-y-4");
                messagesArea.appendChild(messageDiv);
                messagesArea.appendChild(timeDiv);

                messageInput.value = "";
                messagesContainer.scrollTop = messagesContainer.scrollHeight;

                setTimeout(() => {
                    typingIndicator.style.display = "flex";
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }, 1000);

                setTimeout(() => {
                    typingIndicator.style.display = "none";
                }, 3000);
            }

            sendButton.addEventListener("click", sendMessage);

            messageInput.addEventListener("keypress", function(e) {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            messageInput.addEventListener("input", function() {
                this.style.height = "auto";
                this.style.height = Math.min(this.scrollHeight, 120) + "px";
            });
        });
    </script>

    <script id="search-functionality">
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("contactSearch");
            const conversationItems =
                document.querySelectorAll(".conversation-item");

            searchInput.addEventListener("input", function() {
                const searchTerm = this.value.toLowerCase();

                conversationItems.forEach((item) => {
                    const contactName = item.dataset.contact.toLowerCase();
                    if (contactName.includes(searchTerm)) {
                        item.style.display = "flex";
                    } else {
                        item.style.display = "none";
                    }
                });
            });
        });
    </script>

    <script id="navigation-interactions">
        document.addEventListener("DOMContentLoaded", function() {
            const navItems = document.querySelectorAll(
                "nav .cursor-pointer, nav a"
            );
            navItems.forEach((item) => {
                item.addEventListener("click", function() {
                    if (!this.classList.contains("bg-primary/10")) {
                        navItems.forEach((nav) =>
                            nav.classList.remove("bg-primary/10", "text-primary")
                        );
                        navItems.forEach((nav) => nav.classList.add("text-gray-600"));
                        this.classList.remove("text-gray-600");
                        this.classList.add("bg-primary/10", "text-primary");
                    }
                });
            });
        });
    </script>

    <script id="button-interactions">
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll("button");
            buttons.forEach((button) => {
                button.addEventListener("mouseenter", function() {
                    if (this.classList.contains("bg-primary")) {
                        this.style.transform = "translateY(-1px)";
                    }
                });
                button.addEventListener("mouseleave", function() {
                    this.style.transform = "translateY(0)";
                });
            });
        });
    </script>
@endsection --}}

@extends('entreprise.layouts.apptest')
@section('content')
    <div class="flex-1 h-screen flex overflow-hidden">

        {{-- ════ COLONNE 1 : Liste des conversations ════ --}}
        <div class="w-80 bg-white border-r border-gray-200 flex flex-col">

            {{-- Header --}}
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Conversations</h2>
                    <button
                        class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center hover:bg-primary/90 !rounded-button whitespace-nowrap">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <span class="text-xs font-bold">{{ $conversations->count() }}</span>
                        </div>
                    </button>
                </div>
                {{-- Recherche --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-gray-400 text-sm">search</span>
                    </div>
                    <input type="text" placeholder="Rechercher des contacts..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm"
                        id="contactSearch" />
                </div>
            </div>

            {{-- Liste --}}
            <div class="flex-1 overflow-y-auto" id="convList">
                @forelse ($conversations as $conv)
                    @php
                        $nonLus = $conv->nonLusEntreprise();
                        $initiales = strtoupper(substr($conv->candidat->user->name, 0, 2));
                    @endphp

                    <div class="conversation-item conv-item flex items-center p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100"
                        data-id="{{ $conv->id }}" data-contact="{{ strtolower($conv->candidat->user->name) }}"
                        onclick="openConversation({{ $conv->id }})">

                        {{-- Avatar --}}
                        <div class="relative mr-3 flex-shrink-0">
                            @if ($conv->candidat->photo)
                                <img src="{{ asset('storage/' . $conv->candidat->photo) }}"
                                    class="w-12 h-12 rounded-full object-cover" alt="">
                            @else
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="font-bold text-blue-600 text-sm">{{ $initiales }}</span>
                                </div>
                            @endif
                            <div
                                class="online-dot-{{ $conv->id }} absolute -bottom-1 -right-1 w-4 h-4 bg-gray-400 rounded-full border-2 border-white">
                            </div>
                        </div>

                        {{-- Infos --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <div class="font-medium text-gray-900 truncate">
                                    {{ $conv->candidat->user->name }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $conv->dernierMessage?->created_at?->format('H:i') ?? '' }}
                                </div>
                            </div>
                            {{-- Titre de l'offre --}}
                            <div class="flex items-center gap-1 mb-0.5">
                                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full flex-shrink-0"></span>
                                <p class="text-[10px] text-blue-600 font-medium truncate">
                                    {{ $conv->candidature->offre->title }}
                                </p>
                            </div>
                            <div class="text-sm text-gray-600 truncate">
                                {{ Str::limit($conv->dernierMessage?->contenu ?? 'Démarrer la conversation', 30) }}
                            </div>
                        </div>

                        {{-- Badge non lus --}}
                        @if ($nonLus > 0)
                            <div class="w-2 h-2 bg-primary rounded-full ml-2 unread-badge-{{ $conv->id }}"></div>
                        @endif
                    </div>

                @empty
                    <div class="p-8 text-center text-gray-400">
                        <span class="material-symbols-outlined text-4xl text-gray-200 block mb-3">forum</span>
                        <p class="text-sm font-medium text-gray-600">Aucune conversation</p>
                        <p class="text-xs mt-1 px-4">
                            Les conversations apparaissent automatiquement quand vous acceptez une candidature.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ════ COLONNE 2 : Zone de chat ════ --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- État vide --}}
            <div id="emptyChat" class="flex-1 flex flex-col items-center justify-center bg-gray-50 text-gray-400">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-blue-400 text-3xl">forum</span>
                </div>
                <p class="font-semibold text-gray-600">Sélectionnez une conversation</p>
                <p class="text-sm mt-1 text-gray-400">Choisissez un candidat dans la liste</p>
            </div>

            {{-- Chat actif --}}
            <div id="chatZone" class="hidden flex-1 flex flex-col overflow-hidden">

                {{-- Chat Header --}}
                <div class="bg-white border-b border-gray-200 p-6 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="relative mr-4">
                            <div id="chatAvatar"
                                class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center overflow-hidden">
                                <span class="material-symbols-outlined text-blue-600">person</span>
                            </div>
                            <div id="headerOnlineDot"
                                class="absolute -bottom-1 -right-1 w-4 h-4 bg-gray-400 rounded-full border-2 border-white transition-colors">
                            </div>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900" id="currentContactName">—</div>
                            <div class="text-sm text-gray-400" id="chatStatut">—</div>
                        </div>
                    </div>
                    <p id="chatOffre" class="text-xs text-gray-400 italic hidden sm:block"></p>
                </div>

                {{-- Messages Area --}}
                <div class="flex-1 overflow-y-auto p-6 bg-gray-50" id="messagesContainer">
                    <div class="space-y-4" id="messagesZone"></div>
                </div>

                {{-- Typing Indicator --}}
                <div class="flex items-start px-6 pb-2 bg-gray-50" id="typingIndicator" style="display: none">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                        <span class="material-symbols-outlined text-blue-600">person</span>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s">
                            </div>
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Prévisualisation fichier --}}
                <div id="filePreview" class="hidden px-6 py-2 bg-white border-t border-gray-100">
                    <div class="flex items-center gap-3 p-2 bg-blue-50 rounded-lg">
                        <span class="material-symbols-outlined text-blue-500 text-sm">attach_file</span>
                        <span id="fileName" class="text-xs text-gray-700 flex-1 truncate"></span>
                        <button onclick="clearFile()" class="text-gray-400 hover:text-red-500 transition">
                            <span class="material-symbols-outlined text-sm">close</span>
                        </button>
                    </div>
                </div>

                {{-- Message Input --}}
                <div class="bg-white border-t border-gray-200 p-6">
                    <div class="flex items-end space-x-4">

                        <label for="fileInput"
                            class="w-10 h-10 flex items-center justify-center text-gray-500
                                   hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button
                                   whitespace-nowrap cursor-pointer">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <span class="material-symbols-outlined">attach_file</span>
                            </div>
                        </label>
                        <input type="file" id="fileInput" class="hidden" accept="image/*,.pdf,.doc,.docx"
                            onchange="handleFileSelect(this)">

                        <div class="flex-1 relative">
                            <textarea placeholder="Tapez votre message..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg resize-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm"
                                rows="1" id="messageInput" onkeydown="handleKeydown(event)" oninput="handleTyping(this)"></textarea>
                        </div>

                        <button
                            class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button whitespace-nowrap">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <span class="material-symbols-outlined">sticker</span>
                            </div>
                        </button>

                        <button onclick="sendMessage()" id="sendBtn"
                            class="w-10 h-10 flex items-center justify-center text-gray-500
                                   hover:text-gray-700 hover:bg-gray-100 rounded-lg !rounded-button
                                   whitespace-nowrap disabled:opacity-50">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <span class="material-symbols-outlined">send</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════ COLONNE 3 : Infos candidat ════ --}}
        <div class="w-80 bg-white border-l border-gray-200 flex flex-col">

            {{-- État vide sidebar --}}
            <div id="emptySidebar" class="flex-1 flex items-center justify-center text-gray-300">
                <p class="text-xs text-center px-4">Les infos du candidat apparaîtront ici</p>
            </div>

            {{-- Sidebar active --}}
            <div id="sidebarInfo" class="hidden flex-col flex-1 overflow-y-auto">

                {{-- Contact Details --}}
                <div class="p-6 border-b border-gray-200 text-center">
                    <div id="sidebarAvatar"
                        class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <span class="material-symbols-outlined text-blue-600 text-4xl">person</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1" id="contactDetailName">—</h3>
                    <p class="text-sm text-gray-600 mb-2" id="sidebarEmail"></p>
                    <div class="flex items-center justify-center text-sm">
                        <div id="sidebarOnlineDot" class="w-2 h-2 bg-gray-400 rounded-full mr-2 transition-colors"></div>
                        <span id="sidebarStatut" class="text-gray-400">—</span>
                    </div>
                </div>

                {{-- Contact Actions --}}
                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-2 gap-3">
                        <a id="sidebarEmailBtn" href="#"
                            class="flex flex-col items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 !rounded-button whitespace-nowrap">
                            <div class="w-8 h-8 flex items-center justify-center mb-2">
                                <span class="material-symbols-outlined text-gray-600">mail</span>
                            </div>
                            <span class="text-xs text-gray-600">Email</span>
                        </a>
                        <a id="sidebarProfilBtn" href="#"
                            class="flex flex-col items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 !rounded-button whitespace-nowrap">
                            <div class="w-8 h-8 flex items-center justify-center mb-2">
                                <span class="material-symbols-outlined text-gray-600">person</span>
                            </div>
                            <span class="text-xs text-gray-600">Profil</span>
                        </a>
                    </div>
                </div>

                {{-- Shared Content --}}
                <div class="flex-1 overflow-y-auto">
                    <div class="p-6 border-b border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-4">Médias partagés</h4>
                        <div class="grid grid-cols-3 gap-2" id="sharedMediaGrid">
                            <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-gray-400">image</span>
                            </div>
                            <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-red-500">picture_as_pdf</span>
                            </div>
                            <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-blue-500">description</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border-b border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-4">Documents</h4>
                        <div class="space-y-3" id="sharedFiles">
                            <p class="text-xs text-gray-400 italic">Aucun fichier partagé</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <h4 class="font-medium text-gray-900 mb-4">Options</h4>
                        <div class="space-y-2">
                            <button
                                class="w-full flex items-center p-3 text-left hover:bg-gray-50 rounded-lg !rounded-button whitespace-nowrap">
                                <div class="w-5 h-5 flex items-center justify-center mr-3">
                                    <span class="material-symbols-outlined text-gray-500">notifications_off</span>
                                </div>
                                <span class="text-sm text-gray-700">Couper les notifications</span>
                            </button>
                            <button
                                class="w-full flex items-center p-3 text-left hover:bg-gray-50 rounded-lg !rounded-button whitespace-nowrap">
                                <div class="w-5 h-5 flex items-center justify-center mr-3">
                                    <span class="material-symbols-outlined text-red-500">delete</span>
                                </div>
                                <span class="text-sm text-red-600">Supprimer la conversation</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // ════════════════════════════════════════════════════════
        //  Variables globales
        // ════════════════════════════════════════════════════════
        var CSRF = document.querySelector('meta[name="csrf-token"]').content;
        var currentConvId = null;
        var lastMessageId = 0;
        var typingTimer = null;
        var selectedFile = null;
        var currentCandidatNom = '';
        var pollController = new AbortController();
        var isPolling = false;
        var listPollingTimer = null;

        // ════════════════════════════════════════════════════════
        //  Recherche dans la liste
        // ════════════════════════════════════════════════════════
        document.getElementById('contactSearch').addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.conv-item').forEach(item => {
                item.style.display = item.dataset.contact.includes(term) ? '' : 'none';
            });
        });

        // ════════════════════════════════════════════════════════
        //  Ouvrir une conversation
        // ════════════════════════════════════════════════════════
        async function openConversation(convId) {

            document.querySelectorAll('.conversation-item').forEach(el => {
                el.classList.remove('bg-primary/5');
            });
            document.querySelector(`.conv-item[data-id="${convId}"]`)
                ?.classList.add('bg-primary/5');

            stopPolling();
            currentConvId = convId;
            lastMessageId = 0;

            document.getElementById('emptyChat').classList.add('hidden');
            document.getElementById('chatZone').classList.remove('hidden');

            // Loader
            document.getElementById('messagesZone').innerHTML = `
            <div class="flex items-center justify-center py-12 text-gray-400">
                <span class="material-symbols-outlined animate-spin text-3xl text-blue-400">
                    progress_activity
                </span>
            </div>
        `;

            try {
                const res = await fetch(`/entreprise/chatbox/${convId}/messages`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    credentials: 'same-origin'
                });
                const data = await res.json();

                // ── Header ──
                const candidat = data.conversation.candidat;
                currentCandidatNom = candidat.nom;

                updateAvatar('chatAvatar', candidat.photo, candidat.nom);
                document.getElementById('currentContactName').textContent = candidat.nom;
                document.getElementById('chatOffre').textContent = data.conversation.offre;

                // ── Sidebar ──
                updateSidebar(candidat, data.conversation.offre);

                // ── Messages ──
                document.getElementById('messagesZone').innerHTML = '';
                data.messages.forEach(m => appendMessage(m));
                scrollToBottom();

                if (data.messages.length > 0) {
                    lastMessageId = data.messages[data.messages.length - 1].id;
                }

                // Masquer badge non lus
                const badge = document.querySelector(`.unread-badge-${convId}`);
                if (badge) badge.remove();

                startPolling();

            } catch (err) {
                console.error('Erreur chargement:', err);
                document.getElementById('messagesZone').innerHTML = `
                <div class="text-center py-8 text-red-400 text-sm">
                    Erreur de chargement. Réessayez.
                </div>
            `;
            }
        }

        // ════════════════════════════════════════════════════════
        //  Afficher un message
        // ════════════════════════════════════════════════════════
        function appendMessage(m, animate = false) {
            if (!m || (!m.contenu && !m.fichier_path)) return;

            const zone = document.getElementById('messagesZone');
            const heure = m.heure || '';
            const date = m.date || "Aujourd'hui";

            // Séparateur de date
            const lastDateEl = zone.querySelector('[data-date-sep]:last-of-type');
            if (!lastDateEl || lastDateEl.dataset.dateSep !== date) {
                const sep = document.createElement('div');
                sep.dataset.dateSep = date;
                sep.className = 'text-center my-2';
                sep.innerHTML = `<span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">${date}</span>`;
                zone.appendChild(sep);
            }

            let contenu = '';

            if (m.est_image && m.fichier_path) {
                contenu = `
                <img src="${m.fichier_path}" alt="image"
                     class="max-w-xs rounded-lg cursor-pointer hover:opacity-90 transition"
                     onclick="window.open('${m.fichier_path}', '_blank')">
            `;
            } else if (m.fichier_path) {
                contenu = `
                <a href="${m.fichier_path}" target="_blank"
                   class="flex items-center gap-2 text-sm hover:underline">
                    <span class="material-symbols-outlined text-sm">description</span>
                    ${m.fichier_nom || 'Fichier'}
                </a>
            `;
            }

            if (m.contenu) {
                contenu +=
                `<p class="text-sm leading-relaxed whitespace-pre-wrap break-words">${escapeHtml(m.contenu)}</p>`;
            }

            if (m.is_mine) {
                // Message envoyé (droite) — style entreprise
                const wrapper = document.createElement('div');
                wrapper.dataset.msgId = m.id;
                wrapper.className = 'flex items-start justify-end';
                wrapper.innerHTML = `
                <div class="flex-1 flex justify-end">
                    <div class="bg-blue-400 text-white rounded-lg p-4 shadow-sm max-w-md">
                        ${contenu}
                    </div>
                </div>
                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center ml-3 flex-shrink-0">
                    <span class="material-symbols-outlined text-gray-600 text-sm">person</span>
                </div>
            `;
                zone.appendChild(wrapper);

                const timeDiv = document.createElement('div');
                timeDiv.className = 'flex justify-end items-center gap-1';
                timeDiv.innerHTML = `
                <div class="text-xs text-gray-500 mt-1 mr-1">${heure}</div>
                <span class="material-symbols-outlined text-[11px] mt-1
                             ${m.lu ? 'text-blue-500' : 'text-gray-300'}">done_all</span>
            `;
                zone.appendChild(timeDiv);

            } else {
                // Message reçu (gauche) — style candidat
                const wrapper = document.createElement('div');
                wrapper.dataset.msgId = m.id;
                wrapper.className = 'flex items-start';
                wrapper.innerHTML = `
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                    <span class="material-symbols-outlined text-blue-600">person</span>
                </div>
                <div class="flex-1">
                    <div class="bg-white rounded-lg p-4 shadow-sm max-w-md">
                        ${contenu}
                    </div>
                    <div class="text-xs text-gray-500 mt-1 ml-1">${heure}</div>
                </div>
            `;
                zone.appendChild(wrapper);
            }
        }

        // ════════════════════════════════════════════════════════
        //  Envoyer un message (optimistic UI)
        // ════════════════════════════════════════════════════════
        async function sendMessage() {
            if (!currentConvId) return;

            const input = document.getElementById('messageInput');
            const contenu = input.value.trim();

            if (!contenu && !selectedFile) return;

            const sendBtn = document.getElementById('sendBtn');

            // Affichage optimiste IMMÉDIAT
            const tempId = 'temp-' + Date.now();
            const tempMsg = {
                id: tempId,
                contenu: contenu,
                sender_type: 'entreprise',
                is_mine: true,
                fichier_path: selectedFile ? URL.createObjectURL(selectedFile) : null,
                fichier_nom: selectedFile ? selectedFile.name : null,
                fichier_type: selectedFile ? selectedFile.type : null,
                est_image: selectedFile ? selectedFile.type?.startsWith('image/') : false,
                lu: false,
                heure: new Date().toLocaleTimeString('fr-FR', {
                    hour: '2-digit',
                    minute: '2-digit'
                }),
                date: "Aujourd'hui",
            };

            appendMessage(tempMsg);
            scrollToBottom();

            const savedFile = selectedFile;
            input.value = '';
            input.style.height = 'auto';
            clearFile();
            sendBtn.disabled = true;

            const formData = new FormData();
            if (contenu) formData.append('contenu', contenu);
            if (savedFile) formData.append('fichier', savedFile);

            try {
                const res = await fetch(`/entreprise/chatbox/${currentConvId}/send`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: formData,
                    credentials: 'same-origin'
                });
                const data = await res.json();

                if (data.message) {
                    const tempEl = document.querySelector(`[data-msg-id="${tempId}"]`);
                    if (tempEl) tempEl.remove();

                    appendMessage(data.message);
                    lastMessageId = data.message.id;
                    scrollToBottom();
                    updateConvPreview(currentConvId, data.message);

                    if (data.message.fichier_path) addSharedFile(data.message);
                }
            } catch (err) {
                console.error('Erreur envoi:', err);
                const tempEl = document.querySelector(`[data-msg-id="${tempId}"]`);
                if (tempEl) {
                    tempEl.insertAdjacentHTML('beforeend',
                        `<p class="text-[9px] text-red-400 text-right mt-1">
                        ⚠ Échec — <span class="cursor-pointer underline"
                            onclick="retrySend('${escapeHtml(contenu)}')">Réessayer</span>
                    </p>`
                    );
                }
            } finally {
                sendBtn.disabled = false;
                input.focus();
            }
        }

        // ════════════════════════════════════════════════════════
        //  Long Polling
        // ════════════════════════════════════════════════════════
        function startPolling() {
            isPolling = true;
            pollController = new AbortController();
            longPoll();
        }

        function stopPolling() {
            isPolling = false;
            pollController.abort();
            pollController = new AbortController();
        }

        async function longPoll() {
            if (!isPolling || !currentConvId) return;

            try {
                const res = await fetch(
                    `/entreprise/chatbox/${currentConvId}/poll?last_id=${lastMessageId}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF
                        },
                        credentials: 'same-origin',
                        signal: pollController.signal
                    }
                );

                if (!res.ok) throw new Error('Erreur ' + res.status);
                const data = await res.json();

                // Nouveaux messages
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(m => {
                        if (!document.querySelector(`[data-msg-id="${m.id}"]`)) {
                            appendMessage(m, true);
                            if (m.fichier_path) addSharedFile(m);
                        }
                    });
                    lastMessageId = data.messages[data.messages.length - 1].id;
                    scrollToBottom();
                }

                // Typing
                const typingEl = document.getElementById('typingIndicator');
                typingEl.style.display = data.typing ? 'flex' : 'none';

                // Online
                updateOnlineStatus(data.online);

            } catch (err) {
                if (err.name === 'AbortError') return;
                console.error('Erreur long poll:', err);
                await new Promise(r => setTimeout(r, 2000));
            }

            if (isPolling && currentConvId) longPoll();
        }

        // ════════════════════════════════════════════════════════
        //  Polling liste conversations (toutes les 5s)
        // ════════════════════════════════════════════════════════
        function startListPolling() {
            listPollingTimer = setInterval(async () => {
                try {
                    const res = await fetch('/entreprise/chatbox/list', {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF
                        },
                        credentials: 'same-origin'
                    });
                    const data = await res.json();

                    data.conversations.forEach(conv => {
                        const item = document.querySelector(`.conv-item[data-id="${conv.id}"]`);
                        if (!item) return;

                        // Aperçu dernier message
                        const preview = item.querySelector('.text-sm.text-gray-600');
                        if (preview && conv.dernier_message) {
                            preview.textContent = conv.dernier_message.substring(0, 30);
                        }

                        // Heure
                        const heure = item.querySelector('.text-xs.text-gray-500');
                        if (heure && conv.heure) {
                            heure.textContent = conv.heure;
                        }

                        // Badge non lus
                        const badge = item.querySelector(`.unread-badge-${conv.id}`);
                        if (conv.non_lus > 0 && conv.id !== currentConvId) {
                            if (badge) {
                                badge.style.display = 'block';
                            } else {
                                item.insertAdjacentHTML('beforeend', `
                                <div class="w-2 h-2 bg-primary rounded-full ml-2 unread-badge-${conv.id}"></div>
                            `);
                            }
                        } else if (badge) {
                            badge.remove();
                        }
                    });

                } catch (err) {
                    console.error('Erreur list polling:', err);
                }
            }, 5000);
        }

        // ════════════════════════════════════════════════════════
        //  Typing signal
        // ════════════════════════════════════════════════════════
        function handleTyping(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';

            if (typingTimer || !currentConvId) return;
            typingTimer = setTimeout(() => {
                typingTimer = null;
            }, 3000);

            fetch(`/entreprise/chatbox/${currentConvId}/typing`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            }).catch(() => {});
        }

        // ════════════════════════════════════════════════════════
        //  Gestion fichier
        // ════════════════════════════════════════════════════════
        function handleFileSelect(input) {
            if (!input.files[0]) return;
            selectedFile = input.files[0];
            document.getElementById('fileName').textContent = selectedFile.name;
            document.getElementById('filePreview').classList.remove('hidden');
        }

        function clearFile() {
            selectedFile = null;
            document.getElementById('fileInput').value = '';
            document.getElementById('filePreview').classList.add('hidden');
        }

        // ════════════════════════════════════════════════════════
        //  Sidebar candidat
        // ════════════════════════════════════════════════════════
        function updateSidebar(candidat, offre) {
            document.getElementById('emptySidebar').classList.add('hidden');
            document.getElementById('sidebarInfo').classList.remove('hidden');
            document.getElementById('sidebarInfo').classList.add('flex');

            updateAvatar('sidebarAvatar', candidat.photo, candidat.nom);
            document.getElementById('contactDetailName').textContent = candidat.nom;
            document.getElementById('sidebarEmail').textContent = candidat.email;
            document.getElementById('sidebarEmailBtn').href = `mailto:${candidat.email}`;

            // Vider fichiers partagés
            document.getElementById('sharedFiles').innerHTML =
                '<p class="text-xs text-gray-400 italic">Aucun fichier partagé</p>';
        }

        function updateAvatar(elementId, photo, nom) {
            const el = document.getElementById(elementId);
            if (photo) {
                el.innerHTML = `<img src="${photo}" class="w-full h-full object-cover" alt="">`;
            } else {
                el.innerHTML = `<span class="font-bold text-blue-600">${nom.substring(0, 2).toUpperCase()}</span>`;
            }
        }

        function updateOnlineStatus(online) {
            const dots = [
                document.getElementById('headerOnlineDot'),
                document.getElementById('sidebarOnlineDot'),
            ];
            const statuts = [
                document.getElementById('chatStatut'),
                document.getElementById('sidebarStatut'),
            ];

            dots.forEach(dot => {
                if (!dot) return;
                dot.classList.toggle('bg-green-500', online);
                dot.classList.toggle('bg-gray-400', !online);
            });

            statuts.forEach(s => {
                if (!s) return;
                s.textContent = online ? 'En ligne' : 'Hors ligne';
                s.className = `text-sm ${online ? 'text-green-600' : 'text-gray-400'}`;
            });
        }

        function addSharedFile(message) {
            const container = document.getElementById('sharedFiles');
            const isEmpty = container.querySelector('p');
            if (isEmpty) isEmpty.remove();

            const icon = message.est_image ? 'image' :
                (message.fichier_type?.includes('pdf') ? 'picture_as_pdf' : 'description');
            const color = message.est_image ? 'text-green-500' :
                (message.fichier_type?.includes('pdf') ? 'text-red-500' : 'text-blue-500');

            const div = document.createElement('div');
            div.className = 'flex items-center p-3 bg-gray-50 rounded-lg';
            div.innerHTML = `
            <div class="w-8 h-8 flex items-center justify-center mr-3">
                <span class="material-symbols-outlined ${color}">${icon}</span>
            </div>
            <div class="flex-1 min-w-0">
                <a href="${message.fichier_path}" target="_blank"
                   class="text-sm font-medium text-gray-900 truncate block hover:underline">
                    ${message.fichier_nom}
                </a>
            </div>
        `;
            container.appendChild(div);
        }

        // ════════════════════════════════════════════════════════
        //  Helpers
        // ════════════════════════════════════════════════════════
        function handleKeydown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        }

        function scrollToBottom() {
            const container = document.getElementById('messagesContainer');
            if (container) container.scrollTop = container.scrollHeight;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(text));
            return div.innerHTML;
        }

        function updateConvPreview(convId, message) {
            const item = document.querySelector(`.conv-item[data-id="${convId}"]`);
            if (!item) return;
            const preview = item.querySelector('.text-sm.text-gray-600');
            if (preview) {
                preview.textContent = message.contenu ?
                    message.contenu.substring(0, 30) :
                    '📎 Fichier joint';
            }
        }

        // ════════════════════════════════════════════════════════
        //  Init
        // ════════════════════════════════════════════════════════
        window.addEventListener('load', startListPolling);
        window.addEventListener('beforeunload', () => {
            stopPolling();
            if (listPollingTimer) clearInterval(listPollingTimer);
        });
    </script>
@endsection
