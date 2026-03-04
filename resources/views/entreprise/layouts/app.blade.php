<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Material Symbols --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <title>@yield('title', 'Dashboard Entreprise')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">

    {{-- Sidebar fixe --}}
    @include('entreprise.layouts.sidebar')

    {{-- Topbar fixe --}}
    @include('entreprise.layouts.topbar')

    {{-- Contenu principal (placer un padding left et top pour éviter recouvrement) --}}
    <main class="pl-64 pt-16 p-6">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

</body>

</html>
