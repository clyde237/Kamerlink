<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href='https://cdn.boxbx.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <title>@yield('title', 'Dashboard Candidat')</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.0/dist/trix.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-S..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- CSS personnalisé pour fixer le scroll -->
    {{-- <style>
    /* Force body et html à ne jamais scroller */
    html, body {
      overflow: hidden !important;
      height: 100% !important;
    }

    /* Fix pour les conteneurs flex avec overflow */
    .flex-overflow-fix {
      min-height: 0 !important;
      min-width: 0 !important;
    }

    /* Correction spécifique pour le chat */
    .chat-container {
      height: calc(100vh - 64px) !important; /* 64px = hauteur de la topbar */
      max-height: calc(100vh - 64px) !important;
    }
  </style> --}}

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8fafc;
            /* slate-50 très doux */
            display: flex;
            flex-direction: column;
        }

        #app {
            display: flex;
            flex: 1 1 auto;
            min-height: 0;
            /* important pour flex enfant */
        }

        @import "@fortawesome/fontawesome-free/scss/fontawesome";
        @import "@fortawesome/fontawesome-free/scss/solid";
    </style>

    @yield('scripts')       ← système "section"


</head>

<body class="min-h-screen bg-gray-50 flex flex-col">
    @include('candidat.layouts.sidebar')
    @include('candidat.layouts.topbar')

    <main class="pl-64 pt-16 flex-1 overflow-auto">
        @yield('content')
    </main>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
