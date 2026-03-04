@extends('entreprise.layouts.app')

@section('title', 'Résultats — "' . $query . '"')

@section('content')
<main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Résultats pour <span class="text-blue-600">"{{ $query }}"</span>
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            {{ $offres->count() + $candidatures->count() }} résultat(s) trouvé(s)
        </p>
    </div>

    <div class="grid grid-cols-2 gap-8">

        {{-- Offres --}}
        <div>
            <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-500 text-sm">work</span>
                Offres ({{ $offres->count() }})
            </h2>

            @forelse ($offres as $offre)
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50 mb-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-bold text-sm text-gray-800">{{ $offre->title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $offre->contract_type }} • {{ $offre->ville ?? '—' }}
                            </p>
                        </div>
                        <span class="text-[10px] px-2 py-1 rounded-full
                            {{ $offre->status === 'published'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-100 text-gray-500' }}">
                            {{ $offre->status === 'published' ? 'Ouverte' : 'Fermée' }}
                        </span>
                    </div>
                    <a href="{{ route('entreprise.offres') }}"
                       class="text-xs text-blue-600 font-semibold mt-2 inline-block hover:underline">
                        Gérer →
                    </a>
                </div>
            @empty
                <p class="text-sm text-gray-400 italic">Aucune offre trouvée</p>
            @endforelse
        </div>

        {{-- Candidatures --}}
        <div>
            <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-500 text-sm">people</span>
                Candidatures ({{ count($candidatures) }})
            </h2>

            @forelse ($candidatures as $c)
                @php
                    $badgeColors = [
                        'nouveau'  => 'bg-blue-100 text-blue-700',
                        'en-cours' => 'bg-orange-100 text-orange-700',
                        'accepte'  => 'bg-green-100 text-green-700',
                        'refuse'   => 'bg-red-100 text-red-700',
                    ];
                    $badgeLabels = [
                        'nouveau'  => 'Nouveau',
                        'en-cours' => 'En cours',
                        'accepte'  => 'Accepté',
                        'refuse'   => 'Refusé',
                    ];
                @endphp
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50 mb-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-bold text-sm text-gray-800">{{ $c['nom'] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $c['offre'] }}</p>
                        </div>
                        <span class="text-[10px] px-2 py-1 rounded-full
                            {{ $badgeColors[$c['statut']] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $badgeLabels[$c['statut']] ?? $c['statut'] }}
                        </span>
                    </div>
                    <a href="{{ route('entreprise.candidatures') }}"
                       class="text-xs text-blue-600 font-semibold mt-2 inline-block hover:underline">
                        Voir la candidature →
                    </a>
                </div>
            @empty
                <p class="text-sm text-gray-400 italic">Aucune candidature trouvée</p>
            @endforelse
        </div>
    </div>
</main>
@endsection