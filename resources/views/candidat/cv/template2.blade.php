<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - FOUKENG KEMAYOYOU BAVEL FRANCK</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
          integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(#636162, #b1afaf);
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            letter-spacing: 1.2px;
        }

        .cv-page {
            width: 210mm;
            height: 297mm;
            margin: 30px auto;
            background: white;
            display: flex;
            box-shadow: 0 4px 25px rgba(0,0,0,0.25);
            overflow: hidden;
            page-break-after: always;
        }

        .left {
            width: 65mm;
            flex: 0 0 65mm;
            background: #fbb03b;
            color: #1a1a1a;
            padding: 40px 18px;
        }

        .right {
            flex: 1;
            padding: 40px 45px 30px;
            color: #333;
            background: white;
        }

        /* Photo */
        .profile-img {
            width: 160px;
            height: 160px;
            background: #ddd;
            border-radius: 50%;
            margin: 0 auto 35px;
            border: 8px solid #fbb03b;
            box-shadow: 0 6px 15px rgba(251,176,59,0.5);
            overflow: hidden;
        }

        .profile-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Titres latéraux */
        .heading {
            background: #4d4d4d;
            color: #fbb03b;
            padding: 10px 18px;
            margin: 0 -18px 18px;
            position: relative;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
        }

        .heading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 18px;
            background: #5a5959;
            left: 100%;
            top: 50%;
            transform: translateY(-50%) rotate(45deg);
            z-index: -1;
        }

        /* Contact, langues, etc. */
        .p1 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 11.5px;
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .icons1 {
            font-size: 18px !important;
            color: #4d4d4d;
            flex-shrink: 0;
        }

        /* Barres de compétences */
        .skill-container {
            flex: 1;
            height: 6px;
            background: #4d4d4d;
            border-radius: 3px;
            margin-left: 10px;
            overflow: hidden;
        }

        .skill {
            height: 100%;
            background: white;
            border-radius: 3px;
        }

        .html    { width: 90%; }
        .css     { width: 85%; }
        .js      { width: 70%; }
        .jquery  { width: 50%; }
        .web     { width: 90%; }
        .dev     { width: 80%; }

        /* Sections droite */
        .name-div {
            text-align: center;
            margin-bottom: 45px;
        }

        .name-div h1 {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .name-div p {
            font-size: 15px;
            color: #555;
            font-weight: 500;
        }

        h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 18px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .icons3 {
            font-size: 26px !important;
            color: #4d4d4d;
            vertical-align: middle;
        }

        .p3 {
            font-size: 13.5px;
            font-weight: 600;
            margin: 14px 0 6px;
        }

        .p3 span {
            color: #ff9b00;
            font-weight: 500;
            display: block;
            margin-top: 4px;
        }

        .p2 {
            font-size: 12px;
            font-weight: 300;
            line-height: 1.55;
            color: #444;
            margin-bottom: 18px;
        }

        .icons2 {
            font-size: 32px;
            text-align: center;
            margin: 15px 0;
            color: #4d4d4d;
        }

        /* Impression */
        @media print {
            body {
                background: white !important;
            }
            .cv-page {
                margin: 0 !important;
                box-shadow: none !important;
                height: 297mm !important;
                width: 210mm !important;
            }
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Page 1 -->
    <div class="cv-page">

        <div class="left">

            <div class="profile-img">
                <img src="https://via.placeholder.com/160" alt="Photo de profil">
                <!-- Remplace par : src="{{ $photoBase64 ?? 'https://via.placeholder.com/160' }}" -->
            </div>

            <div class="heading">CONTACT</div>
            <p class="p1"><span class="material-symbols-outlined icons1">call</span> +237 670 494 508</p>
            <p class="p1"><span class="material-symbols-outlined icons1">mail</span> founkengbavel@gmail.com</p>

            <div class="heading" style="margin-top: 35px;">LANGAGES</div>
            <p class="p1">HTML <div class="skill-container"><div class="skill html"></div></div></p>
            <p class="p1">CSS  <div class="skill-container"><div class="skill css"></div></div></p>
            <p class="p1">JAVASCRIPT <div class="skill-container"><div class="skill js"></div></div></p>
            <p class="p1">JQUERY <div class="skill-container"><div class="skill jquery"></div></div></p>

            <div class="heading" style="margin-top: 35px;">COMPÉTENCES</div>
            <p class="p1">WEBSITE DESIGN <div class="skill-container"><div class="skill web"></div></div></p>
            <p class="p1">DÉVELOPPEUR WEB <div class="skill-container"><div class="skill dev"></div></div></p>

            <div class="heading" style="margin-top: 35px;">LOISIRS</div>
            <div class="icons2">
                <i class="fa-solid fa-book"></i>   
                <i class="fa-solid fa-music"></i>   
                <i class="fa-solid fa-bicycle"></i>   
                <i class="fa-solid fa-pencil"></i>
            </div>

        </div>

        <div class="right">

            <div class="name-div">
                <h1>FOUKENG KEMAYOYOU BAVEL FRANCK</h1>
                <p>DÉVELOPPEUR WEB / GRAPHISTE</p>
            </div>

            <h2>A PROPOS DE MOI <span class="material-symbols-outlined icons3">person</span></h2>
            <p class="p2" style="margin-bottom: 35px;">
                Passionné par le développement web et le design graphique, je crée des expériences numériques modernes, responsives et esthétiques. Autodidacte rigoureux, je m’adapte rapidement aux nouvelles technologies et je cherche toujours à proposer des solutions créatives et performantes.
            </p>

            <h2>FORMATIONS <span class="material-symbols-outlined icons3">school</span></h2>
            <p class="p3">2010 – 2013 <span>Baccalauréat Scientifique</span></p>
            <p class="p2">Lycée Classique de Dschang, Cameroun</p>

            <!-- Ajoute ici d'autres formations si besoin -->

            <h2>EXPÉRIENCES <span class="material-symbols-outlined icons3">work</span></h2>
            <p class="p3">Janvier 2023 – Aujourd’hui <span>Développeur Web – Freelance</span></p>
            <p class="p2">
                • Conception et développement de sites web vitrines et e-commerce<br>
                • Intégration HTML/CSS/JS et optimisation responsive<br>
                • Collaboration avec des clients pour traduire leurs besoins en solutions digitales<br>
                • Maintenance et évolution de sites existants
            </p>

            <!-- Si beaucoup d’expériences → elles déborderont → le navigateur/impression créera la page suivante -->

        </div>
    </div>

    <!-- Exemple de page 2 (à générer dynamiquement si besoin) -->
    <!--
    <div class="cv-page">
        <div class="left">
            <!-- Même contenu gauche que page 1, ou version simplifiée si tu préfères -->
        </div>
        <div class="right">
            <!-- Suite des expériences / formations longues -->
        </div>
    </div>
    -->

</body>
</html>
