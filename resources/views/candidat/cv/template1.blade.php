<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $candidat->user->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 10mm 10mm 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: white;
            color: #333;
            font-size: 11px;
            line-height: 1.3;
        }
        .container {
            max-width: 100%;
            margin: 0;
            padding: 10px;
            box-sizing: border-box;
        }
        .header {
            background: #e6e6e6;
            padding: 15px;
            position: relative;
            min-height: 120px;
        }
        .photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid white;
            position: absolute;
            top: 15px;
            left: 15px;
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .header-content {
            margin-left: 150px;
        }
        .name {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 5px;
        }
        .title {
            font-size: 18px;
            color: #666;
            margin: 0 0 10px;
        }
        .description {
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
        }
        .main {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        .left-column {
            display: table-cell;
            width: 35%;
            background: #4a5568;
            color: white;
            padding: 15px;
            vertical-align: top;
        }
        .right-column {
            display: table-cell;
            width: 65%;
            padding: 15px;
            vertical-align: top;
            background: #f8f8f8;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0 10px;
            text-transform: uppercase;
            border-bottom: 1px solid #fff;
            padding-bottom: 5px;
        }
        .right-section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0 10px;
            background: #d6c9b0;
            padding: 8px;
        }
        .item {
            margin-bottom: 15px;
            position: relative;
            padding-left: 25px;
            page-break-inside: avoid;
        }
        .item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 6px;
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }
        .item-title {
            font-weight: bold;
            font-size: 13px;
        }
        .item-company {
            font-style: italic;
            font-size: 12px;
        }
        .item-date {
            font-size: 11px;
            color: #ddd;
            margin-bottom: 5px;
        }
        .competences ul {
            column-count: 2;
            column-gap: 20px;
            padding-left: 15px;
            margin: 0;
        }
        .competences li {
            margin-bottom: 5px;
            font-size: 11px;
        }
        p {
            margin: 5px 0;
        }
        ul {
            padding-left: 15px;
            margin: 5px 0;
        }
        li {
            margin-bottom: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="photo">
                <img src="{{ $photoBase64 ?? 'https://via.placeholder.com/120' }}" alt="Photo">
            </div>
            <div class="header-content">
                <h1 class="name">{{ strtoupper($candidat->user->name) }}</h1>
                <h2 class="title">{{ $candidat->domaine_activite ?? 'CHARGÉE DE PROJET' }}</h2>
                <p class="description">
                    Professionnelle expérimentée dans la gestion de projets avec une passion pour la planification et la réalisation d'objectifs ambitieux. Solide expérience en coordination, budgétisation et gestion des parties prenantes.
                </p>
            </div>
        </div>

        <div class="main">
            <div class="left-column">
                <!-- Coordonnées (afficher seulement les champs remplis) -->
                @if($candidat->telephone || $candidat->user->email || $candidat->adresse || $candidat->ville || $candidat->linkedin)
                    <h3 class="section-title">COORDONNÉES</h3>
                    @if($candidat->telephone)
                        <p><strong>Téléphone :</strong> {{ $candidat->telephone }}</p>
                    @endif
                    @if($candidat->user->email)
                        <p><strong>Email :</strong> {{ $candidat->user->email }}</p>
                    @endif
                    @if($candidat->adresse || $candidat->ville)
                        <p><strong>Adresse :</strong> {{ $candidat->adresse ?? '' }} {{ $candidat->ville ? ', ' . $candidat->ville : '' }}</p>
                    @endif
                    @if($candidat->linkedin)
                        <p><strong>LinkedIn :</strong> {{ $candidat->linkedin }}</p>
                    @endif
                @endif

                <!-- Langues (afficher section seulement si données) -->
                @if(!empty($candidat->langues))
                    <h3 class="section-title">LANGUES</h3>
                    @foreach($candidat->langues as $langue => $niveau)
                        <p><strong>{{ $langue }}</strong> : {{ $niveau }}</p>
                    @endforeach
                @endif

                <!-- Formation (afficher section seulement si données) -->
                @if(!empty($candidat->formations))
                    <h3 class="section-title">FORMATION</h3>
                    @foreach(array_reverse($candidat->formations) as $formation)
                        <div class="item">
                            <div class="item-title">{{ $formation['titre'] ?? '' }}</div>
                            <div class="item-company">{{ $formation['etablissement'] ?? '' }}</div>
                            <div class="item-date">{{ $formation['dates'] ?? '' }}</div>
                            @if(!empty($formation['description']))
                                <p>{{ $formation['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                @endif

                <!-- Centres d'intérêt (afficher section seulement si données) -->
                @if(!empty($candidat->interets))
                    <h3 class="section-title">CENTRES D'INTÉRÊT</h3>
                    <p>{{ implode(', ', $candidat->interets) }}</p>
                @endif
            </div>

            <div class="right-column">
                <!-- Expérience (afficher section seulement si données) -->
                @if(!empty($candidat->experiences))
                    <h3 class="right-section-title">EXPÉRIENCE PROFESSIONNELLE</h3>
                    @foreach(array_reverse($candidat->experiences) as $exp)
                        <div class="item">
                            <div class="item-title">{{ $exp['poste'] ?? '' }}</div>
                            <div class="item-company">{{ $exp['entreprise'] ?? '' }}</div>
                            <div class="item-date">{{ $exp['dates'] ?? '' }}</div>
                            @if(!empty($exp['description']))
                                <p>{{ $exp['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                @endif

                <!-- Compétences (afficher section seulement si au moins une compétence) -->
                @if(!empty($candidat->competences) || !empty($candidat->soft_skills))
                    <h3 class="right-section-title">COMPÉTENCES</h3>
                    <div class="competences">
                        <ul>
                            @foreach($candidat->competences as $comp)
                                <li>{{ $comp }}</li>
                            @endforeach
                            @foreach($candidat->soft_skills as $soft)
                                <li>{{ $soft }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>