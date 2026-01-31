<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
      integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer" />
    <title>CV - {{ $candidat->user->name }}</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat&display=swap');

body {
    background-image: linear-gradient(#636162, #b1afaf);
    margin: 0;
    padding: 0;
    font-weight: bold;
    letter-spacing: 2px;
    min-height: 100vh;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Montserrat', sans-serif;
}

.main {
    background-color: white;
    width: 210mm;
    min-height: 297mm;
    height: auto;
    margin: 40px auto;
    display: flex;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    overflow: hidden;
}

.left {
    background-color: #fbb03b;
    width: 65mm;
    flex: 0 0 65mm;
    padding: 40px 20px;
}

.right {
    flex: 1;
    padding: 40px 50px;
}



.profile-img {
    height: 180px;
    width: 180px;
    background-color: #ddd;
    border-radius: 50%;
    margin: 0 auto 30px;
    border: 10px solid #fbb03b;
    box-shadow: 6px 7px 9px 5px #fbb03b73;
    overflow: hidden;
}

.profile-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.box-1 {
    position: relative;
}

.heading {
    background-color: #4d4d4d;
    padding: 10px 20px;
    color: #fbb03b;
    margin-bottom: 15px;
    position: relative;
    margin-right: -20px;
}

.heading::after {
    content: '';
    position: absolute;
    width: 21px;
    height: 18px;
    background-color: #5a5959;
    left: 191px;
    top: 26px;
    /* right: -6px; */
    transform: rotate(56deg);
    z-index: -1;
}

.p1 {
    display: flex;
    align-items: center;
    padding: 12px 10px;
    font-size: 11px;
    gap: 12px;
}

.p1:nth-child(3) {
    font-size: 10px;
}

.icons1 {
    font-size: 18px !important;
    flex-shrink: 0;
    color: #4d4d4d;
}

.skill-container {
    width: 90%;
    background-color: #4d4d4d;
    margin: 8px 10px 0;
    height: 6px;
    border-radius: 3px;
}

.skill {
    height: 100%;
    border-radius: 3px;
}

.html { width: 90%; background-color: white; }
.css { width: 85%; background-color: white; }
.js { width: 70%; background-color: white; }
.jquery { width: 50%; background-color: white; }
.web { width: 90%; background-color: white; }
.dev { width: 80%; background-color: white; }

.icons2 {
    font-size: 30px !important;
    padding: 10px;
    display: inline-block;
}

.name-div {
    text-align: center;
    letter-spacing: 3px;
    margin-bottom: 40px;
}

.name-div h1 {
    margin-bottom: 10px;
    font-size: 28px;
}

.box-2 {
    margin-bottom: 40px;
}

h2 {
    font-size: 18px;
    margin-bottom: 15px;
    display: inline-block;
}

.icons3 {
    vertical-align: bottom;
    font-size: 28px !important;
    color: #4d4d4d;
    margin-left: 10px;
}

.p2 {
    font-size: 12px;
    font-weight: 300;
    letter-spacing: 1px;
    line-height: 20px;
    margin-top: 10px;
}

.p3 {
    font-size: 13px;
    margin-top: 15px;
}

.p3 span {
    color: #ff9b00;
    display: block;
    margin-top: 5px;
}

/* === Impression A4 parfaite === */
@media print {
    body {
        background: white;
        margin: 0;
        padding: 0;
    }

    .main {
        width: 210mm;
        min-height: 297mm;
        height: auto;
        margin: 0;
        box-shadow: none;
        page-break-after: always;
    }

    @page {
        size: A4 portrait;
        margin: 0;
    }
}
    </style>
</head>
<body>
    <div class="main">
        <div class="left">
            <br>
            <div class="profile-img">
                <img src="{{ $photoBase64 ?? 'https://via.placeholder.com/120' }}" alt="Photo de profil">
            </div>

            <div class="box-1">
                @if($candidat->telephone || $candidat->user->email || $candidat->adresse || $candidat->ville || $candidat->linkedin)
                    <div class="heading">
                        <p>CONTACT</p>
                    </div>

                    @if($candidat->telephone)
                        <p class="p1">
                            <span class="material-symbols-outlined  icons1">call</span>
                            {{ $candidat->telephone }}
                        </p>
                    @endif

                    @if($candidat->user->email)
                        <p class="p1">
                            <span class="material-symbols-outlined  icons1">email</span>
                            {{ $candidat->user->email }}
                        </p>
                    @endif

                    @if($candidat->adresse || $candidat->ville)
                        <p class="p1">
                            <span class="material-symbols-outlined">distance</span>
                            {{ $candidat->adresse ?? '' }} {{ $candidat->ville ? ', ' . $candidat->ville : '' }}
                        </p>
                    @endif
                    @if($candidat->linkedin)
                        <p class="p1"><i class="fa-brands fa-linkedin icons1"></i> {{ $candidat->linkedin }}</p>
                    @endif
                @endif

                <br>

                @if(!empty($candidat->langues))
                    <div class="heading">
                        <p>LANGUES</p>
                    </div>
                    @foreach($candidat->langues as $langue => $niveau)
                        <p class="p1">{{ strtoupper($langue) }}<strong> : {{ $niveau }}</strong></p>
                    @endforeach
                @endif
            </div>

            {{-- <div class="box-1">
                <div class="heading">
                    <p>LANGUAGES</p>
                </div>

                <p class="p1">HTML
                    <div class="skill-container">
                        <div class="skill html"></div>
                    </div>
                </p>

                <p class="p1">CSS
                    <div class="skill-container">
                        <div class="skill css"></div>
                    </div>
                </p>

                <p class="p1">JAVASCRIPT
                    <div class="skill-container">
                        <div class="skill js"></div>
                    </div>
                </p>

                <p class="p1">JQUERY
                    <div class="skill-container">
                        <div class="skill jquery"></div>
                    </div>
                </p>
            </div> --}}
            <br>

            @if(!empty($candidat->competences) || !empty($candidat->soft_skills))
                <div class="box-1">
                    <div class="heading">
                        <p>COMPÉTENCES</p>
                    </div>

                    <p class="p1">
                        @foreach($candidat->competences as $comp)
                            <li>{{ $comp }}</li>
                        @endforeach
                        @foreach($candidat->soft_skills as $soft)
                            <li>{{ $soft }}</li>
                        @endforeach
                    </p>

                    {{-- <p class="p1">DEVELOPEUR WEB
                        <div class="skill-container">
                            <div class="skill dev"></div>
                        </div>
                    </p> --}}
                </div>
            @endif
            <br>

            @if(!empty($candidat->interets))
                <div class="box-1">
                    <div class="heading">
                        <p>CENTRES D'INTÉRÊT</p>
                    </div>

                    <div class="icons2" style="text-align: center;">
                        <p>{{ implode(', ', $candidat->interets) }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="right">
            <div class="name-div">
                <h1>{{ strtoupper($candidat->user->name) }}</h1>
                <p>{{ $candidat->domaine_activite}}</p>
            </div>

            {{-- <div class="box-2">
                <h2>A PROPOS DE MOI
                    <span class="material-symbols-outlined icons3"  style="font-size: 28px!important;">perm_identity</span>
                </h2>

                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                    Repudiandae eaque labore, ipsum cupiditate et exercitationem
                    quibusdam voluptas modi, <br> voluptatem repellendus explicabo
                    quis molestiae possimus! Molestiae dolorum error eos
                    reiciendis eius?

                </p>
            </div> --}}

            @if(!empty($candidat->formations))
                <div class="box-2">
                    <h2>FORMATION
                        <span class="material-symbols-outlined icons3"  style="font-size: 28px!important;">border_color</span>
                    </h2>

                    @foreach(array_reverse($candidat->formations) as $formation)
                        <p class="p3">
                            {{ $formation['titre'] ?? '' }}<span>{{ $formation['etablissement'] ?? '' }}</span> <br>
                            {{ $formation['dates'] ?? '' }}
                        </p>

                        @if(!empty($formation['description']))
                            <p class="p2">
                                {{ $formation['description'] }}
                            </p>
                        @endif
                    @endforeach
                </div>
            @endif

            @if(!empty($candidat->experiences))
                <div class="box-2">
                    <h2>EXPERIENCES
                        <span class="material-symbols-outlined icons3" style="font-size: 28px!important;">work</span>
                    </h2>

                    @foreach(array_reverse($candidat->experiences) as $experience)
                        <p class="p3">
                            {{ $experience['dates'] ?? '' }} : <span>{{ $experience['poste'] ?? '' }} - {{ $experience['entreprise'] ?? '' }}</span>
                        </p>
                        @if(!empty($experience['description']))
                            <p class="p2">
                                {{ $experience['description'] }}
                            </p>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>


</body>
</html>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - Foukeng Bavel</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* --- RESET ET BASE --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5; /* Fond gris clair pour l'écran */
            color: #333;
            font-size: 14px;
            line-height: 1.5;
            -webkit-print-color-adjust: exact; /* Pour garder les couleurs à l'impression */
        }

        /* --- CONTENEUR PRINCIPAL (Format A4) --- */
        .resume-container {
            width: 210mm;
            min-height: 297mm;
            background-color: white;
            margin: 20px auto;
            display: flex;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        /* --- COLONNE GAUCHE (SIDEBAR) --- */
        .sidebar {
            width: 35%;
            background-color: #EBE5CE; /* Couleur beige de ton image originale */
            padding: 30px 20px;
            color: #2c2c2c;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            background-color: #ddd;
            border-radius: 50%;
            margin: 0 auto 30px auto;
            overflow: hidden;
            border: 4px solid #fff;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .contact-info {
            margin-bottom: 40px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .contact-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: #555;
        }

        .sidebar-title {
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            border-bottom: 2px solid #aaa;
            padding-bottom: 5px;
            margin-bottom: 15px;
            margin-top: 30px;
            font-size: 1.1em;
        }

        .skill-list, .lang-list {
            list-style: none;
        }

        .skill-list li, .lang-list li {
            margin-bottom: 10px;
        }

        /* --- COLONNE DROITE (CONTENU PRINCIPAL) --- */
        .main-content {
            width: 65%;
            padding: 40px;
        }

        header {
            margin-bottom: 30px;
        }

        h1 {
            text-transform: uppercase;
            font-size: 2.2em;
            color: #222;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }

        h2.job-title {
            text-transform: uppercase;
            font-size: 1.1em;
            color: #666;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .summary {
            font-style: italic;
            color: #555;
            margin-bottom: 30px;
            border-left: 4px solid #EBE5CE;
            padding-left: 15px;
        }

        .section-title {
            text-transform: uppercase;
            font-weight: 700;
            font-size: 1.2em;
            letter-spacing: 1px;
            border-bottom: 2px solid #222;
            padding-bottom: 5px;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        .experience-item, .education-item {
            margin-bottom: 25px;
        }

        .role-title {
            font-weight: 700;
            font-size: 1.1em;
            color: #222;
        }

        .company-date {
            font-style: italic;
            color: #666;
            font-size: 0.9em;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
        }

        .description li {
            margin-bottom: 5px;
            margin-left: 20px;
        }

        /* --- MEDIA QUERY POUR L'IMPRESSION --- */
        @media print {
            body {
                background-color: white;
            }
            .resume-container {
                width: 100%;
                margin: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="resume-container">
        <aside class="sidebar">
            <div class="profile-photo">
                <img src="{{ $photoBase64 ?? 'https://via.placeholder.com/120' }}" alt="Photo de profil">
            </div>

            <div class="contact-info">
                @if($candidat ->telephone || $candidat ->user->email || $candidat ->adresse || $candidat ->ville || $candidat ->linkedin)
                    @if($candidat->telephone)
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $candidat->telephone}}</span>
                        </div>
                    @endif

                    @if($candidat->user->email)
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{$candidat->user->email}}</span>
                        </div>
                    @endif

                    @if($candidat->linkedin)
                        <div class="contact-item">
                            <i class="fab fa-github"></i>
                            <span>github.com/foukengbavel</span>
                        </div>
                    @endif

                    @if($candidat->adresse || $candidat->ville)
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $candidat->adresse ?? ''}} {{ $candidat->ville ? ', ' . $candidat->ville : ''}}</span>
                        </div>
                    @endif
                @endif
            </div>

            <div class="skills">
                <h3 class="sidebar-title">Compétences</h3>
                <ul class="skill-list">
                    <li><strong>Dev Web :</strong> HTML5 / CSS3</li>
                    <li><strong>Backend :</strong> Node.js</li>
                    <li><strong>CMS & Outils :</strong> WordPress, Git</li>
                    <li><strong>Maintenance :</strong> Hardware & Software</li>
                </ul>

                <h3 class="sidebar-title">Qualités</h3>
                <ul class="skill-list">
                    <li>Esprit d'équipe</li>
                    <li>Créativité</li>
                    <li>Rigueur</li>
                    <li>Capacité d'adaptation</li>
                </ul>

                <h3 class="sidebar-title">Langues</h3>
                <ul class="lang-list">
                    <li>Français (Courant)</li>
                    <li>Anglais (Technique)</li>
                </ul>
            </div>
        </aside>

        <main class="main-content">
            <header>
                <h1>FOUKENG BAVEL</h1>
                <h2 class="job-title">Développeur Web & Chargé de Communication</h2>
            </header>

            <section class="summary">
                <p>Diplômé en Communication et passionné par le développement web, je combine des compétences techniques (Node.js, HTML/CSS) avec une solide capacité de rédaction et de gestion de contenu. Je cherche à mettre mon expertise hybride au service d'une entreprise innovante.</p>
            </section>

            <section class="experience">
                <h3 class="section-title">Expérience Professionnelle</h3>

                <div class="experience-item">
                    <div class="role-title">Gestionnaire de Transactions & Relation Client</div>
                    <div class="company-date">
                        <span>Services Mobile (MTN/Orange)</span>
                        <span>2021 - Aujourd'hui</span>
                    </div>
                    <ul class="description">
                        <li>Gestion autonome des flux financiers et transactions mobiles.</li>
                        <li>Accueil, conseil et fidélisation de la clientèle.</li>
                        <li>Reporting journalier et tenue de caisse rigoureuse.</li>
                    </ul>
                </div>

                <div class="experience-item">
                    <div class="role-title">Développeur Web Junior (Freelance)</div>
                    <div class="company-date">
                        <span>Projets Indépendants</span>
                        <span>2020 - 2021</span>
                    </div>
                    <ul class="description">
                        <li>Création de sites vitrines responsives en HTML/CSS.</li>
                        <li>Développement de scripts backend avec Node.js.</li>
                        <li>Optimisation de contenu web pour le référencement (SEO).</li>
                    </ul>
                </div>

                <div class="experience-item">
                    <div class="role-title">Assistant Communication (Stage)</div>
                    <div class="company-date">
                        <span>Entreprise Locale</span>
                        <span>2019 - 2020</span>
                    </div>
                    <ul class="description">
                        <li>Rédaction de supports de communication interne.</li>
                        <li>Animation des réseaux sociaux.</li>
                    </ul>
                </div>
            </section>

            <section class="education">
                <h3 class="section-title">Formations</h3>

                <div class="education-item">
                    <div class="role-title">Master en Communication</div>
                    <div class="company-date">
                        <span>Université de Communication</span>
                        <span>2019 - 2021</span>
                    </div>
                </div>

                <div class="education-item">
                    <div class="role-title">Licence en Relations Publiques</div>
                    <div class="company-date">
                        <span>Université de Communication</span>
                        <span>2016 - 2019</span>
                    </div>
                </div>
            </section>
        </main>
    </div>

</body>
</html>
