@extends('entreprise.layouts.app')

@section('title', 'Dashboard Entreprise')

@section('content')
    <main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-8">

        <div class="grid grid-cols-5 gap-4 mb-5">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Offres actives</p>
                    <div class="bg-blue-50 p-2 rounded-lg text-blue-500 text-xs">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">08</p>
                <p class="text-green-500 text-[10px] font-bold mt-1">↑ +1 cette semaine</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Candidatures</p>
                    <div class="bg-purple-50 p-2 rounded-lg text-purple-500 text-xs">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">142</p>
                <p class="text-gray-400 text-[10px] mt-1">22 nouvelles aujourd'hui</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Entretiens</p>
                    <div class="text-blue-600 text-2xl">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">12</p>
                <p class="text-gray-400 text-[10px] mt-1">Prévus cette semaine</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Messages</p>
                    <div class="bg-orange-50 p-2 rounded-lg text-orange-500 text-xs relative">
                        <i class="fa-solid fa-comment"></i>
                        <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                    </div>
                </div>
                <p class="text-2xl font-bold">5</p>
                <a href="#" class="text-blue-600 text-[10px] font-bold mt-1">Répondre</a>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Score RH</p>
                    <div class="bg-gray-50 p-2 rounded-lg text-gray-400 text-xs">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold">92%</p>
                <p class="text-green-500 text-[10px] flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Excellent
                </p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-9 space-y-8">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold text-gray-800">Vos annonces les plus populaires</h2>
                        <div class="flex gap-2">
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600"><i
                                    class="fa-solid fa-chevron-left text-xs"></i></button>
                            <button class="p-2 border rounded-full bg-white text-gray-400 hover:text-gray-600"><i
                                    class="fa-solid fa-chevron-right text-xs"></i></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-gray-50 shadow-sm relative">
                            <i class="fa-solid fa-ellipsis-vertical absolute top-5 right-5 text-gray-300"></i>
                            <div class="flex gap-4 mb-4">
                                <div
                                    class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 font-bold text-xl">
                                    U</div>
                                <div>
                                    <h3 class="font-bold text-sm">UX/UI Designer Senior</h3>
                                    <p class="text-xs text-gray-400">45 candidats inscrits</p>
                                </div>
                            </div>
                            <div class="flex gap-2 mb-4">
                                <span class="px-3 py-1 bg-blue-50 text-[10px] rounded text-blue-600 font-bold">12
                                    nouveaux</span>
                                <span class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">Douala</span>
                            </div>
                            <div class="flex justify-between items-center mt-6">
                                <p class="text-green-500 text-[10px] font-bold">Publié il y a 3j</p>
                                <button class="px-6 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg">Gérer</button>
                            </div>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-gray-50 shadow-sm relative">
                            <i class="fa-solid fa-ellipsis-vertical absolute top-5 right-5 text-gray-300"></i>
                            <div class="flex gap-4 mb-4">
                                <div
                                    class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 font-bold text-xl">
                                    F</div>
                                <div>
                                    <h3 class="font-bold text-sm">Frontend Dev React</h3>
                                    <p class="text-xs text-gray-400">32 candidats inscrits</p>
                                </div>
                            </div>
                            <div class="flex gap-2 mb-4">
                                <span class="px-3 py-1 bg-orange-50 text-[10px] rounded text-orange-600 font-bold">5 en
                                    test</span>
                                <span class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">Remote</span>
                            </div>
                            <div class="flex justify-between items-center mt-6">
                                <p class="text-gray-400 text-[10px]">Expire dans 15j</p>
                                <button class="px-6 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg">Gérer</button>
                            </div>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-gray-50 shadow-sm relative">
                            <i class="fa-solid fa-ellipsis-vertical absolute top-5 right-5 text-gray-300"></i>
                            <div class="flex gap-4 mb-4">
                                <div
                                    class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600 font-bold text-xl">
                                    C</div>
                                <div>
                                    <h3 class="font-bold text-sm">Chef de Projet Digital</h3>
                                    <p class="text-xs text-gray-400">18 candidats inscrits</p>
                                </div>
                            </div>
                            <div class="flex gap-2 mb-4">
                                <span class="px-3 py-1 bg-red-50 text-[10px] rounded text-red-600 font-bold">Urgent</span>
                                <span class="px-3 py-1 bg-gray-100 text-[10px] rounded text-gray-500">Yaoundé</span>
                            </div>
                            <div class="flex justify-between items-center mt-6">
                                <p class="text-gray-400 text-[10px]">Publié hier</p>
                                <button class="px-6 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg">Gérer</button>
                            </div>
                        </div>
                        <div
                            class="bg-white p-5 rounded-2xl border-2 border-dashed border-gray-100 flex flex-col items-center justify-center text-center">
                            <div
                                class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mb-2">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-800">Publier une offre</p>
                            <p class="text-[10px] text-gray-400 mb-2">Trouvez le profil idéal rapidement</p>
                            <button class="text-blue-600 text-xs font-bold underline">Créer maintenant</button>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Candidatures récentes</h2>
                        <a href="#" class="text-blue-600 text-xs font-bold">Voir tous les profils</a>
                    </div>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase border-b pb-4">
                                <th class="pb-4">Candidat / Poste</th>
                                <th class="pb-4">Reçu le</th>
                                <th class="pb-4">Évaluation</th>
                                <th class="pb-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr class="border-b last:border-0">
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="https://i.pravatar.cc/150?u=1" class="w-8 h-8 rounded-full"
                                            alt="User">
                                        <div>
                                            <p class="font-bold text-xs">Marc Fotso</p>
                                            <p class="text-[10px] text-gray-400">Analyste Financier Junior</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 text-[10px] text-gray-500">Aujourd'hui</td>
                                <td class="py-4">
                                    <span
                                        class="px-2 py-1 bg-blue-50 text-blue-600 text-[10px] rounded-full flex items-center gap-1 w-fit">
                                        <span class="w-1 h-1 bg-blue-600 rounded-full"></span> À examiner
                                    </span>
                                </td>
                                <td class="py-4 text-right"><i class="fa-solid fa-chevron-right text-gray-300"></i></td>
                            </tr>
                            <tr class="border-b last:border-0">
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="https://i.pravatar.cc/150?u=2" class="w-8 h-8 rounded-full"
                                            alt="User">
                                        <div>
                                            <p class="font-bold text-xs">Alice Ngo</p>
                                            <p class="text-[10px] text-gray-400">Community Manager</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 text-[10px] text-gray-500">Hier</td>
                                <td class="py-4">
                                    <span
                                        class="px-2 py-1 bg-purple-50 text-purple-600 text-[10px] rounded-full flex items-center gap-1 w-fit">
                                        <span class="w-1 h-1 bg-purple-600 rounded-full"></span> Entretien programmé
                                    </span>
                                </td>
                                <td class="py-4 text-right"><i class="fa-solid fa-chevron-right text-gray-300"></i></td>
                            </tr>
                            <tr class="border-b last:border-0">
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="https://i.pravatar.cc/150?u=3" class="w-8 h-8 rounded-full"
                                            alt="User">
                                        <div>
                                            <p class="font-bold text-xs">Paul Atangana</p>
                                            <p class="text-[10px] text-gray-400">Ingénieur Électrique</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 text-[10px] text-gray-500">16 Fév 2026</td>
                                <td class="py-4">
                                    <span
                                        class="px-2 py-1 bg-red-50 text-red-600 text-[10px] rounded-full flex items-center gap-1 w-fit">
                                        <span class="w-1 h-1 bg-red-600 rounded-full"></span> Refusé
                                    </span>
                                </td>
                                <td class="py-4 text-right"><i class="fa-solid fa-chevron-right text-gray-300"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-span-3 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">À faire aujourd'hui</h2>
                        <span class="text-[10px] text-gray-400">4 tâches</span>
                    </div>
                    <div class="space-y-4">
                        <div class="p-3 border rounded-xl flex items-start gap-3 bg-blue-50/30 border-blue-100">
                            <input type="checkbox" class="mt-1 accent-blue-600">
                            <div>
                                <p class="text-[11px] font-bold text-gray-800">Screener CV Designer</p>
                                <div class="w-full bg-gray-200 h-1 rounded-full mt-1 overflow-hidden">
                                    <div class="bg-blue-600 h-1 w-[40%]"></div>
                                </div>
                                <p class="text-[9px] text-gray-400 mt-1">12 sur 30 examinés</p>
                            </div>
                        </div>
                        <div class="p-3 border rounded-xl flex items-start gap-3 border-gray-50">
                            <input type="checkbox" class="mt-1">
                            <div>
                                <p class="text-[11px] font-bold text-gray-800">Appeler Marc Fotso</p>
                                <p class="text-[9px] text-gray-400 mt-1">Entretien téléphonique à 15:00</p>
                            </div>
                        </div>
                        <div class="p-3 border rounded-xl flex items-start gap-3 border-gray-50">
                            <input type="checkbox" class="mt-1">
                            <div>
                                <p class="text-[11px] font-bold text-gray-800">Finaliser offre Frontend</p>
                                <p class="text-[9px] text-gray-400 mt-1">En attente validation budget</p>
                            </div>
                        </div>
                        <button
                            class="w-full py-2 flex items-center justify-center gap-2 text-blue-600 text-[11px] font-bold">
                            <i class="fa-solid fa-plus"></i> Rappel
                        </button>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-bold text-gray-800">Shortlist Talents</h2>
                        <a href="#" class="text-blue-600 text-[10px] font-bold">Voir</a>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/150?u=8" class="w-8 h-8 rounded-lg" alt="Talent">
                            <div class="flex-1">
                                <p class="text-[11px] font-bold">Sonia Mbarga</p>
                                <p class="text-[9px] text-gray-400">Marketing Expert • Douala</p>
                            </div>
                            <button
                                class="text-[9px] font-bold text-blue-600 px-2 py-1 border border-blue-100 rounded bg-blue-50">CV</button>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/150?u=9" class="w-8 h-8 rounded-lg" alt="Talent">
                            <div class="flex-1">
                                <p class="text-[11px] font-bold">Jean Tabi</p>
                                <p class="text-[9px] text-gray-400">Senior Java • Yaoundé</p>
                            </div>
                            <button
                                class="text-[9px] font-bold text-blue-600 px-2 py-1 border border-blue-100 rounded bg-blue-50">CV</button>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-blue-600 to-blue-500 p-6 rounded-2xl text-white shadow-lg relative overflow-hidden">
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                    <h2 class="text-sm font-bold mb-2">Passez à la vitesse supérieure !</h2>
                    <p class="text-[10px] text-blue-100 mb-4 leading-relaxed">Boostez vos annonces pour atteindre 5x plus
                        de candidats qualifiés.</p>
                    <button class="w-full py-2.5 bg-white text-blue-600 text-[11px] font-bold rounded-lg shadow-sm">
                        Découvrir les offres Pro
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection
